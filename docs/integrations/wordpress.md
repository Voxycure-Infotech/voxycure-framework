[Documentation](../README.md) / Integrations

# Modern WordPress development

Use Voxycure for concise theme features while following current WordPress block and REST conventions.

## Block registration direction

Voxycure registers dynamic blocks with WordPress using PHP and Block API version 3. All registration and rendering happen inside the customer’s WordPress installation; Voxycure does not receive block definitions or saved values. Voxycure passes through design supports, style and script handles, context and variations. See [block settings](../blocks/settings.md). Use `block.json` for independent blocks with a custom JavaScript editor.

[WordPress block registration guide](https://developer.wordpress.org/block-editor/getting-started/fundamentals/registration-of-a-block/)

## REST meta requirements

REST-visible array meta must declare an item schema, and the post type must support `custom-fields`. Voxycure handles both when registering field groups.

[WordPress REST response guide](https://developer.wordpress.org/rest-api/extending-the-rest-api/modifying-responses/)

## Prefer native APIs

Use WordPress template, escaping, media, capability, translation, and cache functions inside framework callbacks. Voxycure does not replace those APIs.

---

Previous: [Security model](../api/security.md) | Next: [WooCommerce Product Editor and product blocks](../integrations/woocommerce-product-editor.md)
