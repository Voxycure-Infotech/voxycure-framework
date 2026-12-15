[Documentation](../README.md) / Field reference

# Multi select field

A token-based control for choosing more than one value.

## Field definition

Add this array inside a block, field group, or option page `fields` list.

```php
['field_key' => 'audiences', 'label' => 'Audiences', 'type' => 'multi_select', 'options' => [['value' => 'agency', 'label' => 'Agency'], ['value' => 'startup', 'label' => 'Startup']]]
```

## Saved value

| Property | Value |
| --- | --- |
| Field type | `multi_select` |
| PHP / REST value | `string[]` |
| Initial block value without a default | `[]` |

> [!NOTE]
> **Storage and validation**
> 
> Stored as a sequential string array with an explicit REST item schema. Field sanitizers apply to registered meta and settings. Escape block attributes in your PHP renderer.

## Example attribute and checks

```json
{
    "audiences": [
        "agency",
        "startup"
    ]
}
```

Clear every choice and confirm the saved list is empty. Check for removed choices when loading old content. WordPress may omit attributes that match defaults.

## Rendering example

Read block fields from `$attributes`. Post fields use `voxycure_get_field()`; option fields use `voxycure_get_option()`.

```php
$value = $attributes['audiences'] ?? '';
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

Previous: [Select field](../fields/select.md) | Next: [Date field](../fields/date.md)
