[Documentation](../README.md) / Field reference

# URL field

A web address entered through a URL control.

## Field definition

Add this array inside a block, field group, or option page `fields` list.

```php
['field_key' => 'website', 'label' => 'Website', 'type' => 'url']
```

## Saved value

| Property | Value |
| --- | --- |
| Field type | `url` |
| PHP / REST value | `string` |
| Initial block value without a default | `""` |

> [!NOTE]
> **Storage and validation**
> 
> Options and post meta use `esc_url_raw()`. Escape a link destination with `esc_url()`. Field sanitizers apply to registered meta and settings. Escape block attributes in your PHP renderer.

## Example attribute and checks

```json
{
    "website": "https://example.org/work/"
}
```

Omit the anchor if URL escaping rejects the destination. WordPress may omit attributes that match defaults.

## Rendering example

Read block fields from `$attributes`. Post fields use `voxycure_get_field()`; option fields use `voxycure_get_option()`.

```php
$url = esc_url($attributes['website'] ?? '');
if ('' !== $url) {
    printf('<a href="%s">Website</a>', $url);
}
```

## Common field options

| Key | Type | Purpose |
| --- | --- | --- |
| `field_key` | string | Required unique storage key using lowercase letters, numbers, underscores, or hyphens. |
| `label` | string | Human-readable editor label. |
| `default_value` | mixed | Value used before content is saved. Match the field value type. |
| `required` | boolean | Checks for missing or empty values on option pages. Block fields do not prevent publication. |
| `conditional_logic` | array | Controls editor visibility based on another field. |
| `tab`, `tab_label`, `width` | Block layout | See [field tabs and columns](../blocks/field-layout.md). |
| `location` | string | Use `default` for the canvas or `inspector` for the sidebar. [Live preview](../blocks/live-preview.md) puts all visible controls in the sidebar. |

---

Previous: [Query builder](../fields/query.md) | Next: [Email field](../fields/email.md)
