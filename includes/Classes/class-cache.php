<?php

/**
 * Opt-in dynamic block output cache.
 *
 * @package Voxyframe\Core
 */

declare(strict_types=1);

namespace Voxyframe\Core;

defined('ABSPATH') || exit;

final class Cache
{
    private const GROUP = 'voxycure_blocks';
    private static array $profile = [];
    private static array $queries = [];

    public static function start(): ?array
    {
        return defined('VOXYCURE_PROFILE') && VOXYCURE_PROFILE ? [hrtime(true), get_num_queries()] : null;
    }

    public static function record(string $id, ?array $start, string $status): void
    {
        if ($start && count(self::$profile) < 500) {
            self::$profile[] = [
                'block' => $id, 'cache' => $status,
                'ms' => round((hrtime(true) - $start[0]) / 1e6, 3),
                'queries' => get_num_queries() - $start[1],
            ];
        }
    }

    public static function profile(): array
    {
        return self::$profile;
    }

    public static function invalidate(): void
    {
        self::$queries = [];
        wp_cache_set('last_changed', microtime(), self::GROUP);
    }

    /** Request-only reuse for explicitly shared public listings. */
    public static function listing(array $args): array
    {
        $key = self::key('listing', $args);
        if (!isset(self::$queries[$key])) {
            $posts = get_posts($args);
            if (count(self::$queries) < 100) {
                self::$queries[$key] = wp_list_pluck($posts, 'ID');
            }
            return $posts;
        }
        return array_filter(array_map('get_post', self::$queries[$key]));
    }

    /** @param array<string,mixed> $attributes */
    public static function key(string $block_id, array $attributes, string $content = '', array $block_context = []): string
    {
        $context = [
            'site' => get_current_blog_id(),
            'theme' => get_stylesheet(),
            'version' => VOXYFRAME_VER,
            'generation' => [
                wp_cache_get_last_changed('posts'), wp_cache_get_last_changed('terms'),
                wp_cache_get_last_changed(self::GROUP),
            ],
            'block'      => $block_id,
            'attributes' => $attributes,
            'content'    => $content,
            'context'    => $block_context,
            'queried_id' => get_queried_object_id(),
            'post_id'    => get_the_ID(),
            'locale'     => determine_locale(),
        ];

        return 'render:' . hash('sha256', serialize($context));
    }

    /** @return string|false */
    public static function get(string $key)
    {
        return wp_cache_get($key, self::GROUP);
    }

    public static function set(string $key, string $html, int $ttl): void
    {
        wp_cache_set($key, $html, self::GROUP, max(1, $ttl));
    }
}

add_filter('debug_information', static function (array $info): array {
    $registry = Registry::instance();
    $blocks = $registry->all('blocks');
    $info['voxycure'] = [
        'label' => 'Voxycure Framework',
        'fields' => [
            'version' => ['label' => __('Version', 'voxycure-framework'), 'value' => VOXYFRAME_VER],
            'blocks' => ['label' => __('Block definitions', 'voxycure-framework'), 'value' => count($blocks)],
            'modules' => ['label' => __('Registered modules', 'voxycure-framework'), 'value' => count($registry->modules())],
            'discovered' => ['label' => __('Discovered blocks', 'voxycure-framework'), 'value' => count(array_column($blocks, '_theme_assets'))],
            'profiling' => ['label' => __('Profiling', 'voxycure-framework'), 'value' => defined('VOXYCURE_PROFILE') && VOXYCURE_PROFILE ? 'on' : 'off'],
        ],
    ];
    return $info;
});

foreach (['added_post_meta', 'updated_post_meta', 'deleted_post_meta', 'switch_theme', 'upgrader_process_complete'] as $event) {
    add_action($event, [Cache::class, 'invalidate'], 10, 0);
}
foreach (['added_option', 'updated_option', 'deleted_option'] as $event) {
    add_action($event, static function ($key): void {
        if (in_array($key, ['blogname', 'blogdescription', 'permalink_structure'], true)
            || in_array($key, array_column(Registry::instance()->all('option_pages'), 'option_key'), true)) {
            Cache::invalidate();
        }
    });
}
