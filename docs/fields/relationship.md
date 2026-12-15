[Documentation](../README.md) / Field reference

# Relationship field

Search for posts, pages, WooCommerce products, users or taxonomy terms. Keep the selected IDs in a chosen order.

## Choose the source

Add a `relationship` field to a block, document field group, option page or repeater. Each picker has one source. It saves an ordered array of positive integer IDs, including when the limit is one. Clearing it saves an empty array.

```php
[
    'field_key' => 'related_pages',
    'label' => 'Related pages',
    'type' => 'relationship',
    'source' => 'post',
    'post_type' => 'page',
    'max' => 3,
]
```

| Source | Configuration and access |
| --- | --- |
| `post` (default) | Set `post_type` to one viewable type. Defaults to `post`. Only readable, published posts without passwords appear. |
| `product` | Requires active WooCommerce. Published products without passwords are eligible unless their catalog visibility is hidden. This selects products in a field. It does not add a control to the classic Product data tabs. |
| `term` | Set `taxonomy` to a public taxonomy such as `category`, `post_tag` or `product_cat`. Defaults to `category`. The editor needs permission to assign terms. |
| `user` | Requires `list_users`. Search uses display names. Only the ID and display name are returned. Choose carefully before storing user IDs in public content. |

`max` defaults to 10 and is limited to 1–50. Use separate fields for different sources because an ID alone does not identify its type.

## Try a Related Pages block

Save this as `inc/related-pages.php` in the active theme. Load it once from `functions.php` with `require_once get_theme_file_path('inc/related-pages.php');`.

```php
<?php

defined('ABSPATH') || exit;

use Voxyframe\Core\Registry;

add_action('voxycure/register', function (Registry $registry): void {
    $registry->register_block('related-pages', [
        'label' => 'Related Pages',
        'live_preview' => true,
        'fields' => [[
            'field_key' => 'related_pages',
            'label' => 'Related pages',
            'type' => 'relationship',
            'source' => 'post',
            'post_type' => 'page',
            'max' => 3,
        ]],
        'render_callback' => static function (array $attributes): string {
            $pages = voxycure_get_related_posts($attributes['related_pages'] ?? [], 'page');
            if (!$pages) {
                return '';
            }
            $items = '';
            foreach ($pages as $page) {
                $items .= sprintf(
                    '<li><a href="%s">%s</a></li>',
                    esc_url(get_permalink($page)),
                    esc_html(get_the_title($page))
                );
            }
            return '<ul ' . get_block_wrapper_attributes() . '>' . $items . '</ul>';
        },
    ]);
});
```

## Search, order and save

1. Insert **Related Pages**. An empty preview is expected before selecting a page.
2. Open the block sidebar and choose **Add selection**. Type to search or use Previous and Next to browse 15 results at a time.
3. Select two pages. Use the arrows to change their order and watch the preview update. Use the remove button to free a slot at the limit.
4. Save a draft and reopen it. The editor looks up current labels from the saved IDs. An inaccessible or deleted selection appears as Unavailable until you remove it.

## Products, terms and users

These are three separate entries in a `fields` list. Include only the sources your project needs.

```php
['field_key' => 'products', 'label' => 'Products', 'type' => 'relationship', 'source' => 'product', 'max' => 4],
['field_key' => 'topics', 'label' => 'Topics', 'type' => 'relationship', 'source' => 'term', 'taxonomy' => 'category'],
['field_key' => 'reviewer', 'label' => 'Reviewer', 'type' => 'relationship', 'source' => 'user', 'max' => 1],
```

```php
$products = voxycure_get_related_posts($attributes['products'] ?? [], 'product');
$reviewer_id = (int) ($attributes['reviewer'][0] ?? 0);
foreach ((array) ($attributes['topics'] ?? []) as $id) {
    $term = get_term((int) $id, 'category');
    if ($term && !is_wp_error($term)) {
        echo '<span>' . esc_html($term->name) . '</span>';
    }
}
```

## Read stored values safely

Use `voxycure_get_field("related_pages", null, [])` for document meta and `voxycure_get_option("theme_settings.related_pages", [])` for settings. For a repeater, read the array in each row. These are references only. Selecting a term does not assign it to the post.

IDs alone do not grant access. Check the type and visibility again at render time. The post helper resolves public posts in selection order. For users, choose a display policy appropriate to the site. Do not print private profile data or cache personalized HTML.

## Search and troubleshooting

The authenticated editor requests `GET /voxycure/v1/relationships` with a registered target such as `post:page`, a search string and a page number, or an `include` list to load saved labels. The response contains `items` and `more`. Only registered targets can be searched.

If search fails, check the source slug, editor permissions and whether the source registration also runs on REST requests. Avoid wrapping the registration in `is_admin()`. Hidden products or restricted items can leave fewer than 15 results on a page.

---

Previous: [Text field](../fields/text.md) | Next: [Flexible content field](../fields/flexible-content.md)
