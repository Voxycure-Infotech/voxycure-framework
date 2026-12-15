[Documentation](../README.md) / Field reference

# Checkbox field

A single checkbox stores a boolean. Supplying options turns it into a multiple-choice checkbox group.

## Field definition

Add this array inside a block, field group, or option page `fields` list.

```php
['field_key' => 'features', 'label' => 'Features', 'type' => 'checkbox', 'options' => [['value' => 'fast', 'label' => 'Fast'], ['value' => 'secure', 'label' => 'Secure']]]
```

## Saved value

| Property | Value |
| --- | --- |
| Field type | `checkbox` |
| PHP / REST value | `boolean or string[]` |
| Initial block value without a default | `false` alone, `[]` with choices |

> [!NOTE]
> **Storage and validation**
> 
> An option group is stored as a sequential array of sanitized strings. Field sanitizers apply to registered meta and settings. Escape block attributes in your PHP renderer.

## Example attribute and checks

```json
{
    "features": [
        "fast",
        "secure"
    ]
}
```

This example has choices. Without choices use a boolean. Keep the value type stable. WordPress may omit attributes that match defaults.

## Rendering example

Read block fields from `$attributes`. Post fields use `voxycure_get_field()`; option fields use `voxycure_get_option()`.

```php
$value = $attributes['features'] ?? '';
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

Previous: [Toggle field](../fields/toggle.md) | Next: [Radio field](../fields/radio.md)
