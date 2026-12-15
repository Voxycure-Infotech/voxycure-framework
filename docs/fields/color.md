[Documentation](../README.md) / Field reference

# Color field

A color picker that stores a CSS color value.

## Field definition

Add this array inside a block, field group, or option page `fields` list.

```php
['field_key' => 'accent_color', 'label' => 'Accent color', 'type' => 'color', 'default_value' => '#1d49c3']
```

## Saved value

| Property | Value |
| --- | --- |
| Field type | `color` |
| PHP / REST value | `string` |
| Initial block value without a default | `""` |

> [!NOTE]
> **Storage and validation**
> 
> For a hex-only palette, validate with `sanitize_hex_color()` before escaping a style attribute. Field sanitizers apply to registered meta and settings. Escape block attributes in your PHP renderer.

## Example attribute and checks

```json
{
    "accent_color": "#3456ab"
}
```

Omit the inline declaration for a cleared color so the theme can supply its default. WordPress may omit attributes that match defaults.

## Rendering example

Read block fields from `$attributes`. Post fields use `voxycure_get_field()`; option fields use `voxycure_get_option()`.

```php
$value = $attributes['accent_color'] ?? '';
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

Previous: [Date field](../fields/date.md) | Next: [Image field](../fields/image.md)
