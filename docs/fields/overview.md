[Documentation](../README.md) / Field reference

# Field reference

Choose a control, define its value shape and display it in a block, document or option page.

## Field anatomy

```php
[
    'field_key' => 'heading',
    'label' => 'Heading',
    'type' => 'text',
    'default_value' => '',
    'required' => true,
    'location' => 'default',
]
```

> [!NOTE]
> **Storage key**
> 
> Use a stable, unique `field_key`. Changing it after content exists starts reading and writing a new value.

## Choose where to store a field

Block fields become attributes. Document fields use post meta. Option pages replace a named option with sanitized values. Declare each repeater child, including any media or links. Unknown keys are discarded when saving settings and can fail REST meta validation. For visibility rules see [advanced conditions](../fields/conditional-logic.md). For sections with different field groups use [flexible content](../fields/flexible-content.md). For searchable lists use a [relationship field](../fields/relationship.md). For dynamic select lists on blocks see [options\_callback](../blocks/settings.md#load-choices-when-the-editor-opens).

## Available field types

Choose a field below for its value shape, complete definition, sanitization behavior, and rendering example.

- [Text](../fields/text.md) `text`
- [Relationship](../fields/relationship.md) `relationship`
- [Flexible content](../fields/flexible-content.md) `flexible_content`
- [Responsive controls](../fields/responsive.md) `responsive`
- [Query builder](../fields/query.md) `query`
- [URL](../fields/url.md) `url`
- [Email](../fields/email.md) `email`
- [Password input](../fields/password.md) `password`
- [Textarea](../fields/textarea.md) `textarea`
- [Number](../fields/number.md) `number`
- [Range slider](../fields/range-slider.md) `range_slider`
- [Toggle](../fields/toggle.md) `toggle`
- [Checkbox](../fields/checkbox.md) `checkbox`
- [Radio](../fields/radio.md) `radio`
- [Select](../fields/select.md) `select`
- [Multi select](../fields/multi-select.md) `multi_select`
- [Date](../fields/date.md) `date`
- [Color](../fields/color.md) `color`
- [Image](../fields/image.md) `image`
- [Gallery](../fields/gallery.md) `gallery`
- [Link button](../fields/link-button.md) `link_button`
- [Repeater](../fields/repeater.md) `repeater`

## Combine rules with AND and OR

Put this option on a field. Each inner list is an AND group. A field appears when any group matches. Here a button appears for a featured page with the toggle on, or whenever the layout is a promotion.

```php
'conditional_logic' => [
    [
        ['field' => 'show_cta', 'operator' => '==', 'value' => true],
        ['field' => 'layout', 'operator' => '==', 'value' => 'featured'],
    ],
    [
        ['field' => 'layout', 'operator' => '==', 'value' => 'promotion'],
    ],
],
```

Use `==` or `!=` for equality and `>`, `>=`, `<` or `<=` for numbers. Repeater rules read values in the current row. Hidden fields can retain saved values. Apply the same display conditions in your template.

---

Previous: [Block output caching](../blocks/caching.md) | Next: [Document field groups](../fields/groups.md)
