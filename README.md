<img src="docs/assets/images/voxycure-infotech.svg" alt="Voxycure Infotech" width="200">

# Voxycure Framework

A code-first WordPress framework for blocks, fields, post types, taxonomies and option pages. Register everything in PHP and edit it on the normal WordPress screens.

[Download the latest version](https://github.com/Voxycure-Infotech/voxycure-framework/releases/latest/download/voxycure-framework.zip) | [Documentation](docs/README.md) | [All versions](https://github.com/Voxycure-Infotech/voxycure-framework/releases)

## Install

1. Download [voxycure-framework.zip](https://github.com/Voxycure-Infotech/voxycure-framework/releases/latest/download/voxycure-framework.zip).
2. In WordPress open **Plugins > Add Plugin > Upload Plugin** and choose the file.
3. Activate **Voxycure Framework**.

It needs WordPress 6.0 and PHP 8.0 or newer.

## Update

New versions appear on the **Plugins** and **Updates** screens in WordPress, and automatic updates work. Versions before 3.1.0 need the latest ZIP uploaded once.

## Start

```php
add_action('voxycure/register', function (\Voxyframe\Core\Registry $registry): void {
    $registry->register_option_page('brand-settings', [
        'name' => 'Brand settings',
        'option_key' => 'brand_settings',
        'tabs' => [['value' => 'header', 'label' => 'Header', 'icon' => 'header']],
        'fields' => [
            ['field_key' => 'phone', 'label' => 'Phone', 'type' => 'text', 'tab' => 'header'],
        ],
    ]);
});
```

Continue with the [first project](docs/getting-started/first-project.md), [registering blocks](docs/blocks/registering-blocks.md) or the [field reference](docs/fields/overview.md).

## Use it in a theme for clients

Your theme can ask for this plugin and install it with one click, so clients only need the theme. Copy [one file](docs/examples/voxycure-required-plugin.php) into your theme and follow [require the plugin in your theme](docs/getting-started/require-plugin.md).

## Use it with an AI assistant

| File | Use it for |
| --- | --- |
| [AGENTS.md](AGENTS.md) | The rules, the full API and a tested example. It is also inside the plugin, so an assistant that can read your website's files already has it. |
| [llms.txt](https://raw.githubusercontent.com/Voxycure-Infotech/voxycure-framework/main/llms.txt) | A list of all articles with their links. |
| [llms-full.txt](https://raw.githubusercontent.com/Voxycure-Infotech/voxycure-framework/main/llms-full.txt) | The whole documentation in one file, to upload or paste. |

Add this line to the `AGENTS.md` or `CLAUDE.md` of your theme:

```text
Before you change blocks, fields or settings, read wp-content/plugins/voxycure-framework/AGENTS.md.
```

## About this repository

It holds the finished plugin for each version and its documentation. The development files are kept elsewhere, so pull requests cannot be merged here. Please report problems and ideas in [Issues](https://github.com/Voxycure-Infotech/voxycure-framework/issues).

The plugin is licensed under the [GPL, version 2 or later](LICENSE). To get the source of the compiled JavaScript and CSS in `build`, ask in Issues.
