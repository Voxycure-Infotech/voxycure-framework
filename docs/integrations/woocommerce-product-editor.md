[Documentation](../README.md) / Integrations

# WooCommerce Product Editor and product blocks

Add fields to WooCommerce Product data and build a dynamic block for the Single Product template.

## Supported product editing workflow

Voxycure registers fields in the classic Product data tabs. Use the storefront block below for the public product layout. These examples avoid the [retired product editor beta](https://developer.woocommerce.com/2026/06/02/product-editor-beta-retiring/).

## Do not confuse these three editor surfaces

| Surface | What developers customize | Current approach |
| --- | --- | --- |
| WooCommerce Admin product editor | The form merchants use to edit price, stock, shipping, and custom product data. | Use the product field group adapter and WooCommerce CRUD. |
| Single Product template editor | The storefront layout shoppers see for one product. | Build product-display blocks and insert them into the WooCommerce Single Product template in the Site Editor. |
| Product Collection and catalog blocks | Product grids, catalog queries, filters, Cart, and Checkout. | Use the documented WooCommerce Blocks extension surfaces for that specific block. |

## WooCommerce version matrix

| WooCommerce | Product editor state | What your code should do |
| --- | --- | --- |
| 10.8 and earlier | Old block-based editor beta may exist behind a feature flag. | Do not begin new integrations with its experimental APIs. |
| 10.9 | Deprecation window and warnings. | Remove beta-only imports, blocks, slots, and feature declarations. |
| 11.0 and newer | Old beta editor and `@woocommerce/product-editor` are removed. | Use the Voxycure `editor => woocommerce` adapter, which wraps the stable classic editor and product CRUD. |

## Theme or companion plugin?

The examples below can live in a theme because this guide targets theme developers. Product data usually belongs in a small companion plugin, however, so merchants can still edit the field after changing themes. The frontend display block and CSS naturally belong in the theme.

## 1. Create the files

```text
your-theme/
├── functions.php
├── inc/
│   ├── voxycure.php
│   └── blocks.php
└── blocks/
    └── product-delivery-note/
        ├── render.php
        └── style.css
```

## 2. Load the integration from functions.php

WordPress loads the active theme’s `functions.php`. Load the child-theme-aware registration files; developers do not add WooCommerce rendering or save hooks themselves.

```php
<?php

defined('ABSPATH') || exit;

require_once get_theme_file_path('inc/voxycure.php');
require_once get_theme_file_path('inc/blocks.php');
```

## 3. Register the product field with Voxycure

Paste this into `inc/voxycure.php`. Voxycure detects the `product` post type and `editor => woocommerce`, renders the field in **Product data → Inventory**, verifies WooCommerce’s save nonce, sanitizes the submitted value by field type, checks the product-edit capability, and updates the same `WC_Product` object that WooCommerce saves.

```php
<?php
/**
 * Register a product field through Voxycure Framework.
 * File: inc/voxycure.php
 */

defined('ABSPATH') || exit;

use Voxyframe\Core\Registry;

add_action('voxycure/register', function (Registry $registry): void {
    $registry->register_field_group('product-delivery', [
        'name'            => 'Delivery details',
        'post_types'      => ['product'],
        'editor'          => 'woocommerce',
        'woocommerce_tab' => 'inventory',
        'fields'          => [
            [
                'field_key'  => '_vc_delivery_note',
                'label'      => 'Delivery note',
                'type'       => 'text',
                'description' => 'Shown on the product page, for example “Usually ships in 2 days”.',
                'desc_tip'   => true,
                'placeholder' => 'Usually ships in 2 business days',
            ],
        ],
    ]);
});
```

| Key | Purpose |
| --- | --- |
| `post_types => ['product']` | Connects the field group to WooCommerce products. |
| `editor => 'woocommerce'` | Uses the Voxycure WooCommerce adapter instead of the WordPress document settings panel. |
| `show_in_rest` | WooCommerce groups now skip WordPress REST meta registration by default. Set this group option to `true` only if a REST client needs these fields and they are safe to expose. Normal product editing still uses WooCommerce CRUD. |
| `woocommerce_tab` | Choose `general`, `inventory`, `shipping`, `linked`, or `advanced`. |
| `field_key` | The stable product-meta key read through `WC_Product::get_meta()`. |

> [!NOTE]
> **No manual WooCommerce hooks**
> 
> Do not call `woocommerce_wp_text_input()`, read `$_POST`, or call `save_meta_data()` in the theme. Voxycure owns that adapter and WooCommerce performs the final product save.

> [!NOTE]
> **Stable developer definition**
> 
> Keep this registry definition in project code. If WooCommerce publishes a future stable Product Editor v3 extension API, Voxycure can update its internal adapter without forcing theme developers to rewrite the field definition.

> [!NOTE]
> **Supported product controls**
> 
> The stable adapter supports text, textarea, number, range, date, color, URL, select, radio, checkbox, and toggle controls. Complex media, gallery, repeater, and multi-select product controls are not silently downgraded; use a purpose-built WooCommerce extension UI for those until Voxycure documents support.

## 4. Test product saving

1. Open **Products → Add New** or edit a product.
2. Open **Product data → Inventory**.
3. Enter a value such as **Usually ships in 2 business days**.
4. Click **Publish** or **Update**.
5. Reload the product and confirm the value remains.

## 5. Register a storefront product block

This is a Voxycure dynamic block for the storefront Site Editor—not an admin Product Editor v3 block. Paste it into `inc/blocks.php`. The `woocommerce` category only controls inserter grouping. Its `editor_scope` prevents the block from appearing in normal post, page, or product post editors.

```php
<?php
/**
 * Register the frontend product delivery-note block.
 * File: inc/blocks.php
 */

defined('ABSPATH') || exit;

use Voxyframe\Core\Registry;

add_action('voxycure/register', function (Registry $registry): void {
    if (!class_exists('WooCommerce')) {
        return;
    }

    $registry->register_block('product-delivery-note', [
        'label'       => 'Product delivery note',
        'description' => 'Displays the delivery note saved on the current WooCommerce product.',
        'category'    => 'woocommerce',
        'icon'        => 'car',
        'keywords'    => ['product', 'delivery', 'shipping'],
        'template'    => get_theme_file_path('blocks/product-delivery-note/render.php'),
        'editor_scope' => ['editor_contexts' => ['core/edit-site']],
        'fields'      => [],
        'cache_ttl'   => 0,
    ]);
});

add_action('after_setup_theme', function (): void {
    wp_enqueue_block_style('voxyframe/product-delivery-note', [
        'handle' => 'my-theme-product-delivery-note',
        'src'    => get_theme_file_uri('blocks/product-delivery-note/style.css'),
        'path'   => get_theme_file_path('blocks/product-delivery-note/style.css'),
        'ver'    => wp_get_theme()->get('Version'),
    ]);
});
```

> [!NOTE]
> **Why core/edit-site?**
> 
> Current WordPress Site Editor settings are shared and may be created before a specific template post is selected. Targeting `core/edit-site` is reliable; the block render template still exits safely unless the frontend has a valid WooCommerce product context.

> [!NOTE]
> **Caching is intentionally off**
> 
> Product data can change independently of template content. Keep `cache_ttl` at `0` unless your project also invalidates the cached block whenever this product meta changes.

## 6. Render the current product value

Paste this into `blocks/product-delivery-note/render.php`. It exits safely outside a valid product context and escapes the saved value at output.

```php
<?php
/**
 * Render the delivery note for the product currently being displayed.
 * File: blocks/product-delivery-note/render.php
 */

defined('ABSPATH') || exit;

if (!function_exists('wc_get_product')) {
    return;
}

$product = wc_get_product(get_the_ID());
if (!$product instanceof WC_Product) {
    return;
}

$deliveryNote = (string) $product->get_meta('_vc_delivery_note', true);
if ($deliveryNote === '') {
    return;
}
?>
<div <?= get_block_wrapper_attributes(['class' => 'vc-product-delivery-note']) ?>>
    <strong><?= esc_html__('Delivery', 'my-theme') ?></strong>
    <span><?= esc_html($deliveryNote) ?></span>
</div>
```

## 7. Add the block style

Paste this into `blocks/product-delivery-note/style.css`. WordPress can load it with the block in the editor and frontend.

```css
.vc-product-delivery-note {
    display: flex;
    gap: .6rem;
    align-items: baseline;
    padding: 1rem 1.1rem;
    border: 1px solid currentColor;
    border-radius: .5rem;
}

.vc-product-delivery-note strong {
    font-weight: 600;
}
```

## 8. Add it to the Single Product template

1. Open **Appearance → Editor**.
2. Open **Design → Templates**, then choose the WooCommerce **Single Product** template. Menu wording can differ slightly by WordPress version.
3. Insert **Product delivery note** where it should appear, such as below Product Price or Add to Cart.
4. Save the template and visit a product that has a delivery note.

The block may render empty when the editor has no preview product. On a real single-product request, it reads the current product through WooCommerce.

## Check product context

Test two products with different field values and one without a value. Confirm the block renders the current product and hides an empty note. Leave shared caching disabled when output depends on product state.

## Official WooCommerce references

- [Product editor beta retirement in WooCommerce 11.0](https://developer.woocommerce.com/2026/06/02/product-editor-beta-retiring/)
- [Product Editor v3 direction and DataForms plan](https://developer.woocommerce.com/2024/11/06/whats-next-in-the-product-editor/)
- [Adding custom product fields with WooCommerce CRUD](https://developer.woocommerce.com/docs/features/products/adding-a-custom-field-to-variable-products/)
- [Theming WooCommerce blocks and templates](https://developer.woocommerce.com/docs/theming/block-theme-development/theming-woo-blocks/)
- [WooCommerce block reference](https://developer.woocommerce.com/docs/block-development/reference/block-references/)

---

Previous: [Modern WordPress development](../integrations/wordpress.md) | Next: [WooCommerce](../integrations/woocommerce.md)
