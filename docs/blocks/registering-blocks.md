[Documentation](../README.md) / Dynamic blocks

# Create your first dynamic block

Build a complete Hero block in a theme: registration, fields, secure PHP rendering, CSS, editor use, and saving.

## What you will build

The finished Hero block has editable heading, summary, image, button, and alignment fields. WordPress saves those values with the page, while `render.php` creates the frontend HTML on every render.

> [!NOTE]
> **Dynamic means rendered by local PHP**
> 
> The customer’s own WordPress installation runs `render.php`. No block data is sent to Voxycure. The editor saves attributes instead of final HTML, so updating the template updates every existing Hero block.

## 1. Create this folder structure

```text
your-theme/
├── functions.php
├── inc/
│   └── voxycure.php
└── blocks/
    └── hero/
        ├── render.php
        └── style.css
```

Use the active theme or child theme. The examples below assume these exact paths.

## 2. Load the Voxycure definitions

Add this once to the theme’s `functions.php`. `get_theme_file_path()` returns an absolute, child-theme-aware path.

```php
<?php

defined('ABSPATH') || exit;

require_once get_theme_file_path('inc/voxycure.php');
```

## 3. Register the block and its stylesheet

Paste this complete file into `inc/voxycure.php`. The registration callback receives `$registry` from Voxycure; you do not create the object yourself.

```php
<?php

defined('ABSPATH') || exit;

use Voxyframe\Core\Registry;

add_action('voxycure/register', function (Registry $registry): void {
    $registry->register_block('hero', [
        'label'       => 'Hero',
        'description' => 'Primary page introduction.',
        'category'    => 'design',
        'icon'        => 'cover-image',
        'keywords'    => ['banner', 'header'],
        'template'    => get_theme_file_path('blocks/hero/render.php'),
        'live_preview' => true,
        'editor_scope' => ['post_types' => ['page']],
        'fields'      => [
            [
                'field_key'    => 'heading',
                'label'        => 'Heading',
                'type'         => 'text',
                'default_value' => 'Build something useful',
            ],
            [
                'field_key' => 'summary',
                'label'     => 'Summary',
                'type'      => 'textarea',
            ],
            [
                'field_key' => 'image',
                'label'     => 'Image',
                'type'      => 'image',
            ],
            [
                'field_key' => 'primary_cta',
                'label'     => 'Primary action',
                'type'      => 'link_button',
            ],
            [
                'field_key'    => 'alignment',
                'label'        => 'Text alignment',
                'type'         => 'select',
                'default_value' => 'left',
                'location'     => 'inspector',
                'options'      => [
                    ['value' => 'left', 'label' => 'Left'],
                    ['value' => 'center', 'label' => 'Center'],
                ],
            ],
        ],
    ]);
});

add_action('after_setup_theme', function (): void {
    wp_enqueue_block_style('voxyframe/hero', [
        'handle' => 'my-theme-voxycure-hero',
        'src'    => get_theme_file_uri('blocks/hero/style.css'),
        'path'   => get_theme_file_path('blocks/hero/style.css'),
        'ver'    => wp_get_theme()->get('Version'),
    ]);
});
```

## Registration fields explained

| Key | Value in this guide | Purpose |
| --- | --- | --- |
| `hero` | Stable block ID | Creates the WordPress block name `voxyframe/hero`. |
| `label` | Hero | Name developers and editors see in the inserter. |
| `description` | Short explanation | Helps editors choose the correct block. |
| `category` | design | Places it in the Design inserter category. |
| `icon` | cover-image | Uses a WordPress Dashicon slug. |
| `keywords` | banner, header | Additional inserter search terms. |
| `template` | Absolute PHP path | The trusted PHP file that renders the block. |
| `live_preview` | `true` | Show PHP output in Gutenberg. Change fields in the block sidebar or choose Edit fields in the toolbar. Choose Preview to return. This is off by default and applies to blocks without inner blocks. |
| `editor_scope` | Pages | Offers this Hero only in the block editor for the `page` post type. |
| `fields` | Field definitions | Builds editor controls and the block attribute schema. |
| `location` | inspector | Moves alignment to the editor settings sidebar; other fields remain in the block. |

> [!WARNING]
> **Keep the ID stable**
> 
> Renaming `hero` creates a different block. Existing pages would still reference `voxyframe/hero`.

## Choose where the block appears

`category` only groups a block inside the inserter. It does not make a block a page, product, or WooCommerce block. Use `editor_scope` to control which WordPress editors offer it.

