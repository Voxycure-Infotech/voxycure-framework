[Documentation](../README.md) / Field reference

# Repeater field

A repeatable list of rows with a defined child-field schema.

## Field definition

Add this array inside a block, field group, or option page `fields` list.

```php
['field_key' => 'stats', 'label' => 'Statistics', 'type' => 'repeater', 'row_label' => 'label', 'fields' => [['field_key' => 'value', 'label' => 'Value', 'type' => 'text'], ['field_key' => 'label', 'label' => 'Label', 'type' => 'text']]]
```

## Saved value

| Property | Value |
| --- | --- |
| Field type | `repeater` |
| PHP / REST value | `object[]` |
| Initial block value without a default | `[]` |

> [!NOTE]
> **Storage and validation**
> 
> Set `add_label` to customize the add button, for example Add product. The empty list uses the same label. Use Expand all or Collapse all to review rows. Duplicate inserts a copy below an open row. Optional `min` disables removal at the minimum and `max` disables adding or duplicating at the maximum. Zero means no limit. These editor controls preserve existing out-of-range data and do not enforce server validation. Drag the dotted handle onto another row to move it to that position. A dashed placeholder shows the destination as neighboring cards slide aside. See [drag and drop help](../fields/row-editor.md). Use the up and down buttons for keyboard or touch input. Save the block changes to keep the new order. Row headers use the first visible, nonempty text field. Set `row_label` to a text child key to choose which value to show. Blank or hidden labels fall back to the row number. Long labels are shortened only in the header. Child keys become the REST object properties. Define every child explicitly so invalid properties are rejected. Field sanitizers apply to registered meta and settings. Escape block attributes in your PHP renderer.

## Example attribute and checks

```json
{
    "stats": [
        {
            "value": "12",
            "label": "Projects"
        },
        {
            "value": "3",
            "label": "Teams"
        }
    ]
}
```

Reorder the two rows, save and reload. Both child fields must move together. WordPress may omit attributes that match defaults.

## Rendering example

Read block fields from `$attributes`. Post fields use `voxycure_get_field()`; option fields use `voxycure_get_option()`.

```php
foreach ((array) ($attributes['stats'] ?? []) as $row) {
    printf('<strong>%s</strong><span>%s</span>', esc_html($row['value'] ?? ''), esc_html($row['label'] ?? ''));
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

Previous: [Link button field](../fields/link-button.md) | Next: [Option pages](../options/registering-pages.md)
