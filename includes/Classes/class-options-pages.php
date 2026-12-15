<?php

/**
 * Create custom options pages for settings.
 *
 * Handles admin interface to create custom page and show available fields inside it.
 *
 * @package Voxyframe\OptionsPage
 */

declare(strict_types=1);

namespace Voxyframe\OptionsPage;

use Voxyframe\Core\Registry;

/**
 * Class OptionsPage
 *
 * Manages the registration and handling of custom options pages.
 */
class OptionsPage
{

    /**
     * Stores loaded option pages for reference in other hooks.
     *
     * @var array<string, object>
     */
    public static array $pages = [];

    /**
     * Initialize the options page hooks.
     */
    public static function init(): void
    {
        add_action('admin_menu', [self::class, 'register_menu_pages']);
        add_action('admin_enqueue_scripts', [self::class, 'enqueue_admin_assets']);
        add_filter('admin_body_class', [self::class, 'add_admin_body_class']);
    }

    /**
     * Registers all dynamic option pages.
     */
    public static function register_menu_pages(): void
    {
        $option_pages = self::get_option_pages();
        if (empty($option_pages)) {
            return;
        }

        $top_pages = array_filter(
            $option_pages,
            static fn($p) => empty($p->parent_slug)
        );

        $sub_pages = array_filter(
            $option_pages,
            static fn($p) => ! empty($p->parent_slug)
        );

        foreach ($top_pages as $page) {
            self::register_page($page, false);
        }

        foreach ($sub_pages as $page) {
            self::register_page($page, true);
        }
    }

    /**
     * Register a menu or submenu page.
     *
     * @param object $page      The page data.
     * @param bool   $is_sub    Whether it is a subpage.
     */
    private static function register_page(object $page, bool $is_sub): void
    {
        if (empty($page->slug)) {
            return;
        }

        $menu_slug              = sanitize_key($page->slug);
        self::$pages[$menu_slug] = $page;

        $capability = $page->capability ?? 'manage_options';
        $menu_title = $page->name ?? $menu_slug;
        $page_title = $page->page_title ?? $menu_title;

        $callback = static function () use ($menu_slug) {
            self::output_app_root($menu_slug);
        };

        if ($is_sub) {
            $parent_slug = sanitize_key($page->parent_slug);

            add_submenu_page(
                $parent_slug,
                $page_title,
                $menu_title,
                $capability,
                $menu_slug,
                $callback
            );
        } else {
            add_menu_page(
                $page_title,
                $menu_title,
                $capability,
                $menu_slug,
                $callback,
                $page->icon ?? 'dashicons-admin-generic',
                $page->position ?? null
            );
        }
    }

    /**
     * Adds a body class for custom option pages.
     *
     * @param string $classes Admin body classes.
     * @return string Modified body classes.
     */
    public static function add_admin_body_class(string $classes): string
    {
        if (empty(self::$pages)) {
            return $classes;
        }

        $screen = get_current_screen();
        if (! $screen || empty($screen->base)) {
            return $classes;
        }

        $slug = null;

        if (str_starts_with($screen->base, 'toplevel_page_')) {
            $slug = substr($screen->base, strlen('toplevel_page_'));
        } elseif (str_contains($screen->base, '_page_')) {
            [, $slug] = explode('_page_', $screen->base, 2);
        }

        if ($slug && isset(self::$pages[$slug])) {
            $classes .= ' voxycure-options-page';
        }

        return $classes;
    }

    /**
     * Enqueues assets and passes localized data to JS.
     *
     * @param string $hook The current admin page hook.
     */
    public static function enqueue_admin_assets(string $hook): void
    {
        if (empty(self::$pages)) {
            return;
        }

        $menu_slug = null;

        if (str_starts_with($hook, 'toplevel_page_')) {
            $menu_slug = substr($hook, strlen('toplevel_page_'));
        } elseif (str_contains($hook, '_page_')) {
            [, $menu_slug] = explode('_page_', $hook, 2);
        }

        if (! $menu_slug || ! isset(self::$pages[$menu_slug])) {
            return;
        }

        // Directly use the stored page object instead of re-querying
        $page_data = self::$pages[$menu_slug];
        if (! $page_data) {
            return;
        }

        $style_file = VOXYFRAME_DIR . '/build/css/editor.asset.php';
        $style = is_file($style_file) ? require $style_file : [];
        wp_enqueue_style('voxycure-admin-style', VOXYFRAME_URL . 'build/css/editor.css', [], $style['version'] ?? VOXYFRAME_VER);
        wp_enqueue_style('wp-components');

        wp_enqueue_style('wp-edit-post');
        wp_enqueue_media();

        $asset_file = VOXYFRAME_DIR . '/build/admin/options-page/index.asset.php';
        $asset = is_file($asset_file) ? require $asset_file : [];

        // Custom controls publish their component before the screen loads.
        $controls = array_filter(
            Registry::instance()->control_scripts(),
            static fn(string $handle): bool => wp_script_is($handle, 'registered')
        );

        wp_enqueue_script(
            'voxyframe-options-script',
            VOXYFRAME_URL . 'build/admin/options-page/index.js',
            array_merge($asset['dependencies'] ?? ['wp-element', 'wp-components', 'wp-api-fetch', 'wp-i18n'], array_values($controls)),
            $asset['version'] ?? VOXYFRAME_VER,
            true
        );

        wp_localize_script(
            'voxyframe-options-script',
            'VoxyframeOptionsPageData',
            [
                'page'   => get_object_vars($page_data),
                'fields' => is_array($page_data->fields) ? array_map('get_object_vars', $page_data->fields) : [],
            ]
        );
    }

    /**
     * Output the root div for React app.
     *
     * @param string $menu_slug Menu slug used for data attributes.
     */
    private static function output_app_root(string $menu_slug): void
    {
        echo '<div id="voxycure-options-page-root" data-menu-slug="' . esc_attr($menu_slug) . '"></div>';
    }

    /**
     * Retrieves all option pages from developer registrations.
     *
     * @return array<int, object> List of option pages.
     */
    private static function get_option_pages(): array
    {
        return Registry::instance()->objects('option_pages');
    }
}

OptionsPage::init();
