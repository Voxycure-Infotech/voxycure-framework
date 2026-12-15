<?php

/**
 * Developer-facing definition registry.
 *
 * Themes and plugins add definitions on the `voxycure/register` action. The
 * registry is request-local by design: PHP definitions are already opcode
 * cached, so querying a custom database table or persistent cache here would
 * add overhead and introduce stale configuration.
 *
 * @package Voxyframe\Core
 */

declare(strict_types=1);

namespace Voxyframe\Core;

defined('ABSPATH') || exit;

final class Registry
{
    /** @var self|null */
    private static $instance = null;

    /** @var array<string,array<string,mixed>> */
    private array $definitions = [
        'post_types'    => [],
        'taxonomies'    => [],
        'blocks'        => [],
        'field_groups'  => [],
        'option_pages'  => [],
        'patterns' => [],
        'pattern_categories' => [],
    ];

    private bool $loaded = false;

    private array $field_sets = [];
    private array $modules = [];
    private array $controls = [];
    private array $option_parts = [];

    public function register_module(string $id, callable $register): void
    {
        $id = sanitize_key($id);
        if ('' === $id || isset($this->modules[$id]) || !apply_filters('voxycure_module_enabled', true, $id)) {
            return;
        }
        $this->modules[$id] = true;
        $register($this);
    }

    public function modules(): array
    {
        return array_keys($this->modules);
    }

    public function discover_blocks(string $directory = 'blocks'): array
    {
        return Discovery::scan($this, $directory);
    }

    public function has_block(string $id): bool
    {
        foreach ($this->definitions['blocks'] as $block) {
            if (sanitize_key($block['block_id'] ?? $block['id'] ?? '') === $id) {
                return true;
            }
        }
        return false;
    }

    public function register_control(string $type, string $script, callable $validate): void
    {
        if (!preg_match('/^vx_[a-z][a-z0-9_]*$/D', $type) || !$script || isset($this->controls[$type])) {
            throw new \InvalidArgumentException('Use a unique vx_ control name and a script handle.');
        }
        $this->controls[$type] = compact('script', 'validate');
    }

    public function control(string $type): ?array
    {
        return $this->controls[$type] ?? null;
    }

    public function control_scripts(): array
    {
        return array_unique(array_column($this->controls, 'script'));
    }

    /** Define reusable field lists without registering document meta. */
    public function register_field_set(string $id, array $fields): void
    {
        $id = sanitize_key($id);
        if ('' !== $id) {
            $this->field_sets[$id] = array_values($fields);
        }
    }

    public function field_set(string $id): array
    {
        $id = sanitize_key($id);
        if (!isset($this->field_sets[$id])) {
            _doing_it_wrong(__METHOD__, esc_html__('Register the field set before using it.', 'voxycure-framework'), '2.1.0');
            return [];
        }
        return $this->field_sets[$id];
    }

