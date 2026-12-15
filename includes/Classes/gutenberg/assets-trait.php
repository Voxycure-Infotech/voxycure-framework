<?php

declare(strict_types=1);

namespace Voxyframe\Gutenberg;

/**
 * Handles enqueueing Gutenberg editor assets.
 */
trait AssetsTrait
{
    /**
     * Enqueues assets for the block editor.
     */
    public static function enqueue_editor_assets(): void
    {
        $screen = function_exists('get_current_screen') ? get_current_screen() : false;
        if (!is_admin() || !$screen || !method_exists($screen, 'is_block_editor') || !$screen->is_block_editor()) {
            return;
        }

        wp_enqueue_style(
            'voxycure-editor',
            esc_url(VOXYFRAME_URL . 'build/css/editor.css'),
            ['wp-edit-blocks'],
            self::get_asset_file_metadata('build/css/editor.js')['version']
        );
    }

    public static function enqueue_editor_scripts(): void
    {
        // Inspector panels live outside the canvas in iframe editors.
        self::enqueue_editor_assets();
        self::load_meta_fields();
        $block_js_data = self::get_block_js_data();
        if (!$block_js_data) {
            return;
        }
        foreach ($block_js_data as $id => $config) {
            $block_js_data[$id]['fields'] = self::parse_fields_for_js($config['fields']);
        }

        $editor_script_path = 'build/admin/create-block/index.js';
        $editor_assets      = self::get_asset_file_metadata($editor_script_path);
        foreach (\Voxyframe\Core\Registry::instance()->control_scripts() as $handle) {
            if (wp_script_is($handle, 'registered')) {
                $editor_assets['dependencies'][] = $handle;
            }
        }
        if (in_array(true, array_column($block_js_data, 'livePreview'), true)) {
            $editor_assets['dependencies'][] = 'wp-server-side-render';
        }

        wp_enqueue_script(
            'voxycure-editor',
            esc_url(VOXYFRAME_URL . $editor_script_path),
            $editor_assets['dependencies'],
            $editor_assets['version'],
            true
        );

        wp_localize_script('voxycure-editor', 'voxycureWPBlocks', $block_js_data);
    }

    /**
     * Loads asset metadata for dynamically built scripts.
     */
    protected static function get_asset_file_metadata(string $script_path): array
    {
        $normalized_path = ltrim(str_replace(['..', '\\'], '', $script_path), '/');
        $asset_file      = VOXYFRAME_DIR . '/' . str_replace('.js', '.asset.php', $normalized_path);

        if (file_exists($asset_file)) {
            $asset_data = require $asset_file;
            if (
                is_array($asset_data) &&
                isset($asset_data['dependencies'], $asset_data['version'])
            ) {
                return $asset_data;
            }
        }

        return [
            'dependencies' => [],
            'version'      => VOXYFRAME_VER,
        ];
    }
}
