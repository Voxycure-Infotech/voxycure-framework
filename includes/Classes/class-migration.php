<?php
declare(strict_types=1);

namespace Voxyframe\Core;

defined('ABSPATH') || exit;

/** Rename framework blocks and their top-level keys in an exported post body. */
final class Migration
{
    public static function plan(string $content, array $map): array
    {
        $blocks = parse_blocks($content);
        $changes = [];
        foreach ($map as $source => $rule) {
            if (!is_array($rule) || array_diff(array_keys($rule), ['to', 'keys'])
                || !is_array($rule['keys'] ?? []) || !is_string($source)
                || !is_string($rule['to'] ?? $source)) {
                throw new \InvalidArgumentException('Invalid block migration.');
            }
            $target = $rule['to'] ?? $source;
            foreach ([$source, $target] as $slug) {
                if (!preg_match('~^voxyframe/[a-z][a-z0-9-]*$~D', $slug)) {
                    throw new \InvalidArgumentException('Expected a namespaced Voxycure block.');
                }
            }
            if ($target !== $source && isset($map[$target])) {
                throw new \InvalidArgumentException('Chained block migrations are ambiguous.');
            }
            foreach ($rule['keys'] ?? [] as $old => $new) {
                if (!is_string($old) || !is_string($new) || !$old || !$new ||
                    sanitize_key($old) !== $old || sanitize_key($new) !== $new || isset($rule['keys'][$new])) {
                    throw new \InvalidArgumentException('Invalid or chained field mapping.');
                }
            }
        }
        self::walk($blocks, $map, $changes);
        return ['changes' => $changes, 'content' => $changes ? serialize_blocks($blocks) : $content];
    }

    private static function walk(array &$blocks, array $map, array &$changes): void
    {
        foreach ($blocks as &$block) {
            $name = $block['blockName'];
            if (isset($map[$name])) {
                $rule = $map[$name];
                $target = $rule['to'] ?? $name;
                $keys = [];
                foreach ($rule['keys'] ?? [] as $old => $new) {
                    if (!array_key_exists($old, $block['attrs'])) {
                        continue;
                    }
                    if (array_key_exists($new, $block['attrs'])) {
                        throw new \RuntimeException("Destination key already exists: $new");
                    }
                    $block['attrs'][$new] = $block['attrs'][$old];
                    unset($block['attrs'][$old]);
                    $keys[$old] = $new;
                }
                if ($keys || $name !== $target) {
                    $block['blockName'] = $target;
                    $changes[] = ['from' => $name, 'to' => $target, 'keys' => $keys];
                }
            }
            if (!empty($block['innerBlocks'])) {
                self::walk($block['innerBlocks'], $map, $changes);
            }
        }
    }
}
