[Documentation](../README.md) / Field reference

# Query builder

Let editors choose how many posts to show, how to sort them and which terms to include in a listing.

## Build a post list

Use a trusted post type and taxonomy in PHP. Configure the same taxonomy on the field to enable its searchable term control.

```php
<?php

defined('ABSPATH') || exit;

use Voxyframe\Core\Registry;

add_action('voxycure/register', function (Registry $registry): void {
    $registry->register_block('latest-articles', [
        'label' => 'Latest articles',
        'live_preview' => true,
        'fields' => [[
            'field_key' => 'listing', 'label' => 'Articles', 'type' => 'query',
            'taxonomy' => 'category', 'max' => 12,
            'default_value' => ['limit' => 6, 'orderby' => 'date', 'order' => 'DESC'],
        ]],
        'render_callback' => static function (array $attributes): string {
            $posts = voxycure_query_posts($attributes['listing'], 'post', 'category');
            $html = '';
            foreach ($posts as $post) {
                $html .= sprintf('<li><a href="%s">%s</a></li>',
                    esc_url(get_permalink($post)), esc_html(get_the_title($post)));
            }
            return $html ? '<ul ' . get_block_wrapper_attributes() . '>' . $html . '</ul>' : '';
        },
    ]);
});
```

## Saved query settings

| Key | Meaning |
| --- | --- |
| `limit` | Number of results. Defaults to 6. The field maximum defaults to 12 and can be set from 1 to 50. |
| `offset` | Skip up to 1,000 results. |
| `orderby` and `order` | Sort by date, modified, title or menu\_order. Choose ASC or DESC. |
| `exclude_current` | Omit the current post when available. |
| `terms` | Match any of up to 20 term IDs in the specified taxonomy. Leave empty to include all. |

## Pages, custom types and products

For pages use `voxycure_query_posts($settings, "page")` and omit the field taxonomy. For a WooCommerce grid, use `product_cat` on the field and call `voxycure_query_posts($settings, "product", "product_cat")`. The helper returns WordPress posts. Use `wc_get_product($post->ID)` for prices and product details.

Only published, password-free results of a viewable type are eligible. Products also need catalog visibility. The helper skips total counts and leaves the main query alone. An unavailable source returns an empty list. Avoid shared HTML caching for changing or personalized listings.

---

Previous: [Responsive controls](../fields/responsive.md) | Next: [URL field](../fields/url.md)
