<?php

declare(strict_types=1);

namespace Voxyframe\Components;

use Voxyframe\Core\Registry;
use WP_Post;

/**
 * Provides reusable, block-built content fragments for theme developers.
 *
 * Components are stored as a private WordPress post type and inserted through
 * the dynamic `voxyframe/voxy-components` block. No content leaves the site.
 */
final class Components
{
    public const POST_TYPE = 'voxy-components';
    public const BLOCK_ID  = 'voxy-components';

    /** @var int[] Component IDs currently being rendered. */
    private static array $render_stack = [];

    /** REST route prefix created for the component post type. */
    private static string $rest_route = '/wp/v2/voxy-components';

    /** Connect the post type and block definition to WordPress. */
    public static function init(): void
    {
        add_action('init', [self::class, 'register_post_type'], 5);
        add_action('voxycure/register', [self::class, 'register_block'], 5);
    }

    /** Register the private Components editing screen. */
    public static function register_post_type(): void
    {
        if (!self::is_enabled() || post_type_exists(self::POST_TYPE)) {
            return;
        }

        $labels = [
            'name'                  => __('Reusable Components', 'voxycure-framework'),
            'singular_name'         => __('Reusable Component', 'voxycure-framework'),
            'menu_name'             => __('Components', 'voxycure-framework'),
            'name_admin_bar'        => __('Component', 'voxycure-framework'),
            'add_new'               => __('Add New', 'voxycure-framework'),
            'add_new_item'          => __('Add New Component', 'voxycure-framework'),
            'edit_item'             => __('Edit Component', 'voxycure-framework'),
            'new_item'              => __('New Component', 'voxycure-framework'),
            'view_item'             => __('View Component', 'voxycure-framework'),
            'search_items'          => __('Search Components', 'voxycure-framework'),
            'not_found'             => __('No components found.', 'voxycure-framework'),
            'not_found_in_trash'    => __('No components found in Trash.', 'voxycure-framework'),
            'all_items'             => __('All Components', 'voxycure-framework'),
            'item_published'        => __('Component published.', 'voxycure-framework'),
            'item_updated'          => __('Component updated.', 'voxycure-framework'),
        ];

        $args = [
            'labels'              => $labels,
            'public'              => false,
            'publicly_queryable'  => false,
            'exclude_from_search' => true,
            'show_ui'             => true,
            'show_in_menu'        => true,
            'show_in_rest'        => true,
            'menu_icon'           => 'dashicons-layout',
            'supports'            => ['title', 'editor', 'revisions'],
            'has_archive'         => false,
            'rewrite'             => false,
            'query_var'           => false,
            'map_meta_cap'        => true,
            'delete_with_user'    => false,
        ];

        /**
         * Filters the internal Components post type arguments.
         *
         * Keep `publicly_queryable` false unless components must deliberately
         * have their own public URLs.
         */
        $args = (array) apply_filters('voxycure_components_post_type_args', $args);
        self::$rest_route = '/' . trim((string) ($args['rest_namespace'] ?? 'wp/v2'), '/')
            . '/' . trim((string) ($args['rest_base'] ?? self::POST_TYPE), '/');

        add_filter('rest_request_before_callbacks', [self::class, 'protect_rest_route'], 10, 3);
        register_post_type(self::POST_TYPE, $args);
    }

    /**
     * Keep component source private while allowing authenticated block editing.
     *
     * @param mixed $response Existing pre-dispatch response.
     * @param mixed $handler  Matched REST route handler.
     * @param mixed $request  WordPress REST request.
     * @return mixed
     */
    public static function protect_rest_route($response, $handler, $request)
    {
        unset($handler);

        if (!is_object($request) || !method_exists($request, 'get_route')) {
            return $response;
        }

        $route = rtrim((string) $request->get_route(), '/');
        if ($route !== self::$rest_route && !str_starts_with($route, self::$rest_route . '/')) {
            return $response;
        }

        if (current_user_can('edit_posts')) {
            return $response;
        }

        return new \WP_Error(
            'voxycure_component_rest_forbidden',
            __('You are not allowed to access reusable components.', 'voxycure-framework'),
            ['status' => rest_authorization_required_code()]
        );
    }

