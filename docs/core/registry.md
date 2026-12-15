[Documentation](../README.md) / Core concepts

# Registry API

The registry is the public entry point for every framework definition.

## Where does $registry come from?

You do not create `$registry`. Voxycure creates one shared `Registry` object and passes it as the first argument when the `voxycure/register` WordPress action runs.

```php
<?php

use Voxyframe\Core\Registry;

add_action('voxycure/register', function (Registry $registry): void {
    // $registry is available only inside this callback.
    $registry->register_post_type('project', [
        'name' => 'Projects',
    ]);
});
```

> [!NOTE]
> **Read it in plain English**
> 
> `add_action()` means: “When Voxycure announces that registration is open, run this function.” Voxycure supplies the registry object; the variable name `$registry` is chosen by you.

## Load the callback from a theme

Create `inc/voxycure.php` in the active theme and require it once from `functions.php`. WordPress loads `functions.php` automatically; that file loads your definitions.

```php
// functions.php
defined('ABSPATH') || exit;

require_once get_theme_file_path('inc/voxycure.php');
```

If Voxycure is inactive, the action is never fired and the callback does nothing. The theme must not call `new Registry()`.

## Theme helpers

Connect fields with [voxycure\_binding()](../blocks/bindings.md) and group blocks into [patterns](../blocks/patterns.md). Render device settings with [voxycure\_responsive\_vars()](../fields/responsive.md), build listings with [voxycure\_query\_posts()](../fields/query.md) and check display rules with [voxycure\_matches\_conditions()](../fields/conditional-logic.md).

## Available methods

| Method | Purpose |
| --- | --- |
| `register_post_type($slug, $definition)` | Register a WordPress post type. |
| `register_taxonomy($slug, $definition)` | Register a taxonomy and connect post types. |
| `register_pattern_category($slug, $label)` | Create an inserter category. |
| `register_pattern($slug, $definition)` | Register a complete section using serialized block content. |
| `register_field_set($id, $fields)` | Define reusable fields for `field_set($id)`. |
| `register_block($id, $definition)` | Register a dynamic PHP block. |
| `register_field_group($id, $definition)` | Attach fields to WordPress documents or a supported integration such as WooCommerce products. |
| `register_option_page($slug, $definition)` | Create a code-defined settings screen. |

## Forward block settings from a theme

When looping over a list of blocks, resolve relative template paths and pass the full definition to `$registry->register_block($block["id"], $block)`. Copying only the label, fields and template drops options such as `live_preview` and `editor_style_handles`.

## Organize a larger project

```text
your-theme/
├── functions.php
├── inc/
│   ├── voxycure.php
│   └── voxycure/
│       ├── post-types.php
│       ├── taxonomies.php
│       ├── fields.php
│       ├── blocks.php
│       └── options.php
└── blocks/
    └── hero/
        ├── render.php
        └── style.css
```

## Official WordPress reference

[WordPress: add\_action()](https://developer.wordpress.org/reference/functions/add_action/) explains how callbacks receive values passed by an action. [WordPress: get\_theme\_file\_path()](https://developer.wordpress.org/reference/functions/get_theme_file_path/) explains child-theme-aware file paths.

---

Previous: [Architecture and lifecycle](../getting-started/architecture.md) | Next: [Theme modules and block discovery](../core/modules.md)
