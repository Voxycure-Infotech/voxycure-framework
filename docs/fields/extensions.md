[Documentation](../README.md) / Field reference

# Field builder and React extensions

Compose ordinary PHP definitions and pair a custom string field with a React control and validator.

## Build a field array

```php
use Voxyframe\Core\Field;
$title = Field::text('heading')->label('Heading')->tab('content')->width(50);
$fields = [
    $title->default('Welcome')->build(),
    Field::make('toggle', 'show_link')->label('Show link')->build(),
    Field::button('link')->with(['label' => 'Action'])->build(),
];
```

Use `build()` for each field. Methods return new builders. The text, textarea, image, color and button shortcuts use the standard field types. Use make for other types and with for additional options.

## Register a rating control

Place rating.js in the active theme and register it before the block editor loads. Custom type names must start with vx\_ and use lowercase letters, digits and underscores. Use a unique script handle.

```php
<?php

defined('ABSPATH') || exit;

use Voxyframe\Core\Registry;

add_action('voxycure/register', function (Registry $registry): void {
    wp_register_script('studio-rating', get_theme_file_uri('rating.js'),
        ['wp-element', 'wp-components'], '1.0', true);
    $registry->register_control('vx_rating', 'studio-rating',
        static fn(string $value): bool => in_array($value, ['1','2','3','4','5'], true));
    $registry->register_block('studio-rating', [
        'label' => 'Rating',
        'fields' => [\Voxyframe\Core\Field::make('vx_rating', 'rating')->label('Rating')->build()],
        'render_callback' => static fn($a) => esc_html($a['rating'] ?? ''),
    ]);
});
```

## Write rating.js

```js
window.voxycureControls = window.voxycureControls || {};
window.voxycureControls.vx_rating = ({ field, value, onChange }) =>
    wp.element.createElement(wp.components.SelectControl, {
        label: field.label, value, onChange,
        options: ['', '1', '2', '3', '4', '5'].map(n => ({ label: n || '—', value: n })),
    });
```

Custom block controls store strings. PHP strips markup and requires the validator to return true. Invalid, unregistered and nonscalar values become empty strings at render time. The original comment may still contain the supplied value. Keep rendering escaped.

---

Previous: [Document field groups](../fields/groups.md) | Next: [Repeater drag and drop](../fields/row-editor.md)
