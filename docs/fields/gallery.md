[Documentation](../README.md) / Field reference

# Gallery field

An ordered list of Media Library images.

## Field definition

Add this array inside a block, field group, or option page `fields` list.

```php
['field_key' => 'gallery', 'label' => 'Gallery', 'type' => 'gallery']
```

## Saved value

| Property | Value |
| --- | --- |
| Field type | `gallery` |
| PHP / REST value | `object[]` |
| Initial block value without a default | `[]` |

> [!NOTE]
> **Storage and validation**
> 
> Each item has an integer `id` and sanitized `url`. The REST schema validates every item. Field sanitizers apply to registered meta and settings. Escape block attributes in your PHP renderer.

## Example attribute and checks

```json
{
    "gallery": [
        {
            "id": 42,
            "url": "https://example.org/media/work.jpg"
        }
    ]
}
```

Check that a deleted attachment does not prevent the remaining images from rendering. WordPress may omit attributes that match defaults.

## Rendering example

Read block fields from `$attributes`. Post fields use `voxycure_get_field()`; option fields use `voxycure_get_option()`.

```php
foreach ((array) ($attributes['gallery'] ?? []) as $image) {
    echo wp_get_attachment_image((int) $image['id'], 'large');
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

Previous: [Image field](../fields/image.md) | Next: [Link button field](../fields/link-button.md)
