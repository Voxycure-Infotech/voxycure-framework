[Documentation](../README.md) / Field reference

# Advanced conditional logic

Combine nested AND and OR groups and use the same conditions in your PHP templates.

## Combine groups

Show a link caption only when enabled and either the listing is short or the desktop layout has at most two columns. Put this rule on a sibling of the controlling fields.

```php
$rules = [
    'relation' => 'AND',
    'rules' => [
        ['field' => 'show_action', 'operator' => '==', 'value' => true],
        ['relation' => 'OR', 'rules' => [
            ['field' => 'listing.limit', 'operator' => 'between', 'value' => [1, 6]],
            ['field' => 'columns.desktop', 'operator' => '<=', 'value' => 2],
        ]],
    ],
];
$caption = [
    'field_key' => 'caption', 'label' => 'Link caption', 'type' => 'text',
    'conditional_logic' => $rules,
];
```

## Supported comparisons

| Operators | Expected value |
| --- | --- |
| `==`, `!=` | Compare scalar values, including boolean strings and numeric IDs. |
| `<`, `>`, `<=`, `>=`, `between` | Use numbers. For between, pass an inclusive pair such as [1, 6]. |
| `in`, `not_in` | Compare the current scalar to a list of allowed choices. |
| `contains`, `not_contains` | Look for a selected item in an array or a case-sensitive substring in text. |
| `starts_with`, `ends_with` | Match the beginning or end of text, including case. |
| `empty`, `not_empty` | Omit value. Missing fields, empty strings, false and empty collections count as empty. Zero is a value. |

## Use the same rule in PHP

Capture `$rules` with `use ($rules)` in the callback or load it from a shared function. Editor visibility does not erase a stored value or grant permission to view private data.

```php
if (voxycure_matches_conditions($attributes, $rules)) {
    echo esc_html($attributes['caption'] ?? '');
}
```

Use dot notation for nested keys. Repeater and flexible content conditions use the current row. A flat list means AND. Existing lists of lists remain OR groups of AND rules. Keep nesting within 20 levels.

---

Previous: [Repeater drag and drop](../fields/row-editor.md) | Next: [Text field](../fields/text.md)
