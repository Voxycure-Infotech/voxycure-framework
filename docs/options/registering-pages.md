[Documentation](../README.md) / Options

# Option pages

Create settings screens from PHP while saving only explicitly registered and sanitized fields.

## Complete page

Paste this complete example into the registration file loaded by your theme.

```php
<?php

defined('ABSPATH') || exit;

use Voxyframe\Core\Registry;

add_action('voxycure/register', function (Registry $registry): void {
    $registry->register_option_page('theme-settings', [
        'name' => 'Theme settings',
        'page_title' => 'Theme settings',
        'option_key' => 'theme_settings',
        'capability' => 'manage_options',
        'icon' => 'dashicons-admin-customizer',
        'position' => 58,
        'autoload' => false,
        'fields' => [
            ['field_key' => 'brand_color', 'label' => 'Brand color', 'type' => 'color'],
            ['field_key' => 'support_email', 'label' => 'Support email', 'type' => 'text'],
        ],
    ]);
});
```

## Understand a settings save

The options screen reads `GET /voxycure/v1/options?option_key=theme_settings` and submits JSON to `POST /voxycure/v1/options`. Use a unique lowercase key. Authorization and saving both use the JSON option key. The request replaces the registered option, so send all the values you want to keep.

```json
{"option_key":"theme_settings","values":{"brand_color":"#1d49c3","support_email":"support@example.org"}}
```

HTTP 400 indicates a malformed payload, 403 insufficient permission, 404 an unknown option key and 422 missing required values. The 422 response includes `error_fields`. A required text value must still contain text after sanitization.

## Save security

The REST route rejects unregistered option keys, checks the page capability, ignores unregistered fields, validates required values, sanitizes by field type, and then calls `update_option()`.

## Read an option

```php
$color = voxycure_get_option('theme_settings.brand_color', '#1d49c3');
```

---

Previous: [Repeater field](../fields/repeater.md) | Next: [Tabbed option pages](../options/tabs.md)
