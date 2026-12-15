[Documentation](../README.md) / Field reference

# Image field

A Media Library selection stored as an object containing an attachment ID and URL.

## Field definition

Add this array inside a block, field group, or option page `fields` list.

```php
['field_key' => 'portrait', 'label' => 'Portrait', 'type' => 'image']
```

## Saved value

| Property | Value |
| --- | --- |
| Field type | `image` |
| PHP / REST value | `object` |
| Initial block value without a default | `{"id":"","url":""}` |

> [!NOTE]
> **Storage and validation**
> 
> Prefer the attachment `id` with `wp_get_attachment_image()`; the stored URL is convenient but less adaptable. Field sanitizers apply to registered meta and settings. Escape block attributes in your PHP renderer.

## Example attribute and checks

```json
{
    "portrait": {
        "id": 42,
        "url": "https://example.org/media/work.jpg"
    }
}
```

Remove the image and check for empty markup. Use attachment metadata for alternative text. WordPress may omit attributes that match defaults.

## Rendering example

Read block fields from `$attributes`. Post fields use `voxycure_get_field()`; option fields use `voxycure_get_option()`.

```php
$image = $attributes['portrait'] ?? [];
echo wp_get_attachment_image((int) ($image['id'] ?? 0), 'large');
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

Previous: [Color field](../fields/color.md) | Next: [Gallery field](../fields/gallery.md)
