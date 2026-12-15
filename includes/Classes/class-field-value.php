<?php

/**
 * Field value validation and sanitization shared by REST and post meta.
 *
 * @package Voxyframe\Core
 */

declare(strict_types=1);

namespace Voxyframe\Core;

defined('ABSPATH') || exit;

final class FieldValue
{
    public static function responsive_bounds(object $field): array
    {
        $min = (float) ($field->min ?? 0);
        return [$min, max($min, (float) ($field->max ?? 1000))];
    }

    public static function query_limit(object $field): int
    {
        return min(50, max(1, (int) ($field->max ?? 12)));
    }

    /** Keep the query data separate from trusted post type and taxonomy names. */
    public static function query_settings($value, object $field): array
    {
        $input = is_array($value) ? $value : [];
        $sort = $input['orderby'] ?? 'date';
        return [
            'limit' => min(self::query_limit($field), max(1, (int) ($input['limit'] ?? 6))),
            'offset' => min(1000, max(0, (int) ($input['offset'] ?? 0))),
            'orderby' => in_array($sort, ['date', 'modified', 'title', 'menu_order'], true) ? $sort : 'date',
            'order' => 'ASC' === ($input['order'] ?? '') ? 'ASC' : 'DESC',
            'exclude_current' => rest_sanitize_boolean($input['exclude_current'] ?? false),
            'terms' => !empty($field->taxonomy) ? self::relationship_ids($input['terms'] ?? [], 20) : [],
        ];
    }

    /** Index the developer's layout list by its stable, stored name. */
    public static function layouts(object $field): array
    {
        $layouts = [];
        foreach ((array) ($field->layouts ?? []) as $layout) {
            $layout = (object) $layout;
            $name = $layout->name ?? '';
            if (!is_string($name) || !preg_match('/^[a-z][a-z0-9_-]*$/D', $name) || isset($layouts[$name])) {
                continue;
            }
            $layouts[$name] = $layout;
        }
        return $layouts;
    }

    public static function contains_flexible(object $field): bool
    {
        return self::needs_render_validation($field, false);
    }

    public static function needs_render_validation(object $field, bool $custom = true): bool
    {
        if (($custom && str_starts_with($field->type ?? '', 'vx_')) || 'flexible_content' === ($field->type ?? '')) {
            return true;
        }
        if ('repeater' === ($field->type ?? '')) {
            foreach ((array) ($field->fields ?? []) as $child) {
                if (self::needs_render_validation((object) $child, $custom)) {
                    return true;
                }
            }
        }
        return false;
    }

    /** Each flexible row can only contain fields belonging to its own layout. */
    private static function sanitize_rows(array $value, object $field): array
    {
        $flexible = 'flexible_content' === $field->type;
        $layouts = $flexible ? self::layouts($field) : [];
        $max = $flexible ? (int) ($field->max ?? 0) : 0;
        $rows = [];
        foreach ($value as $row) {
            if (!is_array($row)) {
                continue;
            }
            $definition = $field;
            $clean = [];
            if ($flexible) {
                $name = $row['layout'] ?? null;
                if (!is_string($name) || !isset($layouts[$name])) {
                    continue;
                }
                $definition = $layouts[$name];
                $clean['layout'] = $name;
            }
            foreach ((array) ($definition->fields ?? []) as $child) {
                $child = (object) $child;
                $key = sanitize_key((string) ($child->field_key ?? ''));
                if ('' !== $key && !($flexible && 'layout' === $key) && array_key_exists($key, $row)) {
                    $clean[$key] = self::sanitize($row[$key], $child);
                }
            }
            $rows[] = $clean;
            if ($max > 0 && count($rows) >= $max) {
                break;
            }
        }
        return $rows;
    }

    public static function relationship_limit(object $field): int
    {
        return max(1, min(50, (int) ($field->max ?? 10)));
    }

    /** Keep selection order. Never convert negative or malformed input into a different ID. */
    public static function relationship_ids($value, int $limit = 50): array
    {
        $ids = [];
        foreach (is_array($value) ? $value : [] as $item) {
            if (!is_int($item) && !is_string($item)) {
                continue;
            }
            $id = filter_var($item, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if (false !== $id) {
                $ids[$id] = $id;
                if (count($ids) >= $limit) {
                    break;
                }
            }
        }
        return array_values($ids);
    }

    /** @param mixed $value @param object|array<string,mixed> $field @return mixed */
    public static function sanitize($value, $field)
    {
        $field = (object) $field;
        $type  = (string) ($field->type ?? 'text');

        if (str_starts_with($type, 'vx_')) {
            $control = Registry::instance()->control($type);
            if (!$control || !is_string($value)) {
                return '';
            }
            $text = sanitize_text_field($value);
            return true === ($control['validate'])($text) ? $text : '';
        }

        if ('query' === $type) {
            return self::query_settings($value, $field);
        }
        if ('responsive' === $type) {
            [$min, $max] = self::responsive_bounds($field);
            $values = ['desktop' => min($max, max($min, 0))];
            foreach (['desktop', 'tablet', 'mobile'] as $device) {
                $number = is_array($value) ? ($value[$device] ?? null) : null;
                if (is_numeric($number) && is_finite((float) $number)) {
                    $values[$device] = min($max, max($min, (float) $number));
                }
            }
            return $values;
        }
        if ('relationship' === $type) {
            return self::relationship_ids($value, self::relationship_limit($field));
        }
        if ('flexible_content' === $type || 'repeater' === $type) {
            return is_array($value) ? self::sanitize_rows($value, $field) : [];
        }

        if (!is_scalar($value) && !in_array($type, ['image', 'link_button', 'gallery', 'checkbox', 'multi_select'], true)) {
            $value = '';
        }

        switch ($type) {
            case 'toggle':
                return rest_sanitize_boolean($value);
            case 'number':
            case 'range_slider':
                return is_numeric($value) ? (float) $value : 0;
            case 'textarea':
                return sanitize_textarea_field((string) $value);
            case 'url':
                return esc_url_raw((string) $value);
            case 'image':
            case 'link_button':
                return self::sanitize_map($value, 'link_button' === $type ? 'text' : 'id');
            case 'gallery':
                if (!is_array($value)) {
                    return [];
                }
                return array_values(array_map([self::class, 'sanitize_map'], array_filter($value, 'is_array')));
            case 'checkbox':
                if (empty($field->options)) {
                    return is_scalar($value) && rest_sanitize_boolean($value);
                }
                // Fall through for checkbox groups.
            case 'multi_select':
                return is_array($value) ? array_values(array_map('sanitize_text_field', array_filter($value, 'is_scalar'))) : [];
            default:
                return sanitize_text_field((string) $value);
        }
    }

    /** @param mixed $value @return array<string,mixed> */
    private static function sanitize_map($value, string $property = 'id'): array
    {
        if (!is_array($value)) {
            return [];
        }

        $clean = [];
        foreach ($value as $key => $item) {
            if (!is_scalar($item) || ($key !== $property && 'url' !== $key)) {
                continue;
            }
            if ('url' === $key) {
                $clean[$key] = esc_url_raw((string) $item);
            } elseif ('id' === $key) {
                $clean[$key] = absint($item);
            } else {
                $clean[$key] = sanitize_text_field((string) $item);
            }
        }

        return $clean;
    }
}
