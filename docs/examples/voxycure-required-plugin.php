<?php

/**
 * Ask for the Voxycure Framework plugin in a theme.
 *
 * Administrators get a notice with one link that installs the plugin from GitHub,
 * updates an old copy or activates it. Nothing is installed before they click.
 *
 * 1. Copy this file into your theme, for example to inc/voxycure-required-plugin.php.
 * 2. Replace My_Theme with your own namespace and my-theme with your text domain.
 * 3. Check the two settings at the top of the class.
 * 4. Load the file in functions.php:
 *    require_once get_template_directory() . '/inc/voxycure-required-plugin.php';
 */

namespace My_Theme;

defined('ABSPATH') || exit;

class Required_Plugin
{
    /** Setting 1: the oldest plugin version that works with your theme. */
    private const VERSION = '3.1.0';

    /** Setting 2: the slug of your option page, linked after the installation. Leave it empty without one. */
    private const SETTINGS_PAGE = '';

    private const FILE = 'voxycure-framework/voxycure-framework.php';
    private const REPOSITORY = 'https://github.com/Voxycure-Infotech/voxycure-framework';
    private const DOWNLOAD = self::REPOSITORY . '/releases/latest/download/voxycure-framework.zip';
    private const ACTION = 'my-theme-required-plugin';

    public static function init(): void
    {
        if (self::is_ready()) {
            add_action('admin_notices', [self::class, 'ready_notice']);
            return;
        }
        add_action('admin_notices', [self::class, 'notice']);
        add_action('admin_bar_menu', [self::class, 'admin_bar'], 100);
        add_action('admin_post_' . self::ACTION, [self::class, 'handle']);
    }

    /** Plugins load before the theme, so the version is known here. */
    private static function is_ready(): bool
    {
        return defined('VOXYFRAME_VER') && version_compare(VOXYFRAME_VER, self::VERSION, '>=');
    }

    /** The installed copy as [file, version], a suitable one first. The folder name can differ. */
    private static function installed(): array
    {
        require_once ABSPATH . 'wp-admin/includes/plugin.php';
        $found = ['', ''];
        foreach (get_plugins() as $file => $plugin) {
            if (basename($file) !== basename(self::FILE)) {
                continue;
            }
            if (version_compare($plugin['Version'], self::VERSION, '>=')) {
                return [$file, $plugin['Version']];
            }
            $found = [$file, $plugin['Version']];
        }
        return $found;
    }

    /** What is left to do: "install", "update" or "activate". */
    private static function task(): string
    {
        [$file, $version] = self::installed();
        if ($file === '') {
            return 'install';
        }
        return version_compare($version, self::VERSION, '>=') ? 'activate' : 'update';
    }

    private static function can_run(string $task): bool
    {
        return current_user_can('activate_plugins') && ($task === 'activate' || current_user_can('install_plugins'));
    }

    /** The address behind a link in the notice. */
    private static function link(string $step): string
    {
        return wp_nonce_url(admin_url('admin-post.php?action=' . self::ACTION . '&step=' . $step), self::ACTION);
    }

    public static function notice(): void
    {
        if (!current_user_can('edit_theme_options')) {
            return;
        }
        // A dismissed notice stays on the two screens where themes and plugins are managed.
        if (get_user_meta(get_current_user_id(), self::ACTION, true) === self::VERSION
            && !in_array(get_current_screen()->id ?? '', ['themes', 'plugins'], true)) {
            return;
        }

        $task = self::task();
        $allowed = self::can_run($task);
        $error = get_transient(self::ACTION . get_current_user_id());
        delete_transient(self::ACTION . get_current_user_id());
        $plugin = '<em><a href="' . esc_url(self::REPOSITORY) . '" target="_blank" rel="noopener">Voxycure Framework</a></em>';
        [$text, $label, $busy] = [
            /* translators: %s: plugin name */
            'install'  => [__('This theme requires the following plugin: %s.', 'my-theme'), __('Begin installing plugin', 'my-theme'), __('Installing plugin, please wait…', 'my-theme')],
            /* translators: 1: plugin name, 2: version number */
            'update'   => [__('This theme requires a newer version of the following plugin: %1$s (%2$s or later).', 'my-theme'), __('Begin updating plugin', 'my-theme'), __('Updating plugin, please wait…', 'my-theme')],
            /* translators: %s: plugin name */
            'activate' => [__('The following required plugin is currently inactive: %s.', 'my-theme'), __('Begin activating plugin', 'my-theme'), __('Activating plugin, please wait…', 'my-theme')],
        ][$task];

        $links = [];
        if ($allowed) {
            $links[] = sprintf(
                '<a href="%s" onclick="if (this.dataset.busy) { this.textContent = this.dataset.busy; this.dataset.busy = \'\'; } else { return false; }" data-busy="%s">%s</a>',
                esc_url(self::link('run')),
                esc_attr($busy),
                esc_html($label)
            );
        }
        if ($task !== 'activate' && ($error || !$allowed)) {
            $links[] = sprintf('<a href="%s">%s</a>', esc_url(self::DOWNLOAD), esc_html__('Download the plugin', 'my-theme'));
        }
        $links[] = sprintf('<a href="%s">%s</a>', esc_url(self::link('dismiss')), esc_html__('Dismiss this notice', 'my-theme'));
        ?>
        <div class="notice notice-warning" id="<?php echo esc_attr(self::ACTION); ?>">
            <p><strong><?php printf(esc_html($text), $plugin, esc_html(self::VERSION)); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></strong></p>
            <p><?php esc_html_e('It adds sections and settings to this theme. Pages can look incomplete until it is active.', 'my-theme'); ?></p>
            <?php if ($error) : ?>
                <p><?php echo esc_html($error); ?></p>
            <?php endif; ?>
            <?php if (!$allowed) : ?>
                <p><?php esc_html_e('Your account cannot do this here. Please ask the person who manages your website.', 'my-theme'); ?></p>
            <?php elseif ($error && $task !== 'activate') : ?>
                <p><?php esc_html_e('Try again, or download the plugin and upload it in Plugins > Add Plugin > Upload Plugin.', 'my-theme'); ?></p>
            <?php endif; ?>
            <p><strong><?php echo implode(' | ', $links); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></strong></p>
        </div>
        <?php
    }

