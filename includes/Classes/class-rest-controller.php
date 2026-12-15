<?php

/**
 * Minimal REST surface for developer-defined settings and post meta.
 *
 * Builder CRUD routes were removed in 2.0 because framework definitions live
 * in PHP. Restricting the REST surface also removes arbitrary option-key writes.
 *
 * @package Voxyframe\Rest
 */

declare(strict_types=1);

namespace Voxyframe\Rest;

use Voxyframe\Core\FieldValue;
use Voxyframe\Core\Registry;
use WP_Error;
use WP_REST_Request;
use WP_REST_Response;

defined('ABSPATH') || exit;

final class RestManager
{
    public static function init(): void
    {
        add_action('rest_api_init', [self::class, 'register_routes']);
        add_action('init', [self::class, 'register_post_meta'], 20);
    }

    /** Register editor endpoints. */
    public static function register_routes(): void
    {
        RelationshipSearch::register();
        register_rest_route('voxycure/v1', '/options', [
            [
                'methods'             => 'GET',
                'callback'            => [self::class, 'get_options'],
                'permission_callback' => [self::class, 'can_access_options'],
                'args'                => ['option_key' => ['required' => true, 'type' => 'string', 'pattern' => '^[a-z0-9_-]+$']],
            ],
            [
                'methods'             => 'POST',
                'callback'            => [self::class, 'save_options'],
                'permission_callback' => [self::class, 'can_access_options'],
            ],
        ]);
    }

    /** Use the same source for permission checks and the actual operation. */
    private static function option_key(WP_REST_Request $request): string
    {
        $key = 'POST' === $request->get_method()
            ? ($request->get_json_params()['option_key'] ?? null)
            : $request->get_param('option_key');

        return is_string($key) && sanitize_key($key) === $key ? $key : '';
    }

    /** @return true|WP_Error */
    public static function can_access_options(WP_REST_Request $request)
    {
        $key  = self::option_key($request);
        $page = '' !== $key ? Registry::instance()->find_option_page($key) : null;
        if (!$page) {
            return new WP_Error('voxycure_unknown_option', __('This option key is not registered.', 'voxycure-framework'), ['status' => 404]);
        }

        $capability = sanitize_key((string) ($page->capability ?? 'manage_options'));
        return current_user_can($capability)
            ? true
            : new WP_Error('rest_forbidden', __('You cannot manage these options.', 'voxycure-framework'), ['status' => 403]);
    }

    public static function get_options(WP_REST_Request $request): WP_REST_Response
    {
        $key = self::option_key($request);
        return new WP_REST_Response(['success' => true, 'data' => get_option($key, [])]);
    }

    public static function save_options(WP_REST_Request $request): WP_REST_Response
    {
        $params = $request->get_json_params();
        $key    = self::option_key($request);
        $values = $params['values'] ?? null;
        $page   = Registry::instance()->find_option_page($key);

        if (!$page || !is_array($values)) {
            return new WP_REST_Response(['success' => false, 'message' => __('Invalid option payload.', 'voxycure-framework')], 400);
        }

        $fields = is_array($page->fields ?? null) ? $page->fields : [];
        $clean  = [];
        $errors = [];
        foreach ($fields as $field) {
            $field     = (object) $field;
            $field_key = sanitize_key((string) ($field->field_key ?? ''));
            $tab       = sanitize_key((string) ($field->tab ?? 'settings'));
            $tabbed    = !empty($page->tabs);
            $source    = $tabbed ? ($values[$tab] ?? []) : $values;
            if ('' === $field_key) {
                continue;
            }

            $present = is_array($source) && array_key_exists($field_key, $source);
            $raw = $present ? $source[$field_key] : null;
            // Do not silently drop old layouts when a developer changes a definition.
            if ($present && FieldValue::contains_flexible($field)
                && (!is_array($raw) || is_wp_error(rest_validate_value_from_schema($raw, self::field_schema($field), $field_key)))) {
                $errors[] = ['field' => $field_key, 'tab' => $tab, 'label' => $field->label ?? $field_key];
                continue;
            }
            $value = $present ? FieldValue::sanitize($raw, $field) : null;
            $missing = null === $raw || (is_string($raw) && '' === trim($raw)) || '' === $value || [] === $value;
            if (!empty($field->required) && $missing) {
                $errors[] = ['field' => $field_key, 'tab' => $tab, 'label' => $field->label ?? $field_key];
                continue;
            }
            if (!$present) {
                continue;
            }

            if ($tabbed) {
                $clean[$tab][$field_key] = $value;
            } else {
                $clean[$field_key] = $value;
            }
        }

        if ($errors) {
            return new WP_REST_Response(['success' => false, 'message' => __('Check the missing or invalid fields.', 'voxycure-framework'), 'error_fields' => $errors], 422);
        }

        update_option($key, $clean, !empty($page->autoload));
        do_action('voxycure_options_saved', $key, $clean, $page);

        return new WP_REST_Response(['success' => true, 'message' => __('Options saved successfully.', 'voxycure-framework'), 'data' => $clean]);
    }

