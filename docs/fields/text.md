[Documentation](../README.md) / Field reference

# Text field

A single-line value for titles, labels, IDs, and short content.

## Field definition

Add this array inside a block, field group, or option page `fields` list.

```php
['field_key' => 'eyebrow', 'label' => 'Eyebrow', 'type' => 'text', 'default_value' => 'Featured']
```

## Saved value

| Property | Value |
| --- | --- |
| Field type | `text` |
| PHP / REST value | `string` |
| Initial block value without a default | `""` |

> [!NOTE]
> **Storage and validation**
> 
> Sanitized with `sanitize_text_field()`. HTML is removed. Field sanitizers apply to registered meta and settings. Escape block attributes in your PHP renderer.

## Example attribute and checks

```json
{
    "eyebrow": "Our work"
}
```

Check the empty string separately if the literal text 0 is valid. WordPress may omit attributes that match defaults.

## Rendering example

Read block fields from `$attributes`. Post fields use `voxycure_get_field()`; option fields use `voxycure_get_option()`.

```php
$value = $attributes['eyebrow'] ?? '';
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

Previous: [Advanced conditional logic](../fields/conditional-logic.md) | Next: [Relationship field](../fields/relationship.md)
