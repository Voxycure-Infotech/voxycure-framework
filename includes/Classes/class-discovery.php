<?php
declare(strict_types=1);

namespace Voxyframe\Core;

defined('ABSPATH') || exit;

/** Only include trusted PHP from explicitly selected active theme directories. */
final class Discovery
{
    public static function scan(Registry $registry, string $directory = 'blocks'): array
    {
        if (!preg_match('~^[a-zA-Z0-9_-]+(?:/[a-zA-Z0-9_-]+)*$~D', $directory)) {
            throw new \InvalidArgumentException('Expected a theme-relative directory.');
        }
        $folders = [];
        foreach (array_unique([get_template_directory(), get_stylesheet_directory()]) as $theme) {
            $root = realpath($theme);
            if (!$root) {
                continue;
            }
            foreach (glob($root . '/' . $directory . '/*/block.php') ?: [] as $file) {
                $path = realpath($file);
                $folder = basename(dirname($file));
                if ($path && str_starts_with($path, $root . DIRECTORY_SEPARATOR)
                    && preg_match('/^[a-z][a-z0-9-]*$/D', $folder)) {
                    $uri = $theme === get_stylesheet_directory() ? get_stylesheet_directory_uri() : get_template_directory_uri();
                    $folders[$folder] = [$path, $uri . '/' . $directory . '/' . $folder];
                }
            }
        }
        $registered = [];
        foreach ($folders as $slug => [$path, $base_uri]) {
            $definition = (static function ($file) { return require $file; })($path);
            if (!is_array($definition)) {
                continue;
            }
            $id = $definition['id'] ?? $slug;
            if (!is_string($id) || !preg_match('/^[a-z][a-z0-9-]*$/D', $id)
                || $registry->has_block($id) || isset($definition['block_id'])) {
                do_action('voxycure/discovery_skipped', $slug, $id);
                continue;
            }
            $definition['label'] ??= $definition['title'] ?? $id;
            $definition['template'] ??= dirname($path) . '/render.php';
            if (!is_callable($definition['render_callback'] ?? null) && !is_file($definition['template'])) {
                do_action('voxycure/discovery_skipped', $slug, $id);
                continue;
            }
            $definition['_theme_assets'] = [];
            foreach (['style.css', 'editor.css', 'script.js'] as $file) {
                $asset = dirname($path) . '/' . $file;
                if (!is_file($asset)) {
                    continue;
                }
                $handle = 'voxycure-' . $id . '-' . str_replace('.', '-', $file);
                $uri = $base_uri . '/' . $file;
                $version = (string) filemtime($asset);
                if ('script.js' === $file) {
                    wp_register_script($handle, $uri, [], $version, true);
                } else {
                    wp_register_style($handle, $uri, [], $version);
                    $definition['editor_style_handles'][] = $handle;
                }
                if ('editor.css' !== $file) {
                    $definition['_theme_assets'][$file] = $handle;
                }
            }
            $registry->register_block($id, $definition);
            $registered[] = $id;
        }
        return $registered;
    }

    public static function enqueue(array $handles): void
    {
        if (!$handles || is_admin() || (defined('REST_REQUEST') && REST_REQUEST)) {
            return;
        }
        if (isset($handles['style.css'])) {
            wp_enqueue_style($handles['style.css']);
        }
        if (isset($handles['script.js'])) {
            wp_enqueue_script($handles['script.js']);
        }
    }
}