    public static function instance(): self
    {
        if (null === self::$instance) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * Runs developer registrations once and applies public extension filters.
     */
    public function load(): void
    {
        if ($this->loaded) {
            return;
        }

        $this->loaded = true;
        do_action('voxycure/register', $this);

        $this->replace('post_types', apply_filters('voxycure_register_post_types', $this->all('post_types')));
        $this->replace('taxonomies', apply_filters('voxycure_register_taxonomies', $this->all('taxonomies')));
        $this->replace('blocks', apply_filters('voxycure_blocks', $this->all('blocks')));
        $this->replace('field_groups', apply_filters('voxycure_meta_fields', $this->all('field_groups')));
        $this->merge_option_parts();
        $this->replace('option_pages', apply_filters('voxycure_option_pages', $this->all('option_pages')));
        foreach ($this->definitions['option_pages'] as &$page) {
            $page = self::sort_option_parts($page);
        }
        unset($page);
        $this->replace('patterns', apply_filters('voxycure_patterns', $this->all('patterns')));
        $this->replace('pattern_categories', apply_filters('voxycure_pattern_categories', $this->all('pattern_categories')));
    }

    /** @param array<string,mixed> $definition */
    public function register_post_type(string $slug, array $definition = []): void
    {
        $this->put('post_types', $slug, ['slug' => $slug] + $definition);
    }

    /** @param array<string,mixed> $definition */
    public function register_taxonomy(string $slug, array $definition = []): void
    {
        $this->put('taxonomies', $slug, ['slug' => $slug] + $definition);
    }

    /** @param array<string,mixed> $definition */
    public function register_block(string $id, array $definition = []): void
    {
        $this->put('blocks', $id, ['id' => $id] + $definition);
    }

    public function register_pattern(string $slug, array $definition): void
    {
        $this->put('patterns', $slug, ['slug' => sanitize_key($slug)] + $definition);
    }

    public function register_pattern_category(string $slug, string $label): void
    {
        $this->put('pattern_categories', $slug, ['slug' => sanitize_key($slug), 'label' => $label]);
    }

    /** @param array<string,mixed> $definition */
    public function register_field_group(string $id, array $definition = []): void
    {
        $this->put('field_groups', $id, ['id' => $id] + $definition);
    }

    /** @param array<string,mixed> $definition */
    public function register_option_page(string $slug, array $definition = []): void
    {
        $this->put('option_pages', $slug, ['slug' => $slug] + $definition);
    }

    /**
     * Adds tabs, sections or fields to an option page, whoever registered it.
     * An entry that already exists on the page only has the given settings changed.
     *
     * @param array{tabs?:array,sections?:array,fields?:array} $parts
     */
    public function extend_option_page(string $slug, array $parts): void
    {
        $slug = sanitize_key($slug);
        $this->option_parts[$slug][] = $parts;
        if ($this->loaded) {
            $this->merge_option_parts();
            if (isset($this->definitions['option_pages'][$slug])) {
                $this->definitions['option_pages'][$slug] = self::sort_option_parts($this->definitions['option_pages'][$slug]);
            }
        }
    }

    /** Runs after every registration, so the order of the calls does not matter. */
    private function merge_option_parts(): void
    {
        $identify = [
            'tabs'     => static fn(array $part): string => (string) ($part['value'] ?? ''),
            'sections' => static fn(array $part): string => ($part['tab'] ?? 'settings') . '/' . ($part['id'] ?? ''),
            // Notes have no key and are always added.
            'fields'   => static fn(array $part): string => empty($part['field_key']) ? '' : ($part['tab'] ?? 'settings') . '/' . $part['field_key'],
        ];
        foreach ($this->option_parts as $slug => $extensions) {
            if (!isset($this->definitions['option_pages'][$slug])) {
                continue;
            }
            $page = &$this->definitions['option_pages'][$slug];
            foreach ($extensions as $parts) {
                foreach ($identify as $type => $id) {
                    $list = array_values((array) ($page[$type] ?? []));
                    foreach ((array) ($parts[$type] ?? []) as $part) {
                        $part = (array) $part;
                        $index = '' === $id($part) ? false : array_search($id($part), array_map(static fn($item) => $id((array) $item), $list), true);
                        if (false === $index) {
                            $list[] = $part;
                        } else {
                            $list[$index] = array_replace((array) $list[$index], $part);
                        }
                    }
                    if ($list) {
                        $page[$type] = $list;
                    }
                }
            }
            unset($page, $this->option_parts[$slug]);
        }
    }

    /** Lower numbers come first. Entries without an order count as 10 and keep their place. */
    private static function sort_option_parts(array $page): array
    {
        $order = static fn($part): int => (int) (((array) $part)['order'] ?? 10);
        foreach (['tabs', 'sections', 'fields'] as $type) {
            if (!empty($page[$type]) && is_array($page[$type])) {
                usort($page[$type], static fn($a, $b) => $order($a) <=> $order($b));
            }
        }
        return $page;
    }

    /**
     * Returns normalized objects consumed by framework services.
     *
     * @return array<int,object>
     */
    public function objects(string $type): array
    {
        $this->load();

        return array_map([self::class, 'to_object'], array_values($this->definitions[$type] ?? []));
    }

    /** @return array<int,array<string,mixed>> */
    public function all(string $type): array
    {
        return array_values($this->definitions[$type] ?? []);
    }

    public function find_option_page(string $option_key): ?object
    {
        $this->load();
        foreach ($this->definitions['option_pages'] as $page) {
            if (($page['option_key'] ?? '') === $option_key) {
                return self::to_object($page);
            }
        }

        return null;
    }

    /** @param array<string,mixed> $definition */
    private function put(string $type, string $key, array $definition): void
    {
        $key = sanitize_key($key);
        if ('' === $key || !isset($this->definitions[$type])) {
            return;
        }

        $this->definitions[$type][$key] = $definition;
    }

    /** @param mixed $definitions */
    private function replace(string $type, $definitions): void
    {
        if (!is_array($definitions)) {
            return;
        }

        $this->definitions[$type] = [];
        foreach ($definitions as $index => $definition) {
            $data = is_object($definition) ? get_object_vars($definition) : $definition;
            if (!is_array($data)) {
                continue;
            }

            $key = (string) ($data['slug'] ?? $data['id'] ?? $data['block_id'] ?? $index);
            $this->put($type, $key, $data);
        }
    }

    /** @param mixed $value @return mixed */
    private static function to_object($value)
    {
        if (!is_array($value)) {
            return $value;
        }

        $object = new \stdClass();
        foreach ($value as $key => $item) {
            if (is_array($item) && self::is_list($item)) {
                $object->{$key} = array_map([self::class, 'to_object'], $item);
            } else {
                $object->{$key} = is_array($item) ? self::to_object($item) : $item;
            }
        }

        return $object;
    }

    /** PHP 8.0-compatible equivalent of array_is_list(). */
    private static function is_list(array $value): bool
    {
        return [] === $value || array_keys($value) === range(0, count($value) - 1);
    }
}
