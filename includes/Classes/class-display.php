<?php
declare(strict_types=1);

namespace Voxyframe\Core;

defined('ABSPATH') || exit;

final class Display
{
    /** Presentation only. Do not store confidential data in block attributes. */
    public static function visible(array $rule): bool
    {
        if (array_diff(array_keys($rule), ['login', 'roles', 'from', 'until'])) {
            return false;
        }
        if (array_key_exists('login', $rule) && $rule['login'] !== is_user_logged_in()) {
            return false;
        }
        if (array_key_exists('roles', $rule) && (!is_array($rule['roles'])
            || !array_intersect(wp_get_current_user()->roles, $rule['roles']))) {
            return false;
        }
        foreach (['from', 'until'] as $key) {
            if (!array_key_exists($key, $rule)) {
                continue;
            }
            $raw = $rule[$key];
            if (!is_string($raw) || !preg_match('/^\d{4}-\d\d-\d\d \d\d:\d\d$/D', $raw)) {
                return false;
            }
            $date = \DateTimeImmutable::createFromFormat('!Y-m-d H:i', $raw, wp_timezone());
            if (!$date || $date->format('Y-m-d H:i') !== $raw
                || ('from' === $key ? time() < $date->getTimestamp() : time() >= $date->getTimestamp())) {
                return false;
            }
        }
        return true;
    }

    /** Return plain text. The template still escapes for its final HTML context. */
    public static function expand(string $text, int $id): string
    {
        $post = $id ? get_post($id) : null;
        $public = $post && is_post_publicly_viewable($post) && '' === $post->post_password;
        return preg_replace_callback('/\{\{(post_title|post_url|author|featured_image|site_name|site_url)\}\}/',
            static function ($match) use ($post, $public) {
                $value = match ($match[1]) {
                    'site_name' => get_bloginfo('name'),
                    'site_url' => home_url('/'),
                    'post_title' => $public ? $post->post_title : '',
                    'post_url' => $public ? get_permalink($post) : '',
                    'author' => $public ? get_the_author_meta('display_name', $post->post_author) : '',
                    'featured_image' => $public ? get_the_post_thumbnail_url($post, 'full') : '',
                };
                return wp_strip_all_tags((string) $value);
            }, $text);
    }
}
