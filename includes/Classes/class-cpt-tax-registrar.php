<?php

/**
 * Registers developer-defined post types and taxonomies with WordPress core.
 *
 * Definitions are intentionally thin wrappers around `register_post_type()`
 * and `register_taxonomy()` so new core arguments can be passed through in the
 * nested `args` array without requiring a framework release.
 *
 * @package Voxyframe\Content
 */

declare(strict_types=1);

namespace Voxyframe\Content;

use Voxyframe\Core\Registry;

defined('ABSPATH') || exit;

final class ContentTypeRegistrar
{
    public static function init(): void
    {
        add_action('init', [self::class, 'register'], 10);
    }

    /** Register all code-defined content types. */
    public static function register(): void
    {
        $registry = Registry::instance();
        $registry->load();

        foreach ($registry->objects('post_types') as $definition) {
            self::register_post_type($definition);
        }
        foreach ($registry->objects('taxonomies') as $definition) {
            self::register_taxonomy($definition);
        }

        // This local transient is created on activation; no remote service is contacted.
        if (get_transient('voxycure_flush_rewrite')) {
            flush_rewrite_rules(false);
            delete_transient('voxycure_flush_rewrite');
        }
    }

    private static function register_post_type(object $definition): void
    {
        $slug = sanitize_key((string) ($definition->slug ?? ''));
        if ('' === $slug || post_type_exists($slug)) {
            return;
        }

        $plural   = (string) ($definition->name ?? ucwords(str_replace(['-', '_'], ' ', $slug)));
        $singular = (string) ($definition->singular_name ?? $plural);
        $defaults = [
            'labels'              => self::post_type_labels($plural, $singular),
            'public'              => (bool) ($definition->public ?? true),
            'publicly_queryable'  => (bool) ($definition->publicly_queryable ?? $definition->public ?? true),
            'exclude_from_search' => (bool) ($definition->exclude_from_search ?? false),
            'show_ui'             => (bool) ($definition->show_ui ?? true),
            'show_in_menu'        => $definition->show_in_menu ?? true,
            'show_in_rest'        => (bool) ($definition->show_in_rest ?? true),
            'hierarchical'        => (bool) ($definition->hierarchical ?? false),
            'has_archive'         => $definition->has_archive ?? true,
            'rewrite'             => self::rewrite($definition, $slug),
            'menu_position'       => isset($definition->menu_position) ? (int) $definition->menu_position : null,
            'menu_icon'           => (string) ($definition->menu_icon ?? 'dashicons-admin-post'),
            'supports'            => array_values((array) ($definition->supports ?? ['title', 'editor'])),
            'capability_type'     => $definition->capability_type ?? 'post',
            'map_meta_cap'        => (bool) ($definition->map_meta_cap ?? true),
        ];

        $args = array_replace($defaults, (array) ($definition->args ?? []));
        $args = apply_filters('voxycure_post_type_args', $args, $slug, $definition);
        register_post_type($slug, $args);
    }

    private static function register_taxonomy(object $definition): void
    {
        $slug = sanitize_key((string) ($definition->slug ?? ''));
        if ('' === $slug || taxonomy_exists($slug)) {
            return;
        }

        $plural   = (string) ($definition->name ?? ucwords(str_replace(['-', '_'], ' ', $slug)));
        $singular = (string) ($definition->singular_name ?? $plural);
        $defaults = [
            'labels'            => self::taxonomy_labels($plural, $singular),
            'public'            => (bool) ($definition->public ?? true),
            'show_ui'           => (bool) ($definition->show_ui ?? true),
            'show_in_menu'      => (bool) ($definition->show_in_menu ?? true),
            'show_in_rest'      => (bool) ($definition->show_in_rest ?? true),
            'hierarchical'      => (bool) ($definition->hierarchical ?? false),
            'show_admin_column' => (bool) ($definition->show_admin_column ?? true),
            'rewrite'           => self::rewrite($definition, $slug),
        ];

        $args       = array_replace($defaults, (array) ($definition->args ?? []));
        $args       = apply_filters('voxycure_taxonomy_args', $args, $slug, $definition);
        $post_types = array_values(array_filter(array_map('sanitize_key', (array) ($definition->post_types ?? []))));
        register_taxonomy($slug, $post_types, $args);
    }

    /** @return bool|array{slug:string} */
    private static function rewrite(object $definition, string $default)
    {
        if (false === ($definition->rewrite ?? true) || 'prevent' === ($definition->rewrite_slug ?? '')) {
            return false;
        }

        $requested = (string) ($definition->rewrite_slug ?? $default);
        $slug      = sanitize_title_with_dashes('default' === $requested ? $default : $requested);
        return ['slug' => '' !== $slug ? $slug : $default];
    }

    /** @return array<string,string> */
    private static function post_type_labels(string $plural, string $singular): array
    {
        return [
            'name'          => $plural,
            'singular_name' => $singular,
            'add_new_item'  => sprintf(__('Add New %s', 'voxycure-framework'), $singular),
            'edit_item'     => sprintf(__('Edit %s', 'voxycure-framework'), $singular),
            'view_item'     => sprintf(__('View %s', 'voxycure-framework'), $singular),
            'all_items'     => sprintf(__('All %s', 'voxycure-framework'), $plural),
            'search_items'  => sprintf(__('Search %s', 'voxycure-framework'), $plural),
            'not_found'     => sprintf(__('No %s found.', 'voxycure-framework'), strtolower($plural)),
        ];
    }

    /** @return array<string,string> */
    private static function taxonomy_labels(string $plural, string $singular): array
    {
        return [
            'name'          => $plural,
            'singular_name' => $singular,
            'search_items'  => sprintf(__('Search %s', 'voxycure-framework'), $plural),
            'all_items'     => sprintf(__('All %s', 'voxycure-framework'), $plural),
            'edit_item'     => sprintf(__('Edit %s', 'voxycure-framework'), $singular),
            'update_item'   => sprintf(__('Update %s', 'voxycure-framework'), $singular),
            'add_new_item'  => sprintf(__('Add New %s', 'voxycure-framework'), $singular),
        ];
    }
}

ContentTypeRegistrar::init();
