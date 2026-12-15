[Documentation](../README.md) / Getting started

# Installation

Install the framework and place project definitions in code that loads after the plugin.

## Install from GitHub

Every version is published on the [releases page on GitHub](https://github.com/Voxycure-Infotech/voxycure-framework/releases).

1. Download `voxycure-framework.zip` from the [latest release](https://github.com/Voxycure-Infotech/voxycure-framework/releases/latest). Do not use the files named “Source code”.
2. In WordPress, open **Plugins → Add Plugin → Upload Plugin** and choose the file.
3. Select **Install Now**, then **Activate**.
4. Create a registration file in your theme or companion plugin.

> [!TIP]
> **Recommended**
> 
> For reusable projects, keep registrations in a small companion plugin so changing themes does not unregister content types.

> [!TIP]
> **Giving a theme to clients?**
> 
> Your theme can ask for the plugin and install it with one click. See [require the plugin in your theme](../getting-started/require-plugin.md).

## Manual installation

Download a packaged Voxycure release, upload its `voxycure-framework` folder to `wp-content/plugins/`, and activate it in WordPress. Do not install the unbuilt source repository on a client site and do not run npm commands inside the installed plugin.

## Updates

WordPress checks the GitHub releases during its normal update check, twice a day. A new version appears on the **Plugins** and **Updates** screens, and **Enable auto-updates** works as usual. No GitHub account or key is needed.

Versions before 3.1.0 do not look at GitHub. Upload the latest release once on those sites and choose **Replace current with uploaded**. Saved content and settings stay.

> [!NOTE]
> **Git working copies**
> 
> A plugin folder that contains `.git` is never offered an update, because an update would replace the whole folder.

## Update an existing project

Back up the site and test a complete package on staging. Deploy the PHP files and compiled `build/` assets together. Reload open editors. Existing blocks keep the field editor until you enable live preview. Keep IDs and field keys stable.

Review WooCommerce groups that rely on WordPress REST meta. They now require an explicit `show_in_rest` opt-in. Declare every saved repeater child before resaving options. Unknown child keys are discarded.

## Load a theme registration file

```php
// functions.php
require_once get_theme_file_path('inc/voxycure.php');
```

## Verify the installation

There is intentionally no Voxycure definition-builder menu. The short **Components** menu is a native content screen for the built-in Reusable Components feature; it does not create block, field, post-type, or taxonomy definitions. Add a small registration, refresh WordPress, and confirm the content type or block appears in its native editor.

---

Previous: [Build a sortable services block](../getting-started/services.md) | Next: [Build your first project feature](../getting-started/first-project.md)