    /** Register every code-defined field with an exact REST schema and sanitizer. */
    public static function register_post_meta(): void
    {
        foreach (Registry::instance()->objects('field_groups') as $group) {
            // Product data controls use WooCommerce CRUD and need no public REST field.
            if ('woocommerce' === ($group->editor ?? '') && empty($group->show_in_rest)) {
                continue;
            }
            foreach ((array) ($group->post_types ?? ['page']) as $post_type) {
                if (!post_type_exists($post_type)) {
                    continue;
                }
                if (!post_type_supports($post_type, 'custom-fields')) {
                    add_post_type_support($post_type, 'custom-fields');
                }
                foreach ((array) ($group->fields ?? []) as $field) {
                    $field = (object) $field;
                    $key   = sanitize_key((string) ($field->field_key ?? ''));
                    if ('' === $key) {
                        continue;
                    }

                    $args = [
                        'label'             => $field->label ?? $key,
                        'single'            => true,
                        'type'              => self::meta_type($field),
                        'show_in_rest'      => self::rest_schema($field),
                        'sanitize_callback' => static fn($value) => FieldValue::sanitize($value, $field),
                        'auth_callback'     => static fn($allowed, $meta_key, $post_id) => current_user_can('edit_post', (int) $post_id),
                    ];
                    if (in_array($field->type ?? '', ['responsive', 'query'], true)) {
                        $args['default'] = FieldValue::sanitize((array) ($field->default_value ?? []), $field);
                    }
                    register_post_meta($post_type, $key, $args);
                }
            }
        }
    }

    private static function meta_type(object $field): string
    {
        $type = (string) ($field->type ?? 'text');
        if (in_array($type, ['query', 'responsive'], true)) {
            return 'object';
        }
        if ('relationship' === $type || 'flexible_content' === $type) {
            return 'array';
        }
        if (in_array($type, ['gallery', 'repeater', 'multi_select', 'image', 'link_button'], true) || ('checkbox' === $type && !empty($field->options))) {
            return in_array($type, ['image', 'link_button'], true) ? 'object' : 'array';
        }
        if (in_array($type, ['number', 'range_slider'], true)) {
            return 'number';
        }
        if ('toggle' === $type || ('checkbox' === $type && empty($field->options))) {
            return 'boolean';
        }
        return 'string';
    }

