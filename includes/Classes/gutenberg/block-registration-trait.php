<?php

declare(strict_types=1);

namespace Voxyframe\Gutenberg;

use WP_Block_Type_Registry;
use Voxyframe\Core\Cache;
use Voxyframe\Core\Discovery;
use Voxyframe\Core\Display;
use Voxyframe\Core\FieldValue;
use Voxyframe\Core\Registry;

/**
 * Handles registering WordPress Gutenberg blocks managed by the framework.
 */
trait BlockRegistrationTrait
{
    /**
     * Loads and registers standard WordPress blocks.
     */
    public static function load_wp_blocks(): void
    {
        $definitions = Registry::instance();
        $definitions->load();
        // Preserve associative arrays expected by WordPress block supports.
        foreach ($definitions->all('blocks') as $definition) {
            $block = (object) $definition;
            $block->block_id = $block->block_id ?? $block->id ?? '';
            $block->name     = $block->name ?? $block->label ?? $block->block_id;
            $block->icon     = $block->icon ?? self::get_default_icon();
            $block->category = $block->category ?? 'design';
            self::register_single_block($block);
        }
    }

    /**
     * Registers a single block with WordPress.
     */
    private static function register_single_block(object $block): void
    {
        $block_id = sanitize_key((string) ($block->block_id ?? ''));
        if ('' === $block_id) {
            return;
        }

        $registry = class_exists(WP_Block_Type_Registry::class)
            ? WP_Block_Type_Registry::get_instance()
            : null;

        if ($registry && $registry->is_registered('voxyframe/' . $block_id)) {
            return;
        }

        $attributes = [];
        $structured_fields = [];
        $bound_fields = [];
        $tags = [];
        $assets = $block->_theme_assets ?? [];
        $visibility = $block->display_rules ?? [];
        $dynamic = false;
        foreach (($block->fields ?? []) as $field) {
            $field = (object) $field;
            if (empty($field->field_key)) {
                continue;
            }
            $key = sanitize_key((string) $field->field_key);
            $attributes[$key] = self::parse_field_for_attributes($field);
            if (!empty($field->dynamic_tags) && in_array($field->type ?? 'text', ['text', 'textarea', 'url'], true)) {
                $tags[$key] = $field;
            }
            $dynamic = $dynamic || in_array($field->type ?? '', ['query', 'relationship'], true);
            if (is_array($field->binding ?? null) && function_exists('get_block_bindings_source')
                && in_array($field->binding['source'] ?? '', ['core/post-meta', 'voxyframe/option'], true)
                && in_array($attributes[$key]['type'], ['string', 'number', 'boolean'], true)) {
                $bound_fields[$key] = $field;
            }
            if (in_array($field->type ?? '', ['relationship', 'responsive', 'query'], true)
                || FieldValue::needs_render_validation($field)) {
                $structured_fields[$key] = $field;
            }
        }

        $block_title = $block->name ?? $block_id;
        $template    = (string) ($block->template ?? '');
        $cache_ttl   = max(0, (int) ($block->cache_ttl ?? 0));
        $custom_renderer = is_callable($block->render_callback ?? null)
            ? $block->render_callback
            : null;

        $settings = array_intersect_key((array) $block, array_flip([
            'supports', 'parent', 'ancestor', 'uses_context', 'provides_context',
            'styles', 'variations', 'example',
            'style_handles', 'view_script_handles', 'editor_style_handles',
        ]));
        $inner = $block->inner_blocks ?? false;
        if (!empty($block->design)) {
            $settings['supports'] = array_replace_recursive(voxycure_design_supports(), $settings['supports'] ?? []);
        }
        if ($bound_fields || $tags) {
            $settings['uses_context'] = array_values(array_unique(array_merge(
                $settings['uses_context'] ?? [], ['postId', 'postType']
            )));
        }
        if (is_array($inner) && isset($inner['allowed_blocks'])) {
            $settings['allowed_blocks'] = $inner['allowed_blocks'];
        }
        register_block_type(
            'voxyframe/' . $block_id,
            $settings + [
                'attributes'     => $attributes,
                'api_version'    => 3,
                'title'           => $block_title,
                'description'     => $block->description ?? '',
                'category'        => $block->category ?? 'design',
                'keywords'        => (array) ($block->keywords ?? []),
                'render_callback' => static function (array $attributes, string $content = '', $parsed_block = null) use ($block_id, $template, $block_title, $cache_ttl, $custom_renderer, $structured_fields, $bound_fields, $visibility, $tags, $assets, $dynamic) {
                    if (!is_array($visibility) || ($visibility && !Display::visible($visibility))) {
                        return '';
                    }
                    $start = Cache::start();
                    foreach ($tags as $name => $field) {
                        $value = $attributes[$name] ?? '';
                        if (is_string($value) && str_contains($value, '{{')) {
                            $id = (int) ($parsed_block->context['postId'] ?? get_the_ID());
                            $attributes[$name] = FieldValue::sanitize(Display::expand($value, $id), $field);
                        }
                    }
                    if ($bound_fields && $parsed_block instanceof \WP_Block) {
                        foreach ($bound_fields as $name => $field) {
                            $source = get_block_bindings_source($field->binding['source']);
                            $value = $source?->get_value($field->binding['args'] ?? [], $parsed_block, $name);
                            if (is_scalar($value) && '' !== $value) {
                                $attributes[$name] = FieldValue::sanitize($value, $field);
                            }
                        }
                    }
                    foreach ($structured_fields as $name => $field) {
                        $attributes[$name] = FieldValue::sanitize($attributes[$name] ?? $field->default_value ?? [], $field);
                    }
                    $ttl = (int) apply_filters('voxycure_block_cache_ttl', $cache_ttl, $block_id, $attributes);
                    if ($ttl > 0 && ($visibility || $dynamic || $tags || $bound_fields || is_user_logged_in() || is_preview() || (defined('REST_REQUEST') && REST_REQUEST))) {
                        $ttl = 0;
                    }
                    if ($ttl > 0) {
                        $key = Cache::key($block_id, $attributes, $content, $parsed_block->context ?? []);
                        $cached = Cache::get($key);
                        if (false !== $cached) {
                            if ('' !== $cached) {
                                Discovery::enqueue($assets);
                            }
                            Cache::record($block_id, $start, 'hit');
                            return $cached;
                        }
                    }

                    $html = null !== $custom_renderer
                        ? (string) call_user_func($custom_renderer, $attributes, $content, $parsed_block)
                        : self::render_block($attributes, $block_id, $template, $block_title, $content, $parsed_block);
                    if ($ttl > 0) {
                        Cache::set($key, $html, $ttl);
                    }

                    if ('' !== $html) {
                        Discovery::enqueue($assets);
                    }
                    Cache::record($block_id, $start, $ttl > 0 ? 'miss' : 'off');
                    return $html;
                },
            ]
        );

        if (is_admin()) {
            self::set_block_js_entry($block_id, [
                'title'       => $block->name ?? $block_id,
                'description' => $block->description ?? '',
                'icon'        => $block->icon ?? self::get_default_icon(),
                'category'    => $block->category ?? 'design',
                'keywords'    => $block->keywords ?? [],
                'fields'      => $block->fields ?? [],
                'boundFields' => array_keys($bound_fields),
                'tagFields' => array_keys($tags),
                'designSupports' => !empty($block->design) ? $settings['supports'] : null,
                'innerBlocks' => $inner,
                // The core renderer receives attributes only, without nested content.
                'livePreview' => !empty($block->live_preview) && false === $inner,
            ]);
        }
    }

