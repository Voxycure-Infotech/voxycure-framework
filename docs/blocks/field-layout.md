[Documentation](../README.md) / Dynamic blocks

# Field tabs, columns and reusable sets

Organize top-level block fields in the canvas and sidebar while keeping the same saved attribute keys.

## Build a two-tab heading

```php
<?php

defined('ABSPATH') || exit;

use Voxyframe\Core\Registry;

add_action('voxycure/register', function (Registry $registry): void {
    $registry->register_field_set('studio-headings', [
        ['field_key' => 'title', 'label' => 'Title', 'type' => 'text', 'width' => 50],
        ['field_key' => 'subtitle', 'label' => 'Subtitle', 'type' => 'text', 'width' => 50],
    ]);
    $registry->register_block('studio-banner', [
        'label' => 'Studio banner',
        'fields' => [
            ...$registry->field_set('studio-headings'),
            ['field_key' => 'center', 'type' => 'toggle', 'label' => 'Center text',
                'tab' => 'design', 'tab_label' => 'Design'],
        ],
        'render_callback' => static function ($attributes) {
            $class = !empty($attributes['center']) ? 'has-text-align-center' : '';
            return '<header ' . get_block_wrapper_attributes(['class' => $class]) . '><h2>'
                . esc_html($attributes['title'] ?? '') . '</h2><p>'
                . esc_html($attributes['subtitle'] ?? '') . '</p></header>';
        },
    ]);
});
```

## Choose a layout

| Key | Behavior |
| --- | --- |
| `tab` | Use a shared string such as design. Untagged fields go into Content. Tabs follow the order of visible fields. A single section needs no tab bar. |
| `tab_label` | Optional display name. Use one consistent label per tab. |
| `width` | Integer percentage from 1 to 100. Defaults to 100. Use 50 for two columns. Fields wrap to fit and stack below 480px of available space. |

Each editor location groups its own fields. Live preview puts all controls in the sidebar. Conditional rules can hide a whole section. Switching sections keeps edits and resets local panel expansion.

## Reuse a field set

Register a set before reading it in the registration hook. Spread the returned list into another block or field group. Keep child keys unique within each list. Registering a set alone creates no storage or settings screen.

## Manage repeating rows

Use [repeater fields](../fields/repeater.md) for lists. Expand a row and select Duplicate to insert an independent copy below it. Expand all and Collapse all affect only the editor.

---

Previous: [Dynamic tags and visibility](../blocks/display.md) | Next: [Dynamic block bindings](../blocks/bindings.md)
