[Documentation](../README.md) / Field reference

# Email field

An email input for public contact details.

## Field definition

Add this array inside a block, field group, or option page `fields` list.

```php
['field_key' => 'contact_email', 'label' => 'Contact email', 'type' => 'email']
```

## Saved value

| Property | Value |
| --- | --- |
| Field type | `email` |
| PHP / REST value | `string` |
| Initial block value without a default | `""` |

> [!NOTE]
> **Storage and validation**
> 
> The shared sanitizer treats email as text. Use `is_email()` before using the address. Field sanitizers apply to registered meta and settings. Escape block attributes in your PHP renderer.

## Example attribute and checks

```json
{
    "contact_email": "team@example.org"
}
```

Check that a malformed address produces no mail link. WordPress may omit attributes that match defaults.

## Rendering example

Read block fields from `$attributes`. Post fields use `voxycure_get_field()`; option fields use `voxycure_get_option()`.

```php
$address = $attributes['contact_email'] ?? '';
if (is_email($address)) {
    echo esc_html($address);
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

Previous: [URL field](../fields/url.md) | Next: [Password input field](../fields/password.md)
