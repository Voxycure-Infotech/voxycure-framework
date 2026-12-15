[Documentation](../README.md) / Field reference

# Date field

A calendar date value for events, deadlines, or publishing context.

## Field definition

Add this array inside a block, field group, or option page `fields` list.

```php
['field_key' => 'launch_date', 'label' => 'Launch date', 'type' => 'date']
```

## Saved value

| Property | Value |
| --- | --- |
| Field type | `date` |
| PHP / REST value | `string` |
| Initial block value without a default | `""` |

> [!NOTE]
> **Storage and validation**
> 
> Treat the saved value as a date string. Convert with WordPress date helpers before presentation. Field sanitizers apply to registered meta and settings. Escape block attributes in your PHP renderer.

## Example attribute and checks

```json
{
    "launch_date": "2026-12-13T00:00:00"
}
```

Check the format returned by the installed picker and format the date in the intended time zone. WordPress may omit attributes that match defaults.

## Rendering example

Read block fields from `$attributes`. Post fields use `voxycure_get_field()`; option fields use `voxycure_get_option()`.

```php
$value = $attributes['launch_date'] ?? '';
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

Previous: [Multi select field](../fields/multi-select.md) | Next: [Color field](../fields/color.md)
