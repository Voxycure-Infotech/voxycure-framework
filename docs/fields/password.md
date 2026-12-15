[Documentation](../README.md) / Field reference

# Password input field

A masked text control. Masking only changes the appearance of the input.

## Field definition

Add this array inside a block, field group, or option page `fields` list.

```php
['field_key' => 'masked_example', 'label' => 'Masked demo value', 'type' => 'password']
```

## Saved value

| Property | Value |
| --- | --- |
| Field type | `password` |
| PHP / REST value | `string` |
| Initial block value without a default | `""` |

> [!NOTE]
> **Storage and validation**
> 
> This field does not hash or encrypt data. Never use it for credentials, API tokens or private values. Field sanitizers apply to registered meta and settings. Escape block attributes in your PHP renderer.

## Example attribute and checks

```json
{
    "masked_example": ""
}
```

Masking does not change storage. Keep secrets outside editable post fields. WordPress may omit attributes that match defaults.

## Rendering example

Read block fields from `$attributes`. Post fields use `voxycure_get_field()`; option fields use `voxycure_get_option()`.

```php
// Keep masked values out of public HTML.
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

Previous: [Email field](../fields/email.md) | Next: [Textarea field](../fields/textarea.md)
