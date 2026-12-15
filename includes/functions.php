<?php

/**
 * Voxycure Framework - Functions
 *
 * @package Voxycure/Functions
 * @version 1.1.0
 */

if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

function voxycure_register_blocks(string $directory = 'blocks'): array
{
    foreach ([get_stylesheet_directory(), get_template_directory()] as $theme) {
        $prefix = trailingslashit(wp_normalize_path($theme));
        if (str_starts_with(wp_normalize_path($directory), $prefix)) {
            $directory = substr(wp_normalize_path($directory), strlen($prefix));
            break;
        }
    }
    return voxycure_registry()->discover_blocks($directory);
}

/** Resolve only presets available to the active theme and global styles. */
function voxycure_token(string $type, string $slug): string
{
    $paths = [
        'color' => ['color', 'palette'], 'gradient' => ['color', 'gradients'],
        'spacing' => ['spacing', 'spacingSizes'], 'font-size' => ['typography', 'fontSizes'],
        'font-family' => ['typography', 'fontFamilies'], 'shadow' => ['shadow', 'presets'],
    ];
    if (!isset($paths[$type]) || !preg_match('/^[a-z0-9-]+$/D', $slug)) {
        return '';
    }
    foreach ((array) wp_get_global_settings($paths[$type]) as $group) {
        foreach ((array) $group as $preset) {
            if (is_array($preset) && ($preset['slug'] ?? '') === $slug) {
                return "var(--wp--preset--{$type}--{$slug})";
            }
        }
    }
    return '';
}

function voxycure_design_supports(): array
{
    return [
        'color' => ['text' => true, 'background' => true, 'gradients' => true],
        'typography' => ['fontSize' => true, 'lineHeight' => true, '__experimentalFontFamily' => true],
        'spacing' => ['margin' => true, 'padding' => true],
        '__experimentalBorder' => ['radius' => true, 'width' => true, 'color' => true, 'style' => true],
        'background' => ['backgroundImage' => true, 'backgroundSize' => true],
    ];
}

function voxycure_matches_conditions(array $values, $logic): bool
{
    return \Voxyframe\Core\Conditions::matches($values, $logic);
}

/** Build one entry in a native block's metadata.bindings map. */
function voxycure_binding(string $key, string $source = 'meta'): array
{
    if ('' === $key || !in_array($source, ['option', 'meta'], true)) {
        throw new InvalidArgumentException('Expected a nonempty binding key and a meta or option source.');
    }
    return ['source' => 'option' === $source ? 'voxyframe/option' : 'core/post-meta', 'args' => ['key' => $key]];
}

/** Build custom properties for use in an escaped style attribute. */
function voxycure_responsive_vars(string $name, array $values, string $unit = 'px'): string
{
    if (!preg_match('/^[a-z][a-z0-9-]*$/D', $name) || !in_array($unit, ['', 'px', 'rem', 'em', '%', 'vw', 'vh'], true)) {
        return '';
    }
    $css = '';
    $number = 0;
    foreach (['desktop', 'tablet', 'mobile'] as $device) {
        $candidate = $values[$device] ?? null;
        if (is_numeric($candidate) && is_finite((float) $candidate)) {
            $number = (float) $candidate;
        }
        $css .= "--{$name}-{$device}:{$number}{$unit};";
    }
    return $css;
}

