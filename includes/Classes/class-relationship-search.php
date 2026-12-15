<?php

declare(strict_types=1);

namespace Voxyframe\Rest;

use Voxyframe\Core\FieldValue;
use Voxyframe\Core\Registry;
use WP_Error;
use WP_REST_Request;

defined('ABSPATH') || exit;

/** Return small lists of ID/label pairs for registered relationship pickers. */
final class RelationshipSearch
{
    public static function register(): void
    {
        register_rest_route('voxycure/v1', '/relationships', [
            'methods' => 'GET',
            'permission_callback' => [self::class, 'allowed'],
            'callback' => [self::class, 'search'],
            'args' => [
                'target' => ['required' => true, 'type' => 'string', 'pattern' => '^(user|product|(post|term):[a-z0-9_-]+)$'],
                'search' => ['type' => 'string', 'maxLength' => 100, 'default' => ''],
                'page' => ['type' => 'integer', 'minimum' => 1, 'maximum' => 1000, 'default' => 1],
                'include' => ['type' => 'array', 'maxItems' => 50, 'items' => ['type' => 'integer', 'minimum' => 1], 'default' => []],
            ],
        ]);
    }

    private static function matches(array $fields, string $target): bool
    {
        foreach ($fields as $field) {
            $field = (object) $field;
            if ('query' === ($field->type ?? '') && !empty($field->taxonomy) && 'term:' . $field->taxonomy === $target) {
                return true;
            }
            if ('flexible_content' === ($field->type ?? '')) {
                foreach (FieldValue::layouts($field) as $layout) {
                    if (self::matches((array) ($layout->fields ?? []), $target)) {
                        return true;
                    }
                }
            }
            if ('repeater' === ($field->type ?? '') && self::matches((array) ($field->fields ?? []), $target)) {
                return true;
            }
            if ('relationship' !== ($field->type ?? '')) {
                continue;
            }
            $configured = match ($field->source ?? 'post') {
                'post' => 'post:' . ($field->post_type ?? 'post'),
                'term' => 'term:' . ($field->taxonomy ?? 'category'),
                'product', 'user' => $field->source,
                default => '',
            };
            if ($configured === $target) {
                return true;
            }
        }
        return false;
    }

    public static function allowed(WP_REST_Request $request): bool
    {
        $target = $request['target'];
        if (!is_user_logged_in() || ('user' === $target && !current_user_can('list_users'))) {
            return false;
        }
        $registry = Registry::instance();
        $registry->load();
        foreach (['blocks', 'field_groups', 'option_pages'] as $kind) {
            foreach ($registry->all($kind) as $definition) {
                if (!self::matches((array) ($definition['fields'] ?? []), $target)) {
                    continue;
                }
                if ('option_pages' === $kind) {
                    if (current_user_can($definition['capability'] ?? 'manage_options')) {
                        return true;
                    }
                } elseif ('field_groups' === $kind) {
                    foreach ((array) ($definition['post_types'] ?? ['page']) as $type) {
                        $object = get_post_type_object($type);
                        if ($object && current_user_can($object->cap->edit_posts)) {
                            return true;
                        }
                    }
                } elseif (current_user_can('edit_posts') || current_user_can('edit_pages') || current_user_can('edit_theme_options')) {
                    return true;
                }
            }
        }
        return false;
    }

    /** @return array|WP_Error */
    public static function search(WP_REST_Request $request)
    {
        [$source, $type] = array_pad(explode(':', $request['target'], 2), 2, '');
        $ids = FieldValue::relationship_ids($request['include']);
        $query = $ids ? '' : sanitize_text_field((string) $request['search']);
        $limit = $ids ? count($ids) : 16;
        $offset = $ids ? 0 : 15 * ((int) $request['page'] - 1);
        $results = [];
        $unavailable = new WP_Error('voxycure_source_unavailable', __('This relationship source is unavailable.', 'voxycure-framework'), ['status' => 400]);
        if ('user' === $source) {
            $users = get_users([
                'number' => $limit, 'offset' => $offset,
                'include' => $ids,
                'fields' => ['ID', 'display_name'],
                'search' => '' !== $query ? '*' . $query . '*' : '',
                'search_columns' => ['display_name'],
                'orderby' => 'display_name',
            ]);
            $more = !$ids && count($users) > 15;
            foreach ($users as $user) {
                $results[] = ['id' => (int) $user->ID, 'label' => $user->display_name];
            }
        } elseif ('term' === $source) {
            $taxonomy = get_taxonomy($type);
            if (!$taxonomy || !$taxonomy->public || !current_user_can($taxonomy->cap->assign_terms)) {
                return $unavailable;
            }
            $terms = get_terms([
                'taxonomy' => $type, 'hide_empty' => false, 'number' => $limit, 'offset' => $offset,
                'search' => $query, 'include' => $ids, 'update_term_meta_cache' => false,
            ]);
            if (is_wp_error($terms)) {
                return $unavailable;
            }
            $more = !$ids && count($terms) > 15;
            foreach ($terms as $term) {
                $results[] = ['id' => (int) $term->term_id, 'label' => $term->name];
            }
        } else {
            $type = 'product' === $source ? 'product' : $type;
            if (!is_post_type_viewable($type) || ('product' === $type && !function_exists('wc_get_product'))) {
                return $unavailable;
            }
            $posts = $ids ? voxycure_get_related_posts($ids, $type) : get_posts([
                'post_type' => $type, 'post_status' => 'publish', 'has_password' => false,
                'posts_per_page' => $limit, 'offset' => $offset, 's' => $query,
                'orderby' => 'title ID', 'order' => 'ASC', 'suppress_filters' => false,
                'no_found_rows' => true, 'update_post_meta_cache' => 'product' === $type,
                'update_post_term_cache' => 'product' === $type,
            ]);
            $more = !$ids && count($posts) > 15;
            foreach (array_slice($posts, 0, $ids ? $limit : 15) as $post) {
                if ($type !== $post->post_type || 'publish' !== $post->post_status
                    || '' !== $post->post_password || !current_user_can('read_post', $post->ID)) {
                    continue;
                }
                if (!$ids && 'product' === $type) {
                    $product = wc_get_product($post->ID);
                    if (!$product || 'hidden' === $product->get_catalog_visibility()) {
                        continue;
                    }
                }
                $results[] = ['id' => (int) $post->ID, 'label' => wp_strip_all_tags($post->post_title)];
            }
        }
        return [
            'items' => array_slice($results, 0, $ids ? $limit : 15),
            'more' => $more && $request['page'] < 1000,
        ];
    }
}