| Scope key | Matches |
| --- | --- |
| `post_types` | Post, page, product, or any public custom post-type slug. |
| `post_ids` | Exact numeric post or page IDs. |
| `post_slugs` | Exact post slugs. |
| `template_slugs` | A template post such as `single-product`, when WordPress provides that template post in the editor context. |
| `editor_contexts` | `core/edit-post`, `core/edit-site`, or another WordPress block-editor context. |

```php
// Every page, but not posts or other custom post types.
'editor_scope' => [
    'post_types' => ['page'],
],

// Only one landing page. Conditions in one rule use AND logic.
'editor_scope' => [
    'post_types' => ['page'],
    'post_ids'   => [42],
],

// Projects OR products. Rules in a list use OR logic.
'editor_scope' => [
    ['post_types' => ['project']],
    ['post_types' => ['product']],
],
```

> [!NOTE]
> **No scope means everywhere**
> 
> Omit `editor_scope` when a block should be offered in every compatible block editor. Scope changes inserter availability only; already-saved block markup can still render on the frontend.

> [!WARNING]
> **Site Editor limitation**
> 
> WordPress loads some Site Editor settings before a specific template post is selected. Use `editor_contexts => ['core/edit-site']` for reliable Site Editor-only visibility. Use `template_slugs` only when your tested WordPress editor context supplies the template post.

## 4. Create the PHP render file

Paste this into `blocks/hero/render.php`. The framework provides `$attributes`; each array key matches a registered `field_key`.

```php
<?php
/**
 * Hero dynamic block template.
 *
 * Available variables:
 * - $attributes: Saved block field values.
 * - $block_id:   Voxycure block ID ("hero").
 * - $block_title: Human-readable block label.
 */

defined('ABSPATH') || exit;

$heading   = (string) ($attributes['heading'] ?? '');
$summary   = (string) ($attributes['summary'] ?? '');
$image     = (array) ($attributes['image'] ?? []);
$link      = (array) ($attributes['primary_cta'] ?? []);
$alignment = (string) ($attributes['alignment'] ?? 'left');

if (!in_array($alignment, ['left', 'center'], true)) {
    $alignment = 'left';
}
?>
<section <?= get_block_wrapper_attributes([
    'class' => 'vc-hero vc-hero--' . $alignment,
]) ?>>
    <div class="vc-hero__content">
        <?php if ($heading !== '') : ?>
            <h2 class="vc-hero__heading"><?= esc_html($heading) ?></h2>
        <?php endif; ?>

        <?php if ($summary !== '') : ?>
            <p class="vc-hero__summary"><?= esc_html($summary) ?></p>
        <?php endif; ?>

        <?php if (!empty($link['url']) && !empty($link['text'])) : ?>
            <a class="vc-hero__button" href="<?= esc_url($link['url']) ?>">
                <?= esc_html($link['text']) ?>
            </a>
        <?php endif; ?>
    </div>

    <?php if (!empty($image['id'])) : ?>
        <div class="vc-hero__media">
            <?= wp_get_attachment_image((int) $image['id'], 'large') ?>
        </div>
    <?php endif; ?>
</section>
```

## Why the render code is safe

- `esc_html()` escapes visible text.
- `esc_url()` escapes the link destination.
- `wp_get_attachment_image()` renders responsive WordPress image markup from a trusted attachment ID.
- The alignment is checked against an allow-list before becoming a CSS class.
- `get_block_wrapper_attributes()` preserves WordPress-generated block classes and attributes.

