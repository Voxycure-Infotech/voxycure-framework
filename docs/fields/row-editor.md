[Documentation](../README.md) / Field reference

# Repeater drag and drop

Use drag and drop, touch or keyboard controls to change row order without changing the surrounding Gutenberg block.

## Move a row with the dotted handle

1. Open the field editor on the canvas or in the block settings sidebar. Expand the correct tab and find the list you want to change.
2. Press the six dots at the left of the row. Keep holding and move vertically. The card follows the pointer while adjoining cards slide aside. A dashed outline marks its destination.
3. Release over the destination card. Moving downward puts the source after that card. Moving upward puts it before the card. With A, B, C, dragging A onto C produces B, C, A.
4. Choose Save draft or Update. For an option page, use its settings save button. Reload to check persistence.

> [!NOTE]
> **Two different handles**
> 
> The handle in the floating WordPress toolbar moves the entire block. The handle inside a repeater moves one row. Handles appear when the list contains at least two rows.

## Watch the drag and drop animation

[Watch the video](../assets/images/repeater-drag.mp4)

The example moves API Integration from fourth to first without editing any labels. With reduced motion enabled, the card still follows the pointer but other rows change position without sliding.

## Touch, keyboard and cancellation

| Action | How to do it |
| --- | --- |
| Touch or pen | Start on the dots. Swipe elsewhere to scroll normally. Hold near a scrollable edge to reach a distant row. |
| Keyboard | Tab to Move up or Move down and press Enter or Space. The first and last rows disable impossible moves. |
| Cancel | Press Escape before releasing, or release outside the list. A cancelled move leaves the order unchanged. |
| Edit a long list | Collapse all to see more titles. Expand the chosen card to edit its values or duplicate it. |
| Move between lists | Each repeater owns its rows. Create a new row in the other list and copy the relevant values. |

## Configure a list in PHP

```php
[
    'field_key' => 'capabilities',
    'type' => 'repeater',
    'label' => 'Capabilities',
    'row_label' => 'text',
    'add_label' => 'Add capability',
    'min' => 1,
    'max' => 12,
    'fields' => [
        ['field_key' => 'text', 'type' => 'text', 'label' => 'Label'],
    ],
]
```

Use this array inside `fields`. Without row\_label, the first visible nonempty text child supplies the title. A missing or blank title falls back to the numbered label. The editor shortens long titles without truncating the saved text. A minimum prevents removal below the threshold but creates no rows. A maximum disables adding or duplicating without deleting older rows.

## Diagnose a missing move

| Symptom | Check |
| --- | --- |
| No highlighted row | Start on the dots, move vertically and reload the editor after installing the matching compiled JS and CSS. Check the browser console for errors. |
| The whole block moves | Use the handle on the row. The toolbar mover belongs to Gutenberg. |
| Nothing changes on release | Release over a different card in the same list. Try the arrow button to confirm the data can be changed. |
| The change disappears after reload | Check the save response, the active post or settings page and the stored row order. A preview request does not save a post. |
| The editor is correct but the site is stale | Check for sorting in the PHP loop, a second block instance, object cache and page cache. Compare with the [working render loop](../getting-started/services.md#3-render-the-saved-order-in-renderphp). |

---

Previous: [Field builder and React extensions](../fields/extensions.md) | Next: [Advanced conditional logic](../fields/conditional-logic.md)
