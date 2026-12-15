[Documentation](../README.md) / Dynamic blocks

# Dynamic tags and visibility

Insert public values in block fields and choose when a PHP block renders.

## Display a scheduled notice

```php
<?php

defined('ABSPATH') || exit;

use Voxyframe\Core\Registry;

add_action('voxycure/register', function (Registry $registry): void {
    $registry->register_block('seasonal-notice', [
        'label' => 'Seasonal notice',
        'display_rules' => ['login' => true, 'roles' => ['editor', 'administrator'],
            'from' => '2026-12-01 00:00', 'until' => '2027-01-01 00:00'],
        'fields' => [[
            'type' => 'text', 'label' => 'Message', 'field_key' => 'message',
            'dynamic_tags' => true, 'default_value' => 'Welcome to {{site_name}}',
        ]],
        'render_callback' => static fn($a) => '<p>' . esc_html($a['message']) . '</p>',
    ]);
});
```

## Choose a tag

Enable `dynamic_tags` on top-level text, textarea or URL fields. The selector appends to text and replaces URLs. The stored value keeps the tag. Replacement happens once at render time. Direct bindings take precedence when they provide a value.

| Tags | Source |
| --- | --- |
| {{site\_name}}, {{site\_url}} | Site title and home URL. |
| {{post\_title}}, {{post\_url}} | Title and permalink of the current public, password-free post. |
| {{author}}, {{featured\_image}} | Public display name and featured image URL of that post. |

Use [bindings](../blocks/bindings.md) for approved meta and public options. Escape values for their output context, including `esc_url()` on links.

## Set display rules

All supplied rules must match. Login is a boolean. Roles match any listed role. Dates use the site time zone and YYYY-MM-DD HH:MM. The start is inclusive and the end exclusive. Omit rules to show the block to everyone. Invalid dates and unknown rules hide output. Preview follows the current viewer.

> [!WARNING]
> **Keep private content out of attributes**
> 
> Visibility controls presentation. Raw block comments can contain saved values. Enforce permissions at the data source and configure page caches and CDNs for personalized pages.

---

Previous: [Design tokens and native controls](../blocks/design.md) | Next: [Field tabs, columns and reusable sets](../blocks/field-layout.md)
