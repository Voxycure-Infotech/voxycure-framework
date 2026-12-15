[Documentation](../README.md) / API reference

# REST requests and permissions

Trace settings, relationship searches, previews and post saves in the browser Network panel.

## Identify the request

| Operation | REST path under the site REST root | Expected result |
| --- | --- | --- |
| Settings read | `GET voxycure/v1/options?option_key=studio_settings` | success and data containing the saved option. The key must belong to a registered page. |
| Settings save | `POST voxycure/v1/options` | success, message and the sanitized replacement data. The capability defaults to manage\_options. |
| Relationship picker | `GET voxycure/v1/relationships` | items containing integer id and label, plus more for pagination. |
| Live preview | `POST wp/v2/block-renderer/voxyframe/studio-services` | The WordPress renderer returns rendered HTML. Its attributes describe the in-progress edit. |
| Page save | `POST wp/v2/pages/{id}` | Block comments are in content. Document values use meta. Other post types can have different REST bases. |

Use the logged-in editor and inspect its requests before writing a client. The WordPress editor supplies authentication and nonce handling. Never copy credentials or session headers into logs, examples or bug reports.

## Save a complete settings object

Example JSON for a registered option page with a branding tab and a text field called tagline. For a page without tabs, place tagline directly under values.

```json
{
  "option_key": "studio_settings",
  "values": {
    "branding": { "tagline": "Independent studio" }
  }
}
```

> [!WARNING]
> **This replaces the option**
> 
> Submit every value you intend to retain. Omitted optional fields may disappear. Only declared keys survive sanitization. Test against a staging settings page before integrating a custom client.

## Search and hydrate selected IDs

Request a configured target such as `post:page`, `term:category`, `product` or `user`. Search accepts up to 100 characters. Page numbers start at 1 and stop at 1000. Search pages return up to 15 choices. An include array of up to 50 positive IDs takes precedence over search. Use the stored ID array as the authoritative selection order.

```js
const result = await wp.apiFetch({
    path: '/voxycure/v1/relationships?target=post%3Apage&search=studio&page=1'
});
console.table(result.items);
```

Run inside the logged-in editor with wp-api-fetch available and a page relationship registered. User searches also require list\_users. Option page targets check the page capability. Other targets require an applicable editing permission.

## Interpret an error

| Status | Likely cause and next check |
| --- | --- |
| 400 | Inspect parameter types and source availability. A deactivated WooCommerce plugin can make a product picker unavailable. |
| 401 or 403 | Refresh the authenticated editor and check the user capability, nonce and registered target. Do not bypass permission callbacks. |
| 404 | Check the REST root, active plugin, option\_key and block namespace. Registration must run during REST requests too. |
| 422 on options | Inspect error\_fields for a missing required value or a flexible layout that no longer matches its schema. Restore the layout or migrate its data first. |
| 500 or invalid JSON | Inspect the PHP error log. Remove accidental output from registration callbacks. Verify the template with an empty attributes array. |

---

Previous: [Template helpers](../api/helpers.md) | Next: [Hooks and filters](../api/hooks.md)
