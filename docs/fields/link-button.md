[Documentation](../README.md) / Field reference

# Link button field

A paired button label and destination URL.

## Field definition

Add this array inside a block, field group, or option page `fields` list.

```php
['field_key' => 'primary_cta', 'label' => 'Primary action', 'type' => 'link_button']
```

## Saved value

| Property | Value |
| --- | --- |
| Field type | `link_button` |
| PHP / REST value | `object` |
| Initial block value without a default | `{"text":"","url":""}` |

> [!NOTE]
> **Storage and validation**
> 
> The URL is sanitized with `esc_url_raw()` when saved. Escape it again with `esc_url()` when rendered. Field sanitizers apply to registered meta and settings. Escape block attributes in your PHP renderer.

## Example attribute and checks

```json
{
    "primary_cta": {
        "text": "View work",
        "url": "https://example.org/work/"
    }
}
```

Test a missing caption and a missing URL separately. Hide incomplete links. WordPress may omit attributes that match defaults.

## Rendering example

Read block fields from `$attributes`. Post fields use `voxycure_get_field()`; option fields use `voxycure_get_option()`.

```php
$link = $attributes['primary_cta'] ?? [];
$href = esc_url($link['url'] ?? '');
if ('' !== $href && !empty($link['text'])) {
    printf('<a href="%s">%s</a>', $href, esc_html($link['text']));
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

Previous: [Gallery field](../fields/gallery.md) | Next: [Repeater field](../fields/repeater.md)
