[Documentation](../README.md) / Field reference

# Range slider field

A visual numeric range control with an optional minimum, maximum, and step.

## Field definition

Add this array inside a block, field group, or option page `fields` list.

```php
['field_key' => 'overlay', 'label' => 'Overlay', 'type' => 'range_slider', 'default_value' => 40, 'range_config' => ['min' => 0, 'max' => 100, 'step' => 5]]
```

## Saved value

| Property | Value |
| --- | --- |
| Field type | `range_slider` |
| PHP / REST value | `number` |
| Initial block value without a default | `0` |

> [!NOTE]
> **Storage and validation**
> 
> Stored as a number. Keep the default inside the configured range. Field sanitizers apply to registered meta and settings. Escape block attributes in your PHP renderer.

## Example attribute and checks

```json
{
    "overlay": 65
}
```

Check the minimum, maximum and step. Add the CSS unit in the template. WordPress may omit attributes that match defaults.

## Rendering example

Read block fields from `$attributes`. Post fields use `voxycure_get_field()`; option fields use `voxycure_get_option()`.

```php
$value = $attributes['overlay'] ?? '';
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

Previous: [Number field](../fields/number.md) | Next: [Toggle field](../fields/toggle.md)
