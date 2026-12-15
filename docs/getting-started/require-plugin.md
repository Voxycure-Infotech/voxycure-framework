[Documentation](../README.md) / Getting started

# Require the plugin in your theme

Give clients your theme only. One small file in the theme tells them that the plugin is missing and installs it with one click.

## Why a file in the theme

Without the plugin, your blocks, fields and settings pages do not exist. WordPress does not warn about this: the `Requires Plugins` header works in plugins, not in themes. The plugin cannot warn either, because its code does not run when it is missing. So the check has to be part of your theme.

| On the website | What the administrator sees |
| --- | --- |
| The plugin is missing | A notice with **Begin installing plugin**. It downloads the latest release from GitHub and activates it. |
| The plugin is too old | **Begin updating plugin** |
| The plugin is not active | **Begin activating plugin** |
| Everything is ready | Nothing |

Nothing is installed before the administrator clicks. Visitors never see the notice.

## 1. Copy the file

Open [voxycure-required-plugin.php](../examples/voxycure-required-plugin.php), choose **Download raw file** and save it in your theme as `inc/voxycure-required-plugin.php`.

Or download it in a terminal, from your theme folder:

```shell
curl --create-dirs -o inc/voxycure-required-plugin.php https://raw.githubusercontent.com/Voxycure-Infotech/voxycure-framework/main/docs/examples/voxycure-required-plugin.php
```

## 2. Use your own names

Replace these two names everywhere in the file. Two themes or a parent and child theme then never clash.

| Replace | With |
| --- | --- |
| `My_Theme` | Your PHP namespace, such as `Studio_Theme` |
| `my-theme` | Your text domain, such as `studio-theme` |

## 3. Check the settings

Both are at the top of the class.

| Setting | Meaning |
| --- | --- |
| `VERSION` | The oldest plugin version that works with your theme. Raise it when you start to use a newer feature. The version must already be [released](https://github.com/Voxycure-Infotech/voxycure-framework/releases). |
| `SETTINGS_PAGE` | The slug of your [option page](../options/registering-pages.md), such as `brand-settings`. The success message links to it. Leave it empty if you have none. |

The texts in the file are normal translatable strings, so you can change them too.

## 4. Load it in functions.php

Load it next to your registrations. It must run on every request, so do not put it inside another hook.

```php
<?php
// functions.php
require_once get_template_directory() . '/inc/voxycure-required-plugin.php';
require_once get_template_directory() . '/inc/voxycure.php';
```

## 5. Keep the theme safe without the plugin

Between activating the theme and installing the plugin, visitors can already open the website.

Registrations inside `voxycure/register` are safe, because the action never runs. Calling a plugin function such as `voxycure_get_option()` in a template is not: it stops the page with a fatal error. Use a small function of your own in `header.php`, `footer.php` and other templates:

```php
<?php
// inc/voxycure.php
function my_theme_option(string $path, $default = '')
{
    return function_exists('voxycure_get_option') ? voxycure_get_option($path, $default) : $default;
}
```

```php
<?= esc_html(my_theme_option('brand_settings.header.phone')) ?>
```

Templates of blocks registered with the plugin do not need this. They only run when the plugin is active.

## 6. Test it

1. On a test website, deactivate the plugin. Open **Appearance → Themes** and choose **Begin activating plugin**.
2. Delete the plugin and choose **Begin installing plugin**.
3. Delete it once more and open the website itself. Every page must load without an error.

A plugin folder that contains `.git` is never replaced. The notice asks you to update it with Git.

## Good to know

- **Permission.** Only administrators see the notice. One who may not install plugins, as on a multisite network, sees a text that asks them to contact the website manager instead of the link.
- **No connection or no write access.** The notice shows the reason and a link to download the ZIP, to upload in **Plugins → Add Plugin → Upload Plugin**.
- **Dismissed notices.** They stay visible on the **Themes** and **Plugins** screens until the plugin works. They return everywhere when you raise `VERSION`.
- **Later updates.** The plugin updates itself from GitHub through the normal **Updates** screen. See [updates](installation.md#updates).
- **Themes on WordPress.org.** The WordPress.org theme directory has its own rules about plugins, and a theme there may not install one from another website. Use this file for client themes and themes you sell elsewhere, and read the rules of that shop first.

## Companion plugins

A plugin that needs Voxycure Framework can use the WordPress header, from WordPress 6.5:

```php
<?php
/**
 * Plugin Name: Studio features
 * Requires Plugins: voxycure-framework
 */
```

WordPress then stops its activation until Voxycure Framework is active. It does not check the version, and it offers the copy from WordPress.org, which can be older than the release on GitHub. Check the version yourself when you need a newer feature:

```php
add_action('voxycure/register', function (\Voxyframe\Core\Registry $registry): void {
    if (version_compare(VOXYFRAME_VER, '3.1.0', '<')) {
        return;
    }
    // Register blocks, fields and settings here.
});
```

---

Previous: [Build your first project feature](../getting-started/first-project.md) | Next: [Architecture and lifecycle](../getting-started/architecture.md)
