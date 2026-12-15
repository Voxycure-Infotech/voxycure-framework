[Documentation](../README.md) / Getting started

# Build a sortable services block

Create a working companion plugin with a PHP preview, a repeatable service list and an optional link on each row.

## 1. Create two PHP files

Install the compiled framework first. In `wp-content/plugins/` create `studio-services`. Copy each complete file below into that folder.

```text
studio-services/
  studio-services.php
  render.php
```

## 2. Register the fields in studio-services.php

```php
<?php
/**
 * Plugin Name: Studio Services Example
 * Description: Example of a previewable Voxycure block with sortable rows.
 * Version: 1.0.0
 * Requires PHP: 8.0
 */

use Voxyframe\Core\Registry;

defined('ABSPATH') || exit;

add_action('voxycure/register', static function (Registry $registry): void {
    $registry->register_block('studio-services', [
        'label' => 'Studio Services',
        'category' => 'design',
        'live_preview' => true,
        'design' => true,
        'template' => __DIR__ . '/render.php',
        'fields' => [
            ['field_key' => 'heading', 'type' => 'text', 'label' => 'Heading'],
            [
                'field_key' => 'services',
                'label' => 'Services',
                'type' => 'repeater',
                'row_label' => 'name',
                'add_label' => 'Add service',
                'max' => 8,
                'fields' => [
                    ['field_key' => 'name', 'type' => 'text', 'label' => 'Service name'],
                    ['field_key' => 'show_link', 'type' => 'toggle', 'label' => 'Add a link'],
                    [
                        'field_key' => 'link',
                        'type' => 'link_button',
                        'label' => 'Service link',
                        'conditional_logic' => [
                            ['field' => 'show_link', 'operator' => '==', 'value' => true],
                        ],
                    ],
                ],
            ],
        ],
    ]);
});
```

WordPress loads the plugin header. The registration callback receives the shared registry. The block ID becomes `voxyframe/studio-services`. Each service has its own name, switch and link. The label shown on a collapsed card comes from `name`.

## 3. Render the saved order in render.php

```php
<?php
defined('ABSPATH') || exit;

$heading = trim((string) ($attributes['heading'] ?? ''));
$items = [];
foreach ((array) ($attributes['services'] ?? []) as $row) {
    if (!is_array($row) || !is_string($row['name'] ?? null) || '' === trim($row['name'])) {
        continue;
    }

    $item = esc_html($row['name']);
    $link = $row['link'] ?? [];
    if (true === ($row['show_link'] ?? false) && is_array($link)
        && is_string($link['url'] ?? null) && is_string($link['text'] ?? null)) {
        $href = esc_url($link['url']);
        if ('' !== $href && '' !== trim($link['text'])) {
            $item .= ' <a href="' . $href . '">' . esc_html($link['text']) . '</a>';
        }
    }
    $items[] = '<li>' . $item . '</li>';
}

if ('' === $heading && !$items) {
    return;
}
?>
<section <?php echo get_block_wrapper_attributes(['class' => 'studio-services']); ?>>
    <?php if ('' !== $heading) : ?>
        <h2><?php echo esc_html($heading); ?></h2>
    <?php endif; ?>
    <?php if ($items) : ?>
        <ul><?php echo implode('', $items); ?></ul>
    <?php endif; ?>
</section>
```

The template checks the switch even if the editor has hidden a previously entered link. It skips blank names, keeps the order of the remaining rows and escapes text and URLs separately. The wrapper receives WordPress design classes and styles. An empty block produces no public markup.

## 4. Exercise the editor

1. Activate Studio Services Example and insert **Studio Services** on a draft page. Select the block and choose **Edit fields** if it opens in preview.
2. Enter a heading and add three services named Design, Development and Support.
3. Enable a link on Support. Fill in both link fields. Turn the switch off and confirm that the preview hides the link. Turn it back on.
4. Drag Support onto Design using the dotted row handle. Save the draft, reload and verify Support comes first with its link intact.
5. Choose **Preview** and compare with a frontend preview. If a row is missing, check its name and inspect the saved block comment below.

## 5. Read the saved block

The Code editor may show a comment like this. WordPress can omit defaults and change whitespace. This is a diagnostic example. Populate content through the editor.

```html
<!-- wp:voxyframe/studio-services {"heading":"Our services","services":[{"name":"Support","show_link":true,"link":{"text":"Contact","url":"https://example.org/contact/"}},{"name":"Design"},{"name":"Development"}]} /-->
```

The link belongs to the full row object. Sorting the array in a template would override the editor order. A row number is a position and can change. Use a separate stable identifier if other systems must reference a row.

## 6. Extend or remove the example

Try [tabs and columns](../blocks/field-layout.md), [native styles](../blocks/design.md) or [related projects](../fields/relationship.md). Keep the original keys. To remove the example, remove its blocks from test drafts first. Deactivating a dynamic block provider leaves the saved comments but removes its PHP output.

---

Previous: [Choose the right feature](../getting-started/choose.md) | Next: [Installation](../getting-started/installation.md)
