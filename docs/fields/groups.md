[Documentation](../README.md) / Field reference

# Document field groups

Attach registered fields to posts, pages, products, or your own REST-enabled post types.

## Register a group

Paste this complete example into the registration file loaded by your theme.

```php
<?php

defined('ABSPATH') || exit;

use Voxyframe\Core\Registry;

add_action('voxycure/register', function (Registry $registry): void {
    $registry->register_field_group('page-details', [
        'name' => 'Page details',
        'post_types' => ['page'],
        'fields' => [
            ['field_key' => 'kicker', 'label' => 'Kicker', 'type' => 'text'],
            ['field_key' => 'featured', 'label' => 'Featured', 'type' => 'toggle'],
        ],
    ]);
});
```

## Choose the editor and post types

Set `post_types` explicitly. Omitted lists default to `page`. The document panel skips groups with `editor` set to `woocommerce`. Those groups use [Product data controls](../integrations/woocommerce-product-editor.md) and skip WordPress REST registration unless the group sets `show_in_rest` to true.

## Persistence and permissions

Voxycure registers each key with `register_post_meta()`, adds `custom-fields` support when needed, and authorizes writes with `current_user_can("edit_post", $post_id)`. Complex types receive explicit REST schemas.

## Read a field

```php
$value = voxycure_get_field('kicker');
$otherPostValue = voxycure_get_field('kicker', 42, 'Fallback');
```

---

Previous: [Field reference](../fields/overview.md) | Next: [Field builder and React extensions](../fields/extensions.md)
