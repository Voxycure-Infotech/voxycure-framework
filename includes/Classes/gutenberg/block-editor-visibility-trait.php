<?php

/**
 * Block Editor visibility rules for code-defined Voxycure blocks.
 *
 * This file limits only where a block is offered by the editor inserter. It
 * does not disable server registration or prevent previously saved blocks from
 * rendering on the frontend.
 *
 * @package Voxyframe\Gutenberg
 */

declare(strict_types=1);

namespace Voxyframe\Gutenberg;

use Throwable;
use Voxyframe\Core\Registry;
use WP_Block_Type_Registry;

/**
 * Filters Voxycure block availability for the current WordPress editor.
 */
trait BlockEditorVisibilityTrait
{
    /**
     * Remove scoped Voxycure blocks that do not match the current editor.
     *
     * An associative `editor_scope` is one rule. A list of rules uses OR
     * logic, while the conditions inside each rule use AND logic.
     *
     * @param bool|string[] $allowed_blocks WordPress's current allow-list.
     * @param object        $editor_context Current WP_Block_Editor_Context.
     * @return bool|string[]
     */
    public static function filter_allowed_block_types($allowed_blocks, object $editor_context)
    {
        if (false === $allowed_blocks) {
            return false;
        }

        $hidden = [];
        foreach (Registry::instance()->objects('blocks') as $block) {
            if (!property_exists($block, 'editor_scope')) {
                continue;
            }

            $block_id = sanitize_key((string) ($block->block_id ?? $block->id ?? ''));
            if ('' === $block_id) {
                continue;
            }

            $matches = self::editor_scope_matches($block->editor_scope, $editor_context);
            $matches = (bool) apply_filters(
                'voxycure_block_editor_scope_match',
                $matches,
                $block,
                $editor_context
            );

            if (!$matches) {
                $hidden[] = 'voxyframe/' . $block_id;
            }
        }

        if ([] === $hidden) {
            return $allowed_blocks;
        }

        if (true === $allowed_blocks) {
            if (!class_exists(WP_Block_Type_Registry::class)) {
                return $allowed_blocks;
            }

            $allowed_blocks = array_keys(WP_Block_Type_Registry::get_instance()->get_all_registered());
        }

        if (!is_array($allowed_blocks)) {
            return $allowed_blocks;
        }

        return array_values(array_diff($allowed_blocks, $hidden));
    }

    /**
     * Determine whether one scope or any rule in a scope list matches.
     *
     * @param mixed  $scope          Developer-provided editor scope.
     * @param object $editor_context Current WP_Block_Editor_Context.
     */
    private static function editor_scope_matches($scope, object $editor_context): bool
    {
        if (is_callable($scope)) {
            try {
                return (bool) $scope($editor_context);
            } catch (Throwable $error) {
                return false;
            }
        }

        if (is_object($scope)) {
            $scope = get_object_vars($scope);
        }

        if (!is_array($scope) || [] === $scope) {
            return true;
        }

        if (self::scope_is_list($scope)) {
            foreach ($scope as $rule) {
                if (self::editor_scope_matches($rule, $editor_context)) {
                    return true;
                }
            }

            return false;
        }

        return self::editor_scope_rule_matches($scope, $editor_context);
    }

    /**
     * Match all conditions within a single scope rule.
     *
     * Supported conditions are `post_types`, `post_ids`, `post_slugs`,
     * `template_slugs`, and `editor_contexts`.
     *
     * @param array<string,mixed> $rule
     * @param object              $editor_context
     */
    private static function editor_scope_rule_matches(array $rule, object $editor_context): bool
    {
        $post       = isset($editor_context->post) && is_object($editor_context->post)
            ? $editor_context->post
            : null;
        $conditions = 0;

        if (isset($rule['post_types'])) {
            ++$conditions;
            $post_types = self::normalize_keys($rule['post_types']);
            if (!$post || !in_array(sanitize_key((string) ($post->post_type ?? '')), $post_types, true)) {
                return false;
            }
        }

        if (isset($rule['post_ids'])) {
            ++$conditions;
            $post_ids = array_map('absint', self::to_list($rule['post_ids']));
            if (!$post || !in_array(absint($post->ID ?? 0), $post_ids, true)) {
                return false;
            }
        }

        if (isset($rule['post_slugs'])) {
            ++$conditions;
            $post_slugs = self::normalize_keys($rule['post_slugs']);
            if (!$post || !in_array(sanitize_key((string) ($post->post_name ?? '')), $post_slugs, true)) {
                return false;
            }
        }

        if (isset($rule['template_slugs'])) {
            ++$conditions;
            $template_slugs = self::normalize_keys($rule['template_slugs']);
            $template_slug  = $post ? self::template_slug((string) ($post->post_name ?? '')) : '';
            if ('' === $template_slug || !in_array($template_slug, $template_slugs, true)) {
                return false;
            }
        }

        if (isset($rule['editor_contexts'])) {
            ++$conditions;
            $contexts = array_map(
                static fn($value): string => strtolower(trim((string) $value)),
                self::to_list($rule['editor_contexts'])
            );
            if (!in_array(strtolower((string) ($editor_context->name ?? '')), $contexts, true)) {
                return false;
            }
        }

        // Reaching this point means every recognized condition matched. An
        // unknown key alone remains non-restrictive instead of hiding content.
        return true;
    }

    /** @param mixed $value @return array<int,mixed> */
    private static function to_list($value): array
    {
        if (is_object($value)) {
            $value = get_object_vars($value);
        }

        return is_array($value) ? array_values($value) : [$value];
    }

    /** @param mixed $values @return string[] */
    private static function normalize_keys($values): array
    {
        return array_values(array_filter(array_map(
            static fn($value): string => sanitize_key((string) $value),
            self::to_list($values)
        )));
    }

    /** Extract `single-product` from `theme//single-product`. */
    private static function template_slug(string $post_name): string
    {
        $parts = explode('//', strtolower(trim($post_name)));
        return sanitize_key((string) end($parts));
    }

    /** PHP 8.0-compatible equivalent of array_is_list(). */
    private static function scope_is_list(array $value): bool
    {
        return [] === $value || array_keys($value) === range(0, count($value) - 1);
    }
}