[WordPress output escaping guide](https://developer.wordpress.org/apis/security/escaping/) · [wp\_get\_attachment\_image()](https://developer.wordpress.org/reference/functions/wp_get_attachment_image/)

## 5. Add the block styles

Paste this into `blocks/hero/style.css`. The earlier `wp_enqueue_block_style()` call makes it available in both the editor and frontend; themes that load block assets on demand can load it only when the Hero is rendered.

```css
.vc-hero {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(18rem, .8fr);
    gap: clamp(2rem, 6vw, 6rem);
    align-items: center;
    padding-block: clamp(3rem, 8vw, 7rem);
}

.vc-hero--center .vc-hero__content {
    text-align: center;
}

.vc-hero__heading {
    margin: 0;
    font-size: clamp(2.5rem, 6vw, 5.5rem);
    line-height: 1;
}

.vc-hero__summary {
    max-width: 42rem;
    font-size: 1.125rem;
}

.vc-hero__button {
    display: inline-flex;
    padding: .8rem 1.2rem;
    border-radius: .4rem;
    color: #fff;
    background: #1d49c3;
    text-decoration: none;
}

.vc-hero__media img {
    display: block;
    width: 100%;
    height: auto;
    border-radius: 1rem;
}

@media (max-width: 700px) {
    .vc-hero {
        grid-template-columns: 1fr;
    }
}
```

[WordPress: wp\_enqueue\_block\_style()](https://developer.wordpress.org/reference/functions/wp_enqueue_block_style/)

## 6. Insert and save the block

1. Open **Pages → Add New** or edit an existing page.
2. Click the **+** block inserter and search for **Hero**, **banner**, or **header**.
3. Select the preview and enter the heading, summary, image and button in the block sidebar. Choose **Edit fields** to work on the canvas and **Preview** to return.
4. Open the block settings sidebar to choose text alignment.
5. Click **Publish** or **Update**, then view the page.

## How the values are saved

Each field becomes a typed block attribute. The Voxycure editor calls WordPress `setAttributes()`; WordPress serializes the attributes into the block comment inside `post_content`. Autosaves, revisions, undo, and the normal page update flow continue to work. Preview requests render unsaved attributes without saving the post. The toolbar mode is local to the editor.

## Change an existing block later

- Markup change: edit `render.php`; all existing Hero blocks use it immediately.
- Design change: edit `style.css`.
- New field: add its definition and read the new key with a fallback in `render.php`.
- Removed field: stop rendering it first. Old saved attributes may remain harmlessly in page content.

## If the block does not appear

- Confirm Voxycure Framework is installed and active.
- Confirm `functions.php` loads `inc/voxycure.php`.
- Do not place the registration inside `init`; use `voxycure/register`.
- Confirm `blocks/hero/render.php` exists and the filename case matches.
- Open the browser console and WordPress debug log for PHP or JavaScript errors.

## Official WordPress references

- [Creating dynamic blocks](https://developer.wordpress.org/block-editor/how-to-guides/block-tutorial/creating-dynamic-blocks/) — how blocks are rendered by PHP in WordPress.
- [Registration of a block](https://developer.wordpress.org/block-editor/getting-started/fundamentals/registration-of-a-block/) — current native registration guidance.
- [get\_theme\_file\_path()](https://developer.wordpress.org/reference/functions/get_theme_file_path/) — resolve theme files safely.

## Build a section with nested blocks

Add this registration to your theme. A new Callout starts with a heading and a paragraph. Authors can insert buttons and adjust colors and spacing where the theme allows them.

```php
add_action('voxycure/register', static function ($registry) {
    $registry->register_block('callout', [
        'label' => 'Callout',
        'supports' => [
            'align' => ['wide', 'full'],
            'color' => ['background' => true, 'text' => true],
            'spacing' => ['padding' => true, 'margin' => true],
        ],
        'inner_blocks' => [
            'allowed_blocks' => ['core/heading', 'core/paragraph', 'core/buttons'],
            'template' => [
                ['core/heading', ['placeholder' => 'Add a heading']],
                ['core/paragraph', ['placeholder' => 'Describe the offer']],
            ],
            'template_lock' => false,
        ],
        'render_callback' => static function ($attributes, $content, $block) {
            $wrapper = get_block_wrapper_attributes(['class' => 'callout']);
            return '<section ' . $wrapper . '>' . $content . '</section>';
        },
    ]);
});
```

Use `inner_blocks => true` for an unrestricted area. Set `template_lock` to `insert` to allow reordering or `all` to fix the structure. Keep the nested area enabled after saving child blocks. In a PHP template, `$content` contains rendered child HTML and `$block` is the WordPress block instance. Escape individual field values for their output context.

| Registration option | Purpose |
| --- | --- |
| `parent`, `ancestor` | Restrict insertion by direct parent or any ancestor using a list of full block names. |
| `uses_context`, `provides_context` | Request keys such as `postId` in `$block->context` or map namespaced context keys to field keys for descendants. |
| `styles`, `variations`, `example` | Pass native WordPress block settings through to compatible editors. |
| `style_handles`, `editor_style_handles`, `view_script_handles` | Supply lists of handles registered by the theme. WordPress manages their loading. |
| `options_callback` on a block field | Supply a PHP callable returning a list of label and value pairs. It runs when the editor loads. |

## When to use block.json instead

Use a native `block.json` build for a custom editor interface or the Interactivity API.

---

Previous: [Register and use a taxonomy](../content/taxonomies.md) | Next: [Live block preview in Gutenberg](../blocks/live-preview.md)