    /**
     * Renders the output of a dynamic block.
     */
    private static function render_block(array $attributes, string $block_id, string $template, string $block_title, string $content, $block): string
    {
        if ('' === $template) {
            return current_user_can('administrator')
                ? '<div class="voxyframe-block-notice">⚠️ ' . sprintf(
                    esc_html__('Block "%s" is missing its template file path.', 'voxycure-framework'),
                    esc_html($block_title)
                ) . '</div>'
                : '';
        }

        if (!file_exists($template)) {
            return current_user_can('administrator')
                ? '<div class="voxyframe-block-notice">⚠️ ' . sprintf(
                    esc_html__('Template file not found for block "%s".', 'voxycure-framework'),
                    esc_html($block_title)
                ) . '</div>'
                : '';
        }

        if (!self::is_safe_template_path($template)) {
            return current_user_can('administrator')
                ? '<div class="voxyframe-block-notice">⚠️ ' . esc_html__('Template path is not an allowed PHP file.', 'voxycure-framework') . '</div>'
                : '';
        }

        ob_start();
        include $template;
        return (string) ob_get_clean();
    }

    /**
     * Allows PHP templates only below explicitly approved content roots.
     */
    private static function is_safe_template_path(string $template): bool
    {
        $resolved_path = realpath($template);
        if (false === $resolved_path) {
            return false;
        }

        $normalized_path = str_replace('\\', '/', $resolved_path);
        $roots = apply_filters('voxycure_template_roots', [WP_CONTENT_DIR]);

        foreach ((array) $roots as $root) {
            $resolved_root = realpath((string) $root);
            if (false === $resolved_root) {
                continue;
            }

            $normalized_root = rtrim(str_replace('\\', '/', $resolved_root), '/') . '/';
            if (str_starts_with($normalized_path . '/', $normalized_root)) {
                return 'php' === strtolower((string) pathinfo($normalized_path, PATHINFO_EXTENSION));
            }
        }

        return false;
    }

