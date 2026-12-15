[Documentation](../README.md) / Field reference

# Radio field

A single value selected from a short, visible list of choices.

## Field definition

Add this array inside a block, field group, or option page `fields` list.

```php
['field_key' => 'alignment', 'label' => 'Alignment', 'type' => 'radio', 'default_value' => 'left', 'options' => [['value' => 'left', 'label' => 'Left'], ['value' => 'center', 'label' => 'Center']]]
```

## Saved value

| Property | Value |
| --- | --- |
| Field type | `radio` |
| PHP / REST value | `string` |
| Initial block value without a default | `""` |

> [!NOTE]
> **Storage and validation**
> 
> Use `select` when the option list is long. Field sanitizers apply to registered meta and settings. Escape block attributes in your PHP renderer.

## Example attribute and checks

```json
{
    "alignment": "center"
}
```

Compare the stored value with a list of allowed values. Changing label text does not rename the value. WordPress may omit attributes that match defaults.

## Rendering example

Read block fields from `$attributes`. Post fields use `voxycure_get_field()`; option fields use `voxycure_get_option()`.

```php
$value = $attributes['alignment'] ?? '';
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

Previous: [Checkbox field](../fields/checkbox.md) | Next: [Select field](../fields/select.md)