    /** Register the selector block through the public framework Registry. */
    public static function register_block(Registry $registry): void
    {
        if (!self::is_enabled()) {
            return;
        }

        $registry->register_block(self::BLOCK_ID, [
            'label'           => __('Reusable Component', 'voxycure-framework'),
            'description'     => __('Insert a published component built in the block editor.', 'voxycure-framework'),
            'category'        => 'design',
            'icon'            => 'layout',
            'keywords'        => ['component', 'reusable', 'content'],
            'render_callback' => [self::class, 'render'],
            'cache_ttl'       => 0,
            'fields'          => [
                [
                    'field_key'    => 'selected_component',
                    'label'        => __('Component', 'voxycure-framework'),
                    'type'         => 'select',
                    'default_value'=> '',
                    'required'     => true,
                    'options_callback' => static fn() => self::editor_options(),
                ],
            ],
        ]);
    }

    /**
     * Render a selected component with the normal WordPress content pipeline.
     *
     * @param array<string,mixed> $attributes Saved block attributes.
     * @param string              $content    Inner block content (unused).
     * @param mixed               $block      WordPress block instance.
     */
    public static function render(array $attributes, string $content = '', $block = null): string
    {
        unset($content, $block);

        $component_id = absint($attributes['selected_component'] ?? 0);
        if (0 === $component_id) {
            return self::editor_notice(__('Choose a component in the block settings.', 'voxycure-framework'));
        }

        $component = get_post($component_id);
        if (!$component instanceof WP_Post
            || self::POST_TYPE !== $component->post_type
            || 'publish' !== $component->post_status
            || '' !== ($component->post_password ?? '')
        ) {
            return self::editor_notice(__('The selected component is unavailable or not published.', 'voxycure-framework'));
        }

        $max_depth = max(1, (int) apply_filters('voxycure_component_max_depth', 10, $component_id));
        if (in_array($component_id, self::$render_stack, true) || count(self::$render_stack) >= $max_depth) {
            return self::editor_notice(__('A recursive component reference was prevented.', 'voxycure-framework'));
        }

        self::$render_stack[] = $component_id;
        try {
            $html = (string) apply_filters('the_content', $component->post_content);

            /** Filters final reusable component HTML. */
            return (string) apply_filters('voxycure_component_html', $html, $component, $attributes);
        } finally {
            array_pop(self::$render_stack);
        }
    }

    /** Build the editor dropdown without querying component content on frontend requests. */
    private static function editor_options(): array
    {
        $options = [
            ['value' => '', 'label' => __('Choose a component', 'voxycure-framework')],
        ];

        if (!is_admin()) {
            return $options;
        }

        $components = get_posts([
            'post_type'              => self::POST_TYPE,
            'post_status'            => 'publish',
            'posts_per_page'         => -1,
            'has_password'           => false,
            'orderby'                => 'title',
            'order'                  => 'ASC',
            'no_found_rows'          => true,
            'update_post_meta_cache' => false,
            'update_post_term_cache' => false,
        ]);

        foreach ($components as $component) {
            if (!$component instanceof WP_Post) {
                continue;
            }
            $options[] = [
                'value' => (string) $component->ID,
                'label' => '' !== trim($component->post_title)
                    ? $component->post_title
                    : sprintf(__('Untitled component #%d', 'voxycure-framework'), $component->ID),
            ];
        }

        return (array) apply_filters('voxycure_component_options', $options, $components);
    }

    /** Show author-facing diagnostics without leaking internal details publicly. */
    private static function editor_notice(string $message): string
    {
        return current_user_can('edit_posts')
            ? '<div class="voxyframe-block-notice">' . esc_html($message) . '</div>'
            : '';
    }

    /** Allow installations to disable the built-in feature in one place. */
    private static function is_enabled(): bool
    {
        return (bool) apply_filters('voxycure_components_enabled', true);
    }
}

Components::init();
