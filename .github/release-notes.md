* New versions now come from GitHub and appear on the normal WordPress Plugins and Updates screens, with automatic updates. Sites on an older version need this release uploaded once.
* Added `help` text to every standard field and `min`, `max` and `step` to number fields.
* New option page screen: side navigation with groups and icons, search through labels, help and saved text, a card for each section, unsaved changes, Discard, Restore defaults and Ctrl+S.
* Added `sections` to option pages with title, description, icon, columns, conditions and folding. Tabs accept `group`, `icon`, `description` and `keywords`.
* Added `$registry->extend_option_page()`, so a theme, child theme or plugin can add or change tabs, sections and fields on any option page. Use `order` to position them.
* Added the `note` field for text and links between settings, `width` for fields on option pages and inside repeater rows, and custom controls on option pages.
* Option page tabs now sit at the side. Set `tab_alignment` to `horizontal` to keep them on top.
* Fixed option pages overwriting saved values with empty ones after the settings failed to load.
* Fixed option pages where two tabs use the same field key. Each tab now keeps its own value.
