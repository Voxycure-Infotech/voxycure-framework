[Documentation](../README.md) / Dynamic blocks

# Live block preview in Gutenberg

Render a PHP template as authors type. Try the Small Hero example or enable preview on an existing block.

## Enable an existing block

Add this entry beside `template` or `render_callback` in the array passed to `register_block()`.

```php
'live_preview' => true,
```

Keep the existing ID, field keys and saved content. If a theme loops over definitions, forward `live_preview` to the registry. An omitted flag defaults to false. Reload the editor after changing PHP.

## Edit a live preview

1. Select the block and open Settings → Block. All visible fields appear in the sidebar.
2. Change a field and pause briefly. WordPress requests updated HTML using the current attributes.
3. Choose **Edit fields** in the block toolbar to edit on the canvas. Fields with `location` set to `inspector` stay in the sidebar.
4. Choose **Preview** to see the design again. Save the page when ready. The switch itself is temporary.

## 1. Register a new Small Hero

For a new project, load `inc/voxycure.php` from the theme as shown in [Installation](../getting-started/installation.md). Place this file in that location. Skip this example if you already have a Small Hero.

```php
<?php

defined('ABSPATH') || exit;

use Voxyframe\Core\Registry;

add_action('voxycure/register', function (Registry $registry): void {
    $registry->register_block('small-hero', [
        'label' => 'Small Hero',
        'live_preview' => true,
        'template' => get_theme_file_path('blocks/small-hero/render.php'),
        'fields' => [
            ['field_key' => 'sub_title', 'label' => 'Sub title', 'type' => 'text'],
            [
                'field_key' => 'title',
                'label' => 'Title',
                'type' => 'text',
                'default_value' => 'Welcome to our studio',
            ],
            ['field_key' => 'description', 'label' => 'Description', 'type' => 'textarea'],
        ],
    ]);
});
```

## 2. Create the template

Create `blocks/small-hero/render.php`. This template permits only the `mark` tag in the heading. Empty fields produce no extra elements.

```php
<?php
defined('ABSPATH') || exit;
$eyebrow = trim((string) ($attributes['sub_title'] ?? ''));
$title = trim((string) ($attributes['title'] ?? ''));
$description = trim((string) ($attributes['description'] ?? ''));
if ('' === $eyebrow && '' === $title && '' === $description) {
    return;
}
?>
<section <?= get_block_wrapper_attributes(['class' => 'studio-hero']) ?>>
    <?php if ('' !== $eyebrow) : ?>
        <span><?= esc_html($eyebrow) ?></span>
    <?php endif; ?>
    <?php if ('' !== $title) : ?>
        <h2><?= wp_kses($title, ['mark' => []]) ?></h2>
    <?php endif; ?>
    <?php if ('' !== $description) : ?>
        <p><?= esc_html($description) ?></p>
    <?php endif; ?>
</section>
```

## 3. Share styles between editor and frontend

Append this action to `inc/voxycure.php` outside the registration callback. Put the CSS below in `blocks/small-hero/style.css`.

```php
add_action('after_setup_theme', static function () {
    wp_enqueue_block_style('voxyframe/small-hero', [
        'handle' => 'studio-small-hero',
        'src' => get_theme_file_uri('blocks/small-hero/style.css'),
        'path' => get_theme_file_path('blocks/small-hero/style.css'),
        'ver' => wp_get_theme()->get('Version'),
    ]);
});
```

```css
.studio-hero {
    background: radial-gradient(ellipse at top, #e7def7, #f8faff 75%);
    padding: clamp(2rem, 6vw, 5rem) 1.5rem;
    text-align: center;
    color: #17234c;
}
.studio-hero > span { font-size: .8rem; letter-spacing: .12em; text-transform: uppercase; }
.studio-hero h2 { margin: .4em auto; font-size: clamp(2rem, 5vw, 4rem); line-height: 1.12; }
.studio-hero mark { color: #1d49c3; background: transparent; }
.studio-hero p { max-width: 60ch; margin: auto; line-height: 1.7; }
```

For editor-only adjustments, register a separate stylesheet and pass its handle in `editor_style_handles`. Scope overrides under `.voxy-block-preview .studio-hero`. See [block settings](../blocks/settings.md).

## 4. Check the result

Insert **Small Hero** on a test page. Set the title to `Technology for <mark>your goals</mark>`. The last two words should turn blue. Clear the subtitle and verify its line disappears. Save a draft and reload to check persistence.

## What the preview can show

The [WordPress renderer](https://developer.wordpress.org/block-editor/reference-guides/packages/packages-server-side-render/) sends a POST request to the local block renderer. The PHP template can run many times. Avoid writes, email, analytics and expensive work in render callbacks.

WordPress supplies a post ID when available. Unsaved post meta, parent context, frontend scripts and theme fonts can differ from the published page. Blocks with `inner_blocks` keep the nested editor because the [core endpoint](https://developer.wordpress.org/reference/classes/wp_rest_block_renderer_controller/get_item/) does not receive their children.

## If preview is missing

| Symptom | Check |
| --- | --- |
| Only field controls appear | Confirm the final registry array has `live_preview` enabled, no inner blocks and an up-to-date editor bundle. |
| Blank result | Check the template path, current field values and any early returns. A callback must return HTML. Templates can echo it. |
| Preview unavailable | Inspect the block-renderer response. Check attribute types for a 400, login and edit access for a 401 or 403, and PHP logs for a 500. Use Edit fields while investigating. |
| Unstyled HTML | Verify the stylesheet loads inside the editor canvas. A frontend-only enqueue will miss the editor. |

---

Previous: [Create your first dynamic block](../blocks/registering-blocks.md) | Next: [Block registration options](../blocks/settings.md)