    /**
     * Defines attributes for a block field.
     */
    private static function parse_field_for_attributes(object $field): array
    {
        $default_value = $field->default_value ?? null;
        if (str_starts_with($field->type ?? '', 'vx_')) {
            return ['type' => 'string', 'default' => FieldValue::sanitize($default_value, $field)];
        }

        switch ($field->type ?? 'text') {
            case 'query':
            case 'responsive':
                return ['type' => 'object', 'default' => FieldValue::sanitize($default_value, $field)];
            case 'flexible_content':
                return ['type' => 'array', 'default' => FieldValue::sanitize($default_value, $field)];
            case 'relationship':
                return [
                    'type' => 'array',
                    'items' => ['type' => 'integer', 'minimum' => 1],
                    'default' => FieldValue::sanitize($default_value, $field),
                ];
            case 'checkbox':
                return !empty($field->options) || is_callable($field->options_callback ?? null)
                    ? ['type' => 'array', 'default' => is_array($default_value) ? $default_value : []]
                    : ['type' => 'boolean', 'default' => (bool) $default_value];
            case 'gallery':
            case 'repeater':
                return ['type' => 'array', 'default' => []];
            case 'image':
                return ['type' => 'object', 'default' => ['id' => '', 'url' => '']];
            case 'link_button':
                return ['type' => 'object', 'default' => ['text' => '', 'url' => '']];
            case 'multi_select':
                return ['type' => 'array', 'default' => is_array($default_value) ? $default_value : []];
            case 'number':
                return ['type' => 'number', 'default' => (float) $default_value];
            case 'toggle':
                return ['type' => 'boolean', 'default' => (bool) $default_value];
            case 'range_slider':
                return ['type' => 'number', 'default' => isset($default_value) ? (float) $default_value : 0];
            default:
                return ['type' => 'string', 'default' => (string) $default_value];
        }
    }

    /**
     * Parses field definitions for use in JavaScript.
     */
    private static function parse_fields_for_js(array $fields): array
    {
        $result = [];

        foreach ($fields as $field) {
            $field = (object) $field;
            $data = [
                'type'              => $field->type ?? '',
                'label'             => $field->label ?? '',
                'field_key'         => sanitize_key((string) ($field->field_key ?? '')),
                'default_value'     => $field->default_value ?? '',
                'required'          => $field->required ?? '',
                'conditional_logic' => $field->conditional_logic ?? [],
                'options'           => is_callable($field->options_callback ?? null)
                    ? (array) call_user_func($field->options_callback)
                    : ($field->options ?? []),
                'range_config'      => $field->range_config ?? [],
                'location'          => $field->location ?? 'default',
                'tab'               => sanitize_text_field((string) ($field->tab ?? '')),
                'tab_label'         => sanitize_text_field((string) ($field->tab_label ?? '')),
                'width'             => (int) ($field->width ?? 100),
                'help'              => sanitize_text_field((string) ($field->help ?? '')),
            ];

            if ('number' === $data['type']) {
                foreach (['min', 'max', 'step'] as $limit) {
                    if (is_numeric($field->$limit ?? null)) {
                        $data[$limit] = $field->$limit + 0;
                    }
                }
            }

            if ('query' === $data['type']) {
                $data['taxonomy'] = $field->taxonomy ?? '';
                $data['max'] = FieldValue::query_limit($field);
                $data['default_value'] = FieldValue::sanitize($data['default_value'], $field);
            }
            if ('responsive' === $data['type']) {
                [$data['min'], $data['max']] = FieldValue::responsive_bounds($field);
                $data['unit'] = $field->unit ?? 'px';
                $data['step'] = $field->step ?? 1;
                $data['default_value'] = FieldValue::sanitize($data['default_value'], $field);
            }
            if ('flexible_content' === $data['type']) {
                $data['max'] = max(0, (int) ($field->max ?? 0));
                $data['default_value'] = FieldValue::sanitize($data['default_value'], $field);
                $data['layouts'] = [];
                foreach (FieldValue::layouts($field) as $layout) {
                    $data['layouts'][] = [
                        'name' => $layout->name,
                        'label' => $layout->label ?? $layout->name,
                        'fields' => self::parse_fields_for_js((array) ($layout->fields ?? [])),
                    ];
                }
            }

            if ('relationship' === $data['type']) {
                $data['source'] = $field->source ?? 'post';
                $data['post_type'] = $field->post_type ?? 'post';
                $data['taxonomy'] = $field->taxonomy ?? 'category';
                $data['max'] = FieldValue::relationship_limit($field);
                $data['default_value'] = FieldValue::sanitize($data['default_value'], $field);
            }

            if ('repeater' === ($field->type ?? '') && !empty($field->fields) && is_array($field->fields)) {
                $data['row_label'] = sanitize_key((string) ($field->row_label ?? ''));
                $data['add_label'] = sanitize_text_field((string) ($field->add_label ?? ''));
                $data['min'] = max(0, (int) ($field->min ?? 0));
                $data['max'] = max(0, (int) ($field->max ?? 0));
                $data['fields'] = self::parse_fields_for_js($field->fields);
            }

            $result[] = $data;
        }

        return $result;
    }
}
