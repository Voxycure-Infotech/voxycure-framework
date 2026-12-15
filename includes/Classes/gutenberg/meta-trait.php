<?php

declare(strict_types=1);

namespace Voxyframe\Gutenberg;

use Voxyframe\Core\Registry;

/**
 * Handles post meta panels for the block editor.
 */
trait MetaTrait
{
    /**
     * Loads meta fields for post types that support them.
     */
    public static function load_meta_fields(): void
    {
        if (!function_exists('get_current_screen')) {
            return;
        }

        $current_screen = get_current_screen();
        if (!$current_screen || empty($current_screen->post_type) || !post_type_supports($current_screen->post_type, 'custom-fields')) {
            return;
        }

        $page_settings = Registry::instance()->objects('field_groups');

        if (empty($page_settings)) {
            return;
        }

        $filtered_settings = [];
        foreach ($page_settings as $setting) {
            if ('woocommerce' === ($setting->editor ?? '')) {
                continue;
            }
            $post_types = (array) ($setting->post_types ?? ['page']);
            if (in_array($current_screen->post_type, $post_types, true)) {
                $filtered_settings[] = $setting;
            }
        }

        if (empty($filtered_settings)) {
            return;
        }

        $meta_script_path = 'build/admin/settings-panel/index.js';
        $meta_assets      = self::get_asset_file_metadata($meta_script_path);

        wp_enqueue_script(
            'voxyframe-meta',
            esc_url(VOXYFRAME_URL . $meta_script_path),
            $meta_assets['dependencies'],
            $meta_assets['version'],
            true
        );

        wp_localize_script('voxyframe-meta', 'VoxyFrameMeta', $filtered_settings);
    }
}
