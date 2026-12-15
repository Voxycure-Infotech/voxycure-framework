[Documentation](../README.md) / Dynamic blocks

# Design tokens and native controls

Use the active WordPress theme’s presets for consistent block styles.

## Opt in per block

```php
<?php

defined('ABSPATH') || exit;

use Voxyframe\Core\Registry;

add_action('voxycure/register', function (Registry $registry): void {
    $registry->register_block('project-title', [
        'label' => 'Project title',
        'design' => true,
        'live_preview' => true,
        'fields' => [['field_key' => 'title', 'type' => 'text', 'label' => 'Title']],
        'render_callback' => static function ($attributes) {
            return '<h2 ' . get_block_wrapper_attributes() . '>'
                . esc_html($attributes['title'] ?? '') . '</h2>';
        },
    ]);
});
```

In the Styles sidebar choose colors, gradient or background image, font size and family, line height, padding, margin and border settings. Availability depends on the installed WordPress version and theme.json. Override individual settings through `supports`. See the [WordPress block supports reference](https://developer.wordpress.org/block-editor/reference-guides/block-api/block-supports/).

## Read a global preset

Set tokens in theme.json or Global Styles. The helper resolves `color`, `gradient`, `font-size`, `font-family`, `spacing` and `shadow` slugs to WordPress CSS variables. Unknown slugs return an empty string. Keep slugs stable when changing values.

```php
$brand = voxycure_token('color', 'brand');
if ($brand) {
    echo '<span style="color:' . esc_attr($brand) . '">' . esc_html($title) . '</span>';
}
```

---

Previous: [Block registration options](../blocks/settings.md) | Next: [Dynamic tags and visibility](../blocks/display.md)
