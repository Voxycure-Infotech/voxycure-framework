[Documentation](../README.md) / Field reference

# Flexible content field

Let authors build an ordered list of sections from different PHP-defined layouts. Each section has its own fields and can be duplicated or moved.

## Choose the right control

| When authors need to… | Use |
| --- | --- |
| Repeat the same fields for every item | A [repeater](../fields/repeater.md) |
| Mix structured layouts such as text, quotes and page lists | `flexible_content` |
| Insert and edit native WordPress blocks directly | [Inner blocks](../blocks/registering-blocks.md#build-a-section-with-nested-blocks) |

Flexible content works in blocks, document field groups, option pages and repeater rows. The classic WooCommerce Product data adapter supports a smaller set of controls.

## Build a Flexible Sections block

Save this example in `inc/flexible-sections.php` in your theme and load it once with `require_once get_theme_file_path('inc/flexible-sections.php');`. If you use the companion demo plugin, skip the theme registration.

```php
<?php

defined('ABSPATH') || exit;

use Voxyframe\Core\Registry;

add_action('voxycure/register', function (Registry $registry): void {
    $registry->register_block('flexible-sections', [
        'label' => 'Flexible Sections',
        'icon' => 'layout',
        'live_preview' => true,
        'fields' => [[
            'field_key' => 'sections',
            'label' => 'Sections',
            'type' => 'flexible_content',
            'max' => 8,
            'default_value' => [
                ['layout' => 'intro', 'heading' => 'Inside the studio', 'body' => 'A collection of ideas, people and projects.'],
                ['layout' => 'quote', 'quote' => 'Make the next step clear.', 'credit' => 'Studio notes'],
            ],
            'layouts' => [
                [
                    'name' => 'intro', 'label' => 'Text',
                    'fields' => [
                        ['field_key' => 'heading', 'type' => 'text', 'label' => 'Heading'],
                        ['field_key' => 'body', 'type' => 'textarea', 'label' => 'Body'],
                    ],
                ],
                [
                    'name' => 'quote', 'label' => 'Quote',
                    'fields' => [
                        ['field_key' => 'quote', 'type' => 'textarea', 'label' => 'Quote'],
                        ['field_key' => 'credit', 'type' => 'text', 'label' => 'Attribution'],
                    ],
                ],
                [
                    'name' => 'links', 'label' => 'Related pages',
                    'fields' => [
                        ['field_key' => 'pages', 'type' => 'relationship', 'label' => 'Pages', 'post_type' => 'page', 'max' => 4],
                    ],
                ],
            ],
        ]],
        'render_callback' => static function (array $attributes): string {
            $html = '';
            foreach ($attributes['sections'] ?? [] as $section) {
                switch ($section['layout']) {
                    case 'intro':
                        $heading = $section['heading'] ?? '';
                        $body = $section['body'] ?? '';
                        if ('' !== $heading) {
                            $html .= '<h2>' . esc_html($heading) . '</h2>';
                        }
                        if ('' !== $body) {
                            $html .= '<p>' . nl2br(esc_html($body)) . '</p>';
                        }
                        break;
                    case 'quote':
                        $quote = $section['quote'] ?? '';
                        if ('' !== $quote) {
                            $credit = $section['credit'] ?? '';
                            $html .= '<blockquote><p>' . esc_html($quote) . '</p>';
                            if ('' !== $credit) {
                                $html .= '<cite>' . esc_html($credit) . '</cite>';
                            }
                            $html .= '</blockquote>';
                        }
                        break;
                    case 'links':
                        $links = '';
                        foreach (voxycure_get_related_posts($section['pages'] ?? [], 'page') as $page) {
                            $links .= sprintf('<li><a href="%s">%s</a></li>', esc_url(get_permalink($page)), esc_html(get_the_title($page)));
                        }
                        if ('' !== $links) {
                            $html .= '<ul>' . $links . '</ul>';
                        }
                        break;
                }
            }
            if ('' === $html) {
                return '';
            }
            return '<div ' . get_block_wrapper_attributes(['class' => 'studio-sections']) . '>' . $html . '</div>';
        },
    ]);
});
```

## Test the layouts

1. Insert **Flexible Sections** in a draft. Select the block and open the Block settings sidebar.
2. Expand Text and change the heading. The [live preview](../blocks/live-preview.md) refreshes after a pause.
3. Choose Related pages and click **Add section**. Pick a published page with **Add selection**.
4. Expand a Quote and click **Duplicate**. Change the copy, move it with the arrows, then remove it.
5. Save the draft and reopen it to check the order. To start with a blank block, omit `default_value` from the definition.

## Define layouts

| Key | Behavior |
| --- | --- |
| `layouts` | An ordered list. Give each layout a unique `name`, a human-readable `label` and its own `fields` list. |
| `name` | Start with a lowercase letter and use lowercase letters, digits, underscores or hyphens. Keep this name stable after saving. |
| `fields` | Use unique child keys within a layout. The key `layout` is reserved. Conditional rules read sibling fields in that section. |
| `max` | Optional positive limit across all layouts. Omit it or use zero for no configured limit. |
| `default_value` | An optional list of starting rows for the block. Defaults on child fields initialize newly added sections. |

## Read the saved rows

Rows retain their order. Each row has a `layout` key followed by that layout’s child values. Use `$attributes["sections"]` for a block, `voxycure_get_field("sections", null, [])` for document fields or `voxycure_get_option("theme_settings.sections", [])` for settings.

```php
[
    ['layout' => 'intro', 'heading' => 'Our work', 'body' => 'Recent projects'],
    ['layout' => 'links', 'pages' => [42, 17]],
]
```

> [!WARNING]
> **Changing a layout**
> 
> Use an explicit switch or a trusted map of templates. Never use a stored layout name as a file path. Migrate saved rows before removing a layout, renaming keys or reducing the maximum. Block rendering skips unknown layouts and applies the limit. Document and option saves reject invalid rows.

---

Previous: [Relationship field](../fields/relationship.md) | Next: [Responsive controls](../fields/responsive.md)