/** Read-only public listing. Source slugs come from the template, never saved editor values. */
function voxycure_query_posts(array $value, string $post_type = 'post', string $taxonomy = '', bool $reuse = false): array
{
    $products = 'product' === $post_type;
    if (!is_post_type_viewable($post_type) || ($products && !function_exists('wc_get_product'))) {
        return [];
    }
    $settings = \Voxyframe\Core\FieldValue::query_settings($value, (object) ['max' => 50, 'taxonomy' => $taxonomy]);
    $args = [
        'post_type' => $post_type,
        'post_status' => 'publish',
        'has_password' => false,
        'posts_per_page' => $settings['limit'],
        'offset' => $settings['offset'],
        'orderby' => $settings['orderby'] . ' ID',
        'order' => $settings['order'],
        'ignore_sticky_posts' => true,
        'no_found_rows' => true,
        'suppress_filters' => false,
    ];
    if ($settings['exclude_current'] && get_the_ID()) {
        $args['post__not_in'] = [get_the_ID()];
    }
    if ($settings['terms']) {
        $tax = get_taxonomy($taxonomy);
        if (!$tax || !$tax->public || !is_object_in_taxonomy($post_type, $taxonomy)) {
            return [];
        }
        $args['tax_query'][] = ['taxonomy' => $taxonomy, 'field' => 'term_id', 'terms' => $settings['terms']];
    }
    if ($products && function_exists('wc_get_product_visibility_term_ids')) {
        $visibility = wc_get_product_visibility_term_ids();
        if (!empty($visibility['exclude-from-catalog'])) {
            $args['tax_query'][] = [
                'taxonomy' => 'product_visibility', 'field' => 'term_taxonomy_id',
                'terms' => [$visibility['exclude-from-catalog']], 'operator' => 'NOT IN',
            ];
        }
    }
    $rows = [];
    $posts = $reuse && !$products && !is_user_logged_in() && !is_preview() && !(defined('REST_REQUEST') && REST_REQUEST)
        ? \Voxyframe\Core\Cache::listing($args) : get_posts($args);
    foreach ($posts as $post) {
        if ($post->post_type !== $post_type || 'publish' !== $post->post_status || '' !== $post->post_password) {
            continue;
        }
        if ($products) {
            $product = wc_get_product($post->ID);
            if (!$product || !in_array($product->get_catalog_visibility(), ['visible', 'catalog'], true) || !$product->is_visible()) {
                continue;
            }
        }
        $rows[] = $post;
    }
    return $rows;
}

if (! function_exists('voxycure_get_related_posts')) {
    /** Resolve public posts or catalog products in selection order. */
    function voxycure_get_related_posts(array $ids, string $post_type = 'post'): array
    {
        $ids = \Voxyframe\Core\FieldValue::relationship_ids($ids);
        if (!$ids || !is_post_type_viewable($post_type) || ('product' === $post_type && !function_exists('wc_get_product'))) {
            return [];
        }
        $posts = get_posts([
            'post_type' => $post_type,
            'post_status' => 'publish',
            'has_password' => false,
            'post__in' => $ids,
            'orderby' => 'post__in',
            'posts_per_page' => count($ids),
            'suppress_filters' => false,
        ]);
        return array_values(array_filter($posts, static function ($post) use ($post_type, $ids) {
            if ($post_type !== $post->post_type || !in_array($post->ID, $ids, true)
                || 'publish' !== $post->post_status || '' !== $post->post_password) {
                return false;
            }
            if ('product' === $post_type) {
                $product = wc_get_product($post->ID);
                return $product && 'hidden' !== $product->get_catalog_visibility();
            }
            return true;
        }));
    }
}

/**
 * Get a post meta field (like ACF get_field)
 *
 * @param string $field_name Field key
 * @param int|null $post_id Post ID, defaults to current post
 * @param mixed $default Default value if not found
 * @return mixed
 */
if (! function_exists('voxycure_get_field')) {
    function voxycure_get_field($key, $post_id = null, $default = null)
    {
        if (! $post_id) {
            $post_id = get_the_ID();
        }

        if (! $post_id) {
            return $default;
        }

        $value = get_post_meta((int) $post_id, sanitize_key((string) $key), true);

        // Handle falsy but valid values like 0, '0', false, arrays, etc.
        return $value !== '' ? $value : $default;
    }
}

/** Return the shared code-first registry. */
if (!function_exists('voxycure_registry')) {
    function voxycure_registry(): \Voxyframe\Core\Registry
    {
        return \Voxyframe\Core\Registry::instance();
    }
}

/**
 * Get an option from wp_options (supports nested array/object with dot notation)
 *
 * @param string $key Dot notation key (e.g., 'colors.primary_color')
 * @param mixed $default Default value if not found
 * @return mixed
 */
if (! function_exists('voxycure_get_option')) {
    function voxycure_get_option($key, $default = null)
    {
        if (empty($key)) {
            return $default;
        }

        $keys = explode('.', $key);
        $top_key = array_shift($keys);

        // Get top-level option
        $value = get_option($top_key);

        if ($value === false) {
            return $default;
        }

        // Drill down nested keys
        foreach ($keys as $segment) {
            if ($segment === '') {
                continue; // Skip empty segments.
            }

            if (is_array($value) && array_key_exists($segment, $value)) {
                $value = $value[$segment];
            } elseif (is_object($value) && property_exists($value, $segment)) {
                $value = $value->$segment;
            } else {
                return $default;
            }
        }

        return $value;
    }
}
