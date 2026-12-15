[Documentation](../README.md) / Field reference

# Toggle field

A true/false switch for feature flags and display decisions.

## Field definition

Add this array inside a block, field group, or option page `fields` list.

```php
['field_key' => 'show_cta', 'label' => 'Show call to action', 'type' => 'toggle', 'default_value' => true]
```

## Saved value

| Property | Value |
| --- | --- |
| Field type | `toggle` |
| PHP / REST value | `boolean` |
| Initial block value without a default | `false` |

> [!NOTE]
> **Storage and validation**
> 
> Values are normalized with `rest_sanitize_boolean()`. Field sanitizers apply to registered meta and settings. Escape block attributes in your PHP renderer.

## Example attribute and checks

```json
{
    "show_cta": false
}
```

Turn it off and reload. Use a null check when false must override a true default. WordPress may omit attributes that match defaults.

## Rendering example

Read block fields from `$attributes`. Post fields use `voxycure_get_field()`; option fields use `voxycure_get_option()`.

```php
if (!empty($attributes['show_cta'])) {
    echo '<a class="button" href="/contact/">Contact us</a>';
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

Previous: [Range slider field](../fields/range-slider.md) | Next: [Checkbox field](../fields/checkbox.md)
