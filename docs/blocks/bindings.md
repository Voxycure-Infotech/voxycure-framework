[Documentation](../README.md) / Dynamic blocks

# Dynamic block bindings

Connect block content to a document field or an explicitly public site setting. Reuse one value across multiple placements.

## Choose a source

WordPress 6.5 introduced server-side block bindings. The editor interface and supported attributes vary by WordPress version. See the [WordPress bindings reference](https://developer.wordpress.org/block-editor/reference-guides/block-api/block-bindings/).

| Source | What it reads |
| --- | --- |
| `core/post-meta` | Registered, REST-visible, unprotected meta for the current post. Use a stable key without a leading underscore. WordPress checks post access. |
| `voxyframe/option` | Read-only text from option fields explicitly marked `public_binding`. Change the source value on its settings screen and reload the editor. |

## Register the data

```php
<?php

defined('ABSPATH') || exit;

use Voxyframe\Core\Registry;

add_action('voxycure/register', function (Registry $registry): void {
    $registry->register_field_group('page-intro', [
        'name' => 'Introduction', 'post_types' => ['page'],
        'fields' => [['field_key' => 'studio_intro', 'label' => 'Intro', 'type' => 'text']],
    ]);
    $registry->register_option_page('studio-brand', [
        'name' => 'Studio brand', 'option_key' => 'studio_brand',
        'fields' => [[
            'field_key' => 'tagline', 'type' => 'text', 'label' => 'Public tagline',
            'public_binding' => true,
        ]],
    ]);
});
```

> [!WARNING]
> **Public means visible to visitors**
> 
> A public binding allows the value to appear on the website and sends it to block editors. Only opt in public copy. Never opt in secrets, contact records or private identifiers. The settings page capability controls editing.

## Bind a Voxycure block field

Put these entries in the top-level `fields` list of a PHP block. A binding is resolved on each render, including live preview, before the HTML cache lookup. Templates read the resulting values from `$attributes`.

```php
[
    'field_key' => 'heading', 'label' => 'Heading', 'type' => 'text',
    'binding' => voxycure_binding('studio_brand.tagline', 'option'),
    'default_value' => 'Welcome',
],
[
    'field_key' => 'intro', 'label' => 'Introduction', 'type' => 'textarea',
    'binding' => voxycure_binding('studio_intro'),
],
```

String, number and boolean attributes can use a binding. The editor labels the local field as a fallback. It supplies the value if the source is missing, empty or unavailable. A live PHP preview reads saved meta, so save document changes before checking them. For tabbed settings, use `option_key.tab.field_key`.

## Bind a native Paragraph

In the WordPress code editor, try this block after saving the Studio brand setting. You can also put this markup in a [pattern](../blocks/patterns.md).

```html
<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"voxyframe/option","args":{"key":"studio_brand.tagline"}}}}} -->
<p>Welcome</p>
<!-- /wp:paragraph -->
```

Use the native Connections interface where supported. For a page-specific introduction, use source `core/post-meta` and key `studio_intro`. Escape displayed values in your own templates.

---

Previous: [Field tabs, columns and reusable sets](../blocks/field-layout.md) | Next: [Block patterns](../blocks/patterns.md)
