<?php

/**
 * Updates from the public GitHub releases.
 *
 * WordPress calls these filters because the plugin header has an Update URI on github.com.
 *
 * @package Voxyframe\Core
 */

declare(strict_types=1);

namespace Voxyframe\Core;

defined('ABSPATH') || exit;

final class Updater
{
    /** Must stay equal to the Update URI in the plugin header. */
    public const REPOSITORY = 'https://github.com/Voxycure-Infotech/voxycure-framework';
    private const SLUG = 'voxycure-framework';

    public static function init(): void
    {
        add_filter('update_plugins_github.com', [self::class, 'check'], 10, 3);
        add_filter('plugins_api', [self::class, 'details'], 10, 3);
    }

    /**
     * Describe the latest release. WordPress compares the versions and stores the answer.
     *
     * @param mixed $update      Answer of another plugin on github.com, or false.
     * @param mixed $plugin_data Header of the plugin that is being checked.
     */
    public static function check($update, $plugin_data, string $plugin_file)
    {
        if (plugin_basename(VOXYFRAME_FILE) !== $plugin_file) {
            return $update;
        }
        // An update replaces the whole folder, which would delete a Git working copy.
        if (file_exists(VOXYFRAME_DIR . '/.git')) {
            return false;
        }
        $release = self::release();
        return $release ? [
            'slug'         => self::SLUG,
            'version'      => $release['version'],
            'url'          => self::REPOSITORY,
            'package'      => $release['package'],
            'tested'       => $release['tested'],
            'requires'     => $release['requires'],
            'requires_php' => $release['requires_php'],
        ] : false;
    }

    /** Fill the "View details" window. */
    public static function details($result, $action = '', $args = null)
    {
        if ('plugin_information' !== $action || self::SLUG !== ($args->slug ?? '')) {
            return $result;
        }
        $release = self::release();
        if (!$release) {
            return new \WP_Error('voxycure_release', __('The release details could not be loaded from GitHub.', 'voxycure-framework'));
        }
        return (object) [
            'name'          => 'Voxycure Framework',
            'slug'          => self::SLUG,
            'version'       => $release['version'],
            'author'        => '<a href="https://voxycureinfotech.com/">Voxycure Infotech</a>',
            'homepage'      => self::REPOSITORY,
            'download_link' => $release['package'],
            'tested'        => $release['tested'],
            'requires'      => $release['requires'],
            'requires_php'  => $release['requires_php'],
            'last_updated'  => $release['released'],
            'external'      => true,
            'sections'      => ['changelog' => $release['changelog']],
        ];
    }

    /** @return array<string,string>|null Null when GitHub is not reachable or the file is not valid. */
    private static function release(): ?array
    {
        $response = wp_safe_remote_get(self::REPOSITORY . '/releases/latest/download/update.json', [
            'timeout'    => 8,
            // The default value contains the address of the website.
            'user-agent' => 'Voxycure-Framework/' . VOXYFRAME_VER,
        ]);
        if (is_wp_error($response) || 200 !== wp_remote_retrieve_response_code($response)) {
            return null;
        }
        $data = json_decode(wp_remote_retrieve_body($response), true);
        $release = [];
        foreach (['version', 'package', 'tested', 'requires', 'requires_php', 'released', 'changelog'] as $key) {
            $release[$key] = is_array($data) && is_string($data[$key] ?? null) ? $data[$key] : '';
        }
        return preg_match('/^\d+\.\d+\.\d+$/D', $release['version'])
            && str_starts_with($release['package'], self::REPOSITORY . '/releases/download/')
            && !str_contains($release['package'], '..')
            ? $release : null;
    }
}

Updater::init();
