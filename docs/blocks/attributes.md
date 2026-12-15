[Documentation](../README.md) / Dynamic blocks

# Attributes and persistence

Block field values are serialized by WordPress into the block comment stored in post content.

## Field-to-attribute mapping

| Field | Block attribute type |
| --- | --- |
| Text, textarea, email, URL, password input, select, radio, date, color | `string` |
| Number, range slider | `number` |
| Toggle, single checkbox | `boolean` |
| Responsive and query | `object` of device values or listing settings |
| Flexible content | `array` of named layout rows |
| Relationship | `array` of ordered integer IDs |
| Grouped checkbox, multi-select, gallery, repeater | `array` |
| Image, link button | `object` |

## Choose defaults carefully

WordPress may omit attributes equal to their defaults. Changing a default can affect older blocks. Text, number, toggle and choice fields accept typed defaults. The block schema starts galleries and repeaters with empty arrays, images with empty ID and URL, and links with empty text and URL. Avoid relying on a custom default for those complex types.

## How saving works

The shared editor calls `setAttributes()`. WordPress includes the new attributes in the normal post save, undo history, autosaves, and revisions. Field-only blocks save no rendered HTML. Containers save their child blocks. Live preview requests render the current attributes without changing the saved post.

---

Previous: [PHP block templates](../blocks/templates.md) | Next: [Block output caching](../blocks/caching.md)
