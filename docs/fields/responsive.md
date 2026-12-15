[Documentation](../README.md) / Field reference

# Responsive controls

Edit numeric values independently for desktop, tablet and mobile, with inheritance between sizes.

## Add a responsive field

```php
[
    'type' => 'responsive', 'field_key' => 'gap', 'label' => 'Grid gap',
    'min' => 0, 'max' => 64, 'step' => 2, 'unit' => 'px',
    'default_value' => ['desktop' => 32, 'tablet' => 20, 'mobile' => 12],
]
```

Choose a device to edit its value. **Inherit** removes the override. Mobile falls back to tablet, then desktop. Zero is an explicit value. The buttons edit settings without resizing the editor. Use the WordPress device preview to check your breakpoints.

## Apply CSS custom properties

Call `voxycure_responsive_vars()` with a fixed property prefix and unit. Pass the declarations into the wrapper. In a handwritten style attribute, escape with `esc_attr()`.

```php
$style = voxycure_responsive_vars('grid-gap', $attributes['gap'] ?? [], 'px');
echo '<div ' . get_block_wrapper_attributes(['class' => 'studio-grid', 'style' => $style]) . '>';
echo $content;
echo '</div>';
```

```css
.studio-grid { display: grid; gap: var(--grid-gap-desktop); }
@media (max-width: 1024px) { .studio-grid { gap: var(--grid-gap-tablet); } }
@media (max-width: 640px) { .studio-grid { gap: var(--grid-gap-mobile); } }
```

## Choose limits and units

Defaults are 0 to 1000 with a step of 1. The field unit is an editor label. Pass the same unit to the helper. Supported units are `px`, `rem`, `em`, `%`, `vw`, `vh` and the empty string for unitless numbers. Set your own media queries in a stylesheet loaded by the editor and the website.

---

Previous: [Flexible content field](../fields/flexible-content.md) | Next: [Query builder](../fields/query.md)
