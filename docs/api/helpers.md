[Documentation](../README.md) / API reference

# Template helpers

Read native WordPress values with defaults and nested option paths.

## voxycure_get_related_posts()

Pass an ID array and an optional post type slug, which defaults to `post`. The helper returns published, password-free posts of a viewable type in selection order. Missing items and hidden WooCommerce products are skipped. Empty input returns an empty array without querying. See the [Related Pages example](../fields/relationship.md#try-a-related-pages-block).

```php
$pages = voxycure_get_related_posts($attributes['related_pages'] ?? [], 'page');
```

## Read the right source

Use `$attributes` for block values, `$content` for rendered children and `$block->context` for requested context. Preview attributes can include unsaved edits. The helpers below read stored values.

## voxycure_get_field()

```php
voxycure_get_field(string $key, ?int $postId = null, mixed $default = null): mixed
```

| Argument | Meaning |
| --- | --- |
| `$key` | Registered meta key. |
| `$postId` | Defaults to `get_the_ID()`. |
| `$default` | Returned when no post/value exists. |

## voxycure_get_option()

```php
voxycure_get_option(string $key, mixed $default = null): mixed
```

Dot notation traverses nested arrays and objects, for example `theme_settings.branding.logo`.

## Block helper index

| Call | Result and example |
| --- | --- |
| `voxycure_register_blocks($directory = "blocks")` | List of discovered IDs. See [theme modules](../core/modules.md). |
| `voxycure_get_related_posts($ids, $post_type = "post")` | List of public posts in selection order. See [relationship fields](../fields/relationship.md). |
| `voxycure_query_posts($value, $post_type = "post", $taxonomy = "", $reuse = false)` | List of posts matching bounded [query settings](../fields/query.md). |
| `voxycure_responsive_vars($name, $values, $unit = "px")` | CSS variable declarations. Escape the [result](../fields/responsive.md) for an HTML attribute. |
| `voxycure_binding($key, $source = "meta")` | A [binding](../blocks/bindings.md) definition. Use option for an approved setting. |
| `voxycure_matches_conditions($values, $logic)` | Boolean from the [rule evaluator](../fields/conditional-logic.md). |
| `voxycure_token($type, $slug)` and `voxycure_design_supports()` | Preset CSS variable or empty string, and the default [design supports](../blocks/design.md) array. |

## voxycure_registry()

Returns the shared `Voxyframe\Core\Registry`. Prefer the registration action so other extensions can predict the load order.

---

Previous: [Sections and navigation](../options/layout.md) | Next: [REST requests and permissions](../api/requests.md)
