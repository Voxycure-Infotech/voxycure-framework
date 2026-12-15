[Documentation](../README.md) / Options

# Sections and navigation

Arrange a settings screen in groups, tabs and cards, and extend a screen registered elsewhere.

## Arrange a screen

Tabs form the navigation. Sections become cards, and a field joins one through its `section`. None of this changes where values are stored: only the option key, the tab `value` and the `field_key` do.

```php
<?php

defined('ABSPATH') || exit;

use Voxyframe\Core\Registry;

add_action('voxycure/register', function (Registry $registry): void {
    $registry->register_option_page('brand-settings', [
        'name' => 'Brand settings',
        'page_title' => 'Brand settings',
        'description' => 'Shared by every page.',
        'option_key' => 'brand_settings',
        'tabs' => [
            ['value' => 'header', 'label' => 'Header', 'group' => 'Design', 'icon' => 'header',
                'description' => 'The bar at the top of every page.', 'keywords' => 'navigation top'],
            ['value' => 'forms', 'label' => 'Forms', 'group' => 'Content', 'icon' => 'envelope'],
        ],
        'sections' => [
            ['tab' => 'header', 'id' => 'logo', 'title' => 'Logo', 'icon' => 'image', 'columns' => 2],
            ['tab' => 'header', 'id' => 'access', 'title' => 'Screen reader labels', 'collapsed' => true],
        ],
        'fields' => [
            ['field_key' => 'logo', 'label' => 'Logo', 'type' => 'image', 'tab' => 'header', 'section' => 'logo'],
            ['field_key' => 'logo_width', 'label' => 'Width', 'type' => 'number', 'tab' => 'header', 'section' => 'logo',
                'help' => 'In pixels.', 'min' => 60, 'max' => 320, 'default_value' => 152],
            ['field_key' => 'menu_label', 'label' => 'Main menu', 'type' => 'text', 'tab' => 'header', 'section' => 'access'],
            ['field_key' => 'recipient', 'label' => 'Send enquiries to', 'type' => 'text', 'tab' => 'forms'],
        ],
    ]);
});
```

## Tab settings

| Key | Purpose |
| --- | --- |
| `value`, `label` | Required. Saved values are stored under `value`, so keep it stable. |
| `group` | Heading in the navigation. Tabs with the same group sit together. |
| `icon` | One of the [icon names](#icon-names), or any Dashicons class, such as `dashicons-art`. |
| `description` | One line below the tab title. |
| `keywords` | Extra words for search. |
| `order` | A number. Lower comes first. The default is 10. |

## Section settings

| Key | Purpose |
| --- | --- |
| `tab`, `id`, `title` | Required. A field uses the `id` as its `section`. An unregistered name becomes a card with that title. |
| `description`, `icon`, `keywords`, `order` | The same as for tabs. |
| `columns` | 1, 2 or 3. Long controls such as repeaters and textareas keep the full width. A field `width` in percent overrides it. |
| `collapsed` | Makes the card foldable. `true` starts closed and `false` starts open. |
| `conditional_logic` | Shows the card only when the rules match. See [conditional logic](../fields/conditional-logic.md). |

## Icon names

`accessibility`, `archive`, `arrow-up`, `audio`, `bell`, `brush`, `button`, `calendar`, `caution`, `code`, `cog`, `color`, `comment`, `envelope`, `footer`, `gallery`, `gift`, `globe`, `grid`, `header`, `home`, `image`, `key`, `layout`, `link`, `list-view`, `map-marker`, `media`, `megaphone`, `menu`, `mobile`, `navigation`, `not-found`, `page`, `payment`, `pencil`, `people`, `percent`, `plugins`, `post`, `post-list`, `quote`, `receipt`, `robot`, `search`, `share`, `shield`, `shipping`, `star`, `store`, `styles`, `symbol`, `tag`, `tool`, `typography`, `video`.

## Extend a screen from a theme or plugin

Call `extend_option_page()` with the slug of the page. The order of registration does not matter. An entry that already exists is changed, and anything else is added.

```php
<?php

defined('ABSPATH') || exit;

use Voxyframe\Core\Registry;

add_action('voxycure/register', function (Registry $registry): void {
    $registry->extend_option_page('brand-settings', [
        'tabs' => [['value' => 'shop', 'label' => 'Shop', 'group' => 'Content', 'icon' => 'store', 'order' => 5]],
        'sections' => [
            ['tab' => 'shop', 'id' => 'delivery', 'title' => 'Delivery'],
            ['tab' => 'header', 'id' => 'logo', 'description' => 'Use a transparent PNG or SVG.'],
        ],
        'fields' => [
            ['field_key' => 'delivery_text', 'label' => 'Delivery text', 'type' => 'text', 'tab' => 'shop', 'section' => 'delivery'],
        ],
    ]);
});
```

To remove or rearrange entries, use the `voxycure_option_pages` filter, which runs afterwards. A save stores registered fields only, so the saved value of a removed field is lost on the next save.

## Notes and help

Every standard field accepts `help`. Number fields accept `min`, `max` and `step`, which guide the editor and are not enforced when saving. A `note` shows text between settings and stores nothing.

```php
['type' => 'note', 'tab' => 'header', 'section' => 'logo',
    'text' => 'The links come from your menus.',
    'link' => ['text' => 'Edit menus', 'url' => admin_url('nav-menus.php')]],
```

## What editors get

Search looks through labels, help, keywords and saved text. The screen warns before unsaved changes are lost, and Ctrl+S or ⌘S saves. Restore defaults fills in fields that have a `default_value` and waits for Save. The address holds the open tab and section, so `admin.php?page=brand-settings#header/logo` links straight to a card.

---

Previous: [Tabbed option pages](../options/tabs.md) | Next: [Template helpers](../api/helpers.md)
