[Documentation](../README.md) / Field reference

# Select field

A compact single-choice dropdown.

## Field definition

Add this array inside a block, field group, or option page `fields` list.

```php
['field_key' => 'heading_level', 'label' => 'Heading level', 'type' => 'select', 'default_value' => 'h2', 'options' => [['value' => 'h2', 'label' => 'H2'], ['value' => 'h3', 'label' => 'H3']]]
```

## Saved value

| Property | Value |
| --- | --- |
| Field type | `select` |
| PHP / REST value | `string` |
| Initial block value without a default | `""` |

> [!NOTE]
> **Storage and validation**
> 
> Always escape the selected value before using it in HTML attributes. Field sanitizers apply to registered meta and settings. Escape block attributes in your PHP renderer.

## Example attribute and checks

```json
{
    "heading_level": "h3"
}
```

For a dynamic HTML tag, allow only known names such as h2 and h3 before rendering. WordPress may omit attributes that match defaults.

## Rendering example

Read block fields from `$attributes`. Post fields use `voxycure_get_field()`; option fields use `voxycure_get_option()`.

```php
$value = $attributes['heading_level'] ?? '';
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

Previous: [Radio field](../fields/radio.md) | Next: [Multi select field](../fields/multi-select.md)
