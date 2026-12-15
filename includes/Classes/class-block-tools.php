<?php

declare(strict_types=1);

namespace Voxyframe\Gutenberg;

use Voxyframe\Core\Registry;

defined('ABSPATH') || exit;

/** Native WordPress patterns and read-only, explicitly public option bindings. */
final class BlockTools
{
    private static array $bindings = [];

    public static function register(): void
    {
        $registry = Registry::instance();
        $registry->load();
        foreach ($registry->all('pattern_categories') as $category) {
            $slug = sanitize_key($category['slug'] ?? '');
            if ($slug && !empty($category['label']) && !\WP_Block_Pattern_Categories_Registry::get_instance()->is_registered($slug)) {
                register_block_pattern_category($slug, ['label' => $category['label']]);
            }
        }
        foreach ($registry->all('patterns') as $pattern) {
            $slug = sanitize_key($pattern['slug'] ?? '');
            $name = 'voxyframe/' . $slug;
            if (!$slug || empty($pattern['title']) || \WP_Block_Patterns_Registry::get_instance()->is_registered($name)) {
                continue;
            }
            $args = array_intersect_key($pattern, array_flip([
                'title', 'description', 'content', 'categories', 'keywords', 'viewportWidth',
                'blockTypes', 'postTypes', 'templateTypes', 'inserter',
            ]));
            if (is_string($args['content'] ?? null) && '' !== trim($args['content'])) {
                register_block_pattern($name, $args);
            }
        }

        if (!function_exists('register_block_bindings_source')) {
            return;
        }
        self::$bindings = [];
        foreach ($registry->all('option_pages') as $page) {
            $option = $page['option_key'] ?? '';
            if (!$option || sanitize_key($option) !== $option) {
                continue;
            }
            foreach ($page['fields'] ?? [] as $field) {
                $field = (object) $field;
                if (true !== ($field->public_binding ?? false) ||
                    !in_array($field->type ?? 'text', ['text', 'textarea', 'url', 'number', 'range_slider', 'select', 'radio', 'date', 'color'], true)) {
                    continue;
                }
                $key = sanitize_key($field->field_key ?? '');
                if ('' === $key) {
                    continue;
                }
                $tab = !empty($page['tabs']) ? sanitize_key($field->tab ?? 'settings') . '.' : '';
                $path = $option . '.' . $tab . $key;
                self::$bindings[$path] = ($page['name'] ?? $option) . ' / ' . ($field->label ?? $key);
            }
        }
        if (self::$bindings && !get_block_bindings_source('voxyframe/option')) {
            register_block_bindings_source('voxyframe/option', [
                'label' => __('Voxycure settings', 'voxycure-framework'),
                'get_value_callback' => [self::class, 'value'],
            ]);
        }
    }

    public static function value(array $args): ?string
    {
        $key = $args['key'] ?? null;
        if (!is_string($key) || !isset(self::$bindings[$key])) {
            return null;
        }
        $value = voxycure_get_option($key);
        return is_scalar($value) ? wp_strip_all_tags((string) $value) : null;
    }

    public static function editor_bindings(): void
    {
        $path = 'build/admin/bindings/index';
        if (!self::$bindings || !is_file(VOXYFRAME_DIR . '/' . $path . '.asset.php')) {
            return;
        }
        $fields = [];
        foreach (self::$bindings as $key => $label) {
            $fields[] = ['label' => $label, 'args' => ['key' => $key], 'type' => 'string', 'value' => self::value(['key' => $key])];
        }
        $asset = require VOXYFRAME_DIR . '/' . $path . '.asset.php';
        wp_enqueue_script('voxycure-bindings', VOXYFRAME_URL . $path . '.js', $asset['dependencies'], $asset['version'], true);
        wp_localize_script('voxycure-bindings', 'voxycurePublicOptions', $fields);
    }
}

add_action('init', [BlockTools::class, 'register'], 25);
add_action('enqueue_block_editor_assets', [BlockTools::class, 'editor_bindings']);
