<?php

declare(strict_types=1);

namespace Voxyframe\Core;

defined('ABSPATH') || exit;

/** Mirrors the editor's conditional rules for templates that opt into them. */
final class Conditions
{
    public static function matches(array $values, $node, int $depth = 0): bool
    {
        if (!$node || $depth > 20) {
            return 0 === $depth && !$node;
        }
        if (!is_object($node) && !is_array($node)) {
            return false;
        }
        $node = (array) $node;
        if (isset($node['field'])) {
            return self::rule($values, $node);
        }
        $list = isset($node[0]);
        $rules = $list ? $node : ($node['rules'] ?? []);
        if (!is_array($rules) || !$rules) {
            return false;
        }
        $relation = $list ? (is_array($rules[0]) && isset($rules[0][0]) ? 'OR' : 'AND') : strtoupper((string) ($node['relation'] ?? 'AND'));
        if (!in_array($relation, ['AND', 'OR'], true)) {
            return false;
        }
        foreach ($rules as $child) {
            $result = self::matches($values, $child, $depth + 1);
            if ($result === ('OR' === $relation)) {
                return $result;
            }
        }
        return 'AND' === $relation;
    }

    private static function normalize($value)
    {
        return match ($value) {
            'true' => true,
            'false' => false,
            default => $value,
        };
    }

    private static function equal($left, $right): bool
    {
        $left = self::normalize($left);
        $right = self::normalize($right);
        if (!is_scalar($left) || !is_scalar($right)) {
            return false;
        }
        if (is_string($left) && is_string($right)) {
            return $left === $right;
        }
        if (is_string($left) && '' === trim($left)) {
            $left = 0;
        }
        if (is_string($right) && '' === trim($right)) {
            $right = 0;
        }
        return (is_numeric($left) || is_bool($left)) && (is_numeric($right) || is_bool($right))
            && (float) $left === (float) $right;
    }

    private static function member($value, array $choices): bool
    {
        foreach ($choices as $choice) {
            if (self::equal($value, $choice)) {
                return true;
            }
        }
        return false;
    }

    private static function rule(array $values, array $rule): bool
    {
        if (!is_string($rule['field']) || '' === $rule['field']) {
            return false;
        }
        $actual = $values;
        foreach (explode('.', $rule['field']) as $key) {
            $actual = is_object($actual) ? ($actual->{$key} ?? '') : (is_array($actual) ? ($actual[$key] ?? '') : '');
        }
        $actual = self::normalize($actual);
        $expected = $rule['value'] ?? null;
        $empty = '' === $actual || false === $actual || [] === $actual || (is_object($actual) && !(array) $actual);
        $numbers = is_numeric($actual) && is_numeric($expected);
        $strings = is_string($actual) && is_string($expected);
        $op = $rule['operator'] ?? '';
        return match ($op) {
            '==' => self::equal($actual, $expected),
            '!=' => !self::equal($actual, $expected),
            'empty' => $empty,
            'not_empty' => !$empty,
            'in', 'not_in' => is_array($expected) && (self::member($actual, $expected) === ('in' === $op)),
            'contains', 'not_contains' => (is_array($actual) ? self::member($expected, $actual) :
                ($strings && str_contains($actual, $expected))) === ('contains' === $op),
            'starts_with' => $strings && str_starts_with($actual, $expected),
            'ends_with' => $strings && str_ends_with($actual, $expected),
            'between' => is_numeric($actual) && is_array($expected) && count($expected) === 2 &&
                is_numeric($expected[0] ?? null) && is_numeric($expected[1] ?? null) &&
                $actual >= $expected[0] && $actual <= $expected[1],
            '>' => $numbers && $actual > $expected,
            '<' => $numbers && $actual < $expected,
            '>=' => $numbers && $actual >= $expected,
            '<=' => $numbers && $actual <= $expected,
            default => false,
        };
    }
}