    /** Shown after the link did its work. */
    public static function ready_notice(): void
    {
        if (!isset($_GET[self::ACTION]) || !current_user_can('manage_options')) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            return;
        }
        $link = self::SETTINGS_PAGE === '' ? '' : sprintf(
            ' <a href="%s">%s</a>',
            esc_url(admin_url('admin.php?page=' . self::SETTINGS_PAGE)),
            esc_html__('Open the settings', 'my-theme')
        );
        printf(
            '<div class="notice notice-success is-dismissible"><p>%s%s</p></div>',
            esc_html__('Voxycure Framework is active. Your theme is ready.', 'my-theme'),
            $link // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        );
    }

    /** Tell administrators on the website itself why sections are missing. */
    public static function admin_bar(\WP_Admin_Bar $bar): void
    {
        if (!is_admin() && current_user_can('edit_theme_options')) {
            $bar->add_node([
                'id'    => self::ACTION,
                'title' => esc_html__('Voxycure Framework is missing', 'my-theme'),
                'href'  => admin_url('themes.php'),
            ]);
        }
    }

    public static function handle(): void
    {
        check_admin_referer(self::ACTION);
        $back = remove_query_arg(self::ACTION, wp_get_referer() ?: admin_url('themes.php'));
        if (($_GET['step'] ?? '') === 'dismiss') {
            update_user_meta(get_current_user_id(), self::ACTION, self::VERSION);
            wp_safe_redirect($back);
            exit;
        }

        $task = self::task();
        if (!self::can_run($task)) {
            wp_die(esc_html__('You are not allowed to install plugins on this website.', 'my-theme'), 403);
        }

        $result = self::run($task);
        if (is_wp_error($result)) {
            set_transient(self::ACTION . get_current_user_id(), $result->get_error_message(), MINUTE_IN_SECONDS);
        } else {
            $back = add_query_arg(self::ACTION, 'ready', $back);
        }
        wp_safe_redirect($back);
        exit;
    }

    /** @return true|\WP_Error */
    private static function run(string $task)
    {
        [$old] = self::installed();
        if ($task === 'activate') {
            return activate_plugin($old) ?? true;
        }

        // Replacing the folder would delete a Git working copy.
        if (file_exists(WP_PLUGIN_DIR . '/' . dirname(self::FILE) . '/.git')) {
            return new \WP_Error('voxycure_git', __('The plugin folder is a Git copy. Update it with Git.', 'my-theme'));
        }

        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/misc.php';
        require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';

        $skin = new \WP_Ajax_Upgrader_Skin();
        $installed = (new \Plugin_Upgrader($skin))->install(self::DOWNLOAD, ['overwrite_package' => $task === 'update']);
        if (is_wp_error($installed)) {
            return $installed;
        }
        if ($skin->get_errors()->has_errors()) {
            return $skin->get_errors();
        }
        if (!$installed) {
            return new \WP_Error('voxycure_files', __('WordPress could not write to the plugins folder.', 'my-theme'));
        }

        if ($old !== '' && $old !== self::FILE) {
            deactivate_plugins($old, true);
        }
        return activate_plugin(self::FILE) ?? true;
    }
}

Required_Plugin::init();
