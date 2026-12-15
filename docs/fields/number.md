[Documentation](../README.md) / Field reference

# Number field

A numeric value stored through the REST API as a number.

## Field definition

Add this array inside a block, field group, or option page `fields` list.

```php
['field_key' => 'items_per_row', 'label' => 'Items per row', 'type' => 'number', 'default_value' => 3]
```

## Saved value

| Property | Value |
| --- | --- |
| Field type | `number` |
| PHP / REST value | `number` |
| Initial block value without a default | `0` |

> [!NOTE]
> **Storage and validation**
> 
> Non-numeric input becomes `0`. Validate business limits in your rendering or save hook. Field sanitizers apply to registered meta and settings. Escape block attributes in your PHP renderer.

## Example attribute and checks

```json
{
    "items_per_row": 4
}
```

Test zero, negative input and decimals. Clamp counts before passing them to a query. WordPress may omit attributes that match defaults.

## Rendering example

Read block fields from `$attributes`. Post fields use `voxycure_get_field()`; option fields use `voxycure_get_option()`.

```php
$value = $attributes['items_per_row'] ?? '';
echo esc_html(is_array($value) ? implode(', ', $value) : (string) $value);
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

Previous: [Textarea field](../fields/textarea.md) | Next: [Range slider field](../fields/range-slider.md)
