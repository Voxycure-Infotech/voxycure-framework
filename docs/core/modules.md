[Documentation](../README.md) / Core concepts

# Theme modules and block discovery

Organize theme registrations into named modules. Load each block’s assets only where its output appears.

## Enable a theme module

Create `blocks/studio-note` in your theme and add block.php and render.php as described below. Add this registration to functions.php. Each module ID runs once per registry. Existing direct registrations keep working.

```php
<?php

defined('ABSPATH') || exit;

use Voxyframe\Core\Registry;

add_action('voxycure/register', function (Registry $registry): void {
    $registry->register_module('studio', static function (Registry $module) {
        $module->discover_blocks('blocks');
    });
});
```

Use the `voxycure_module_enabled` filter with the boolean and module ID to disable a module. Inspect enabled IDs with `$registry->modules()`. Disabling a module also removes its dynamic renderers. Check existing content first.

## Set up the folder

| File in blocks/studio-note/ | Purpose |
| --- | --- |
| block.php | Return the definition array shown below. The lowercase folder slug is the default ID. |
| render.php | Render attributes using escaped output. A render\_callback can replace this file. |
| style.css | Shared CSS. Loaded for the editor and queued on the frontend when the block produces HTML. |
| editor.css | Editor-only CSS. Scope selectors to your block. |
| script.js | Frontend footer script. Registered once and queued on nonempty renders, including cache hits. |

```php
<?php
use Voxyframe\Core\Field;
defined('ABSPATH') || exit;
return [
    'title' => 'Studio note',
    'design' => true,
    'live_preview' => true,
    'fields' => [
        Field::text('heading')->label('Heading')->with(['dynamic_tags' => true])->build(),
        Field::textarea('details')->label('Details')->build(),
    ],
];
```

In render.php use `get_block_wrapper_attributes()` on the outer element. See [design controls](../blocks/design.md). Keep the WordPress footer hook in classic themes for late assets.

## Override a block safely

Discovery looks one folder deep in the active parent and child themes. A matching child folder with block.php replaces the entire parent definition. Copy its assets too. A previously registered ID wins over a discovered duplicate. Missing templates and duplicate IDs trigger `voxycure/discovery_skipped` with the folder and ID. Keep block.php side-effect free. Only scan trusted theme code.

Inside the registration hook, `voxycure_register_blocks(get_theme_file_path("blocks"))` is a shortcut. The registry method accepts a relative directory.

---

Previous: [Registry API](../core/registry.md) | Next: [Upgrade and migration tools](../core/migration.md)