    /**
     * Build the explicit JSON schema WordPress requires for complex meta.
     *
     * Array meta without `schema.items` is rejected by WordPress core. Repeater
     * child properties are derived from the registered child field definitions.
     *
     * @return true|array<string,mixed>
     */
    private static function rest_schema(object $field)
    {
        $type = (string) ($field->type ?? 'text');
        if ('responsive' === $type) {
            [$min, $max] = FieldValue::responsive_bounds($field);
            $number = ['type' => 'number', 'minimum' => $min, 'maximum' => $max];
            return ['schema' => [
                'type' => 'object', 'additionalProperties' => false,
                'properties' => array_fill_keys(['desktop', 'tablet', 'mobile'], $number),
            ]];
        }
        if ('query' === $type) {
            return ['schema' => ['type' => 'object', 'additionalProperties' => false, 'properties' => [
                'limit' => ['type' => 'integer', 'minimum' => 1, 'maximum' => FieldValue::query_limit($field)],
                'offset' => ['type' => 'integer', 'minimum' => 0, 'maximum' => 1000],
                'orderby' => ['type' => 'string', 'enum' => ['date', 'modified', 'title', 'menu_order']],
                'order' => ['type' => 'string', 'enum' => ['ASC', 'DESC']],
                'exclude_current' => ['type' => 'boolean'],
                'terms' => ['type' => 'array', 'maxItems' => 20, 'items' => ['type' => 'integer', 'minimum' => 1]],
            ]]];
        }
        if ('relationship' === $type) {
            return ['schema' => [
                'type' => 'array',
                'items' => ['type' => 'integer', 'minimum' => 1],
                'uniqueItems' => true,
                'maxItems' => FieldValue::relationship_limit($field),
            ]];
        }
        if ('gallery' === $type) {
            return ['schema' => ['type' => 'array', 'items' => self::media_schema()]];
        }
        if ('flexible_content' === $type) {
            $variants = [];
            foreach (FieldValue::layouts($field) as $name => $layout) {
                $properties = ['layout' => ['type' => 'string', 'enum' => [$name]]];
                foreach ((array) ($layout->fields ?? []) as $child) {
                    $child = (object) $child;
                    $key = sanitize_key((string) ($child->field_key ?? ''));
                    if ('' !== $key && 'layout' !== $key) {
                        $properties[$key] = self::field_schema($child);
                    }
                }
                $variants[] = [
                    'type' => 'object', 'required' => ['layout'],
                    'properties' => $properties, 'additionalProperties' => false,
                ];
            }
            // WordPress closes objects by default. Each variant enforces its own keys.
            $items = ['type' => 'object', 'additionalProperties' => true];
            $schema = ['type' => 'array', 'items' => $items];
            if ($variants) {
                $schema['items']['oneOf'] = $variants;
                if ((int) ($field->max ?? 0) > 0) {
                    $schema['maxItems'] = (int) $field->max;
                }
            } else {
                $schema['maxItems'] = 0;
            }
            return ['schema' => $schema];
        }
        if ('multi_select' === $type || ('checkbox' === $type && !empty($field->options))) {
            return ['schema' => ['type' => 'array', 'items' => ['type' => 'string']]];
        }
        if ('repeater' === $type) {
            $properties = [];
            foreach ((array) ($field->fields ?? []) as $child) {
                $child = (object) $child;
                $key   = sanitize_key((string) ($child->field_key ?? ''));
                if ('' !== $key) {
                    $properties[$key] = self::field_schema($child);
                }
            }
            return ['schema' => ['type' => 'array', 'items' => ['type' => 'object', 'properties' => $properties, 'additionalProperties' => false]]];
        }
        if ('image' === $type) {
            return ['schema' => self::media_schema()];
        }
        if ('link_button' === $type) {
            return ['schema' => ['type' => 'object', 'properties' => [
                'text' => ['type' => 'string'],
                'url'  => ['type' => 'string', 'format' => 'uri'],
            ], 'additionalProperties' => false]];
        }

        return true;
    }

    /** @return array<string,mixed> */
    private static function field_schema(object $field): array
    {
        $schema = self::rest_schema($field);
        return true === $schema ? ['type' => self::meta_type($field)] : $schema['schema'];
    }

    /** @return array<string,mixed> */
    private static function media_schema(): array
    {
        return ['type' => 'object', 'properties' => [
            'id'  => ['type' => 'integer'],
            'url' => ['type' => 'string', 'format' => 'uri'],
        ], 'additionalProperties' => false];
    }
}

RestManager::init();
