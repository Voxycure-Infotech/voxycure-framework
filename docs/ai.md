[Documentation](README.md) / For AI assistants

# Guide for AI assistants

Everything a coding assistant needs to write correct Voxycure Framework code: the rules, the full API, the shape of every saved value and one tested example.

## What this plugin is

Voxycure Framework is a WordPress plugin for developers. Blocks, fields, post types, taxonomies and settings pages are registered in PHP, inside a theme or a companion plugin. Editors then fill them in on the normal WordPress screens. There is no admin screen for creating definitions, no JavaScript build step and no custom database table.

- PHP namespace: `Voxyframe\Core`
- Block names: `voxyframe/{id}`
- Public functions: `voxycure_*`
- Registration hook: `voxycure/register`

## Rules

1. Register everything inside the `voxycure/register` action. Do not use `init`, and do not wrap it in `is_admin()`: the frontend and REST requests need the definitions too.
2. Put project code in the theme or a companion plugin. Never edit files inside `plugins/voxycure-framework`, because an update replaces them.
3. Never rename an existing block ID, `field_key`, `option_key`, tab `value` or flexible content layout `name`. Saved content is stored under these names.
4. Use lowercase names. Block IDs use letters, digits and hyphens. Field keys use letters, digits and underscores.
5. Use only the methods, functions, hooks, field types and keys in this documentation. Unknown field keys are ignored without an error.
6. Escape every value when printing it, also in previews: `esc_html()`, `esc_attr()`, `esc_url()`, `wp_get_attachment_image()`. Block values are not sanitized before the template receives them.
7. Print `get_block_wrapper_attributes()` on the outer element of every block.
8. Print nothing when a block has no content.
9. Do not write data, send email or call remote services while rendering. A live preview runs the template many times.
10. Never put passwords, keys or private data in block fields.

## Choose where a value belongs

| The value belongs to | Use | Read it with |
| --- | --- | --- |
| One section on one page | `register_block()` fields | `$attributes['key']` |
| One post, page or custom post | `register_field_group()` | `voxycure_get_field('key', $post_id, $default)` |
| The whole website | `register_option_page()` | `voxycure_get_option('option_key.tab.key', $default)` |
| A WooCommerce product | `register_field_group()` with `'editor' => 'woocommerce'` | `$product->get_meta('key')` |
| A section reused on several pages | The built-in Reusable Component block | Nothing to code |

Without `tabs` on the settings page, read `option_key.key`.

## Complete example

This registers a post type with a field, a settings page and a block that uses them. Create four files in the active theme.

Load the registrations once from `functions.php`:

```php
require_once get_theme_file_path('inc/voxycure.php');
```

`inc/voxycure.php`:

```php
<?php

defined('ABSPATH') || exit;

use Voxyframe\Core\Registry;

add_action('voxycure/register', static function (Registry $registry): void {
    $registry->register_post_type('project', [
        'name' => 'Projects',
        'singular_name' => 'Project',
        'menu_icon' => 'dashicons-portfolio',
        'supports' => ['title', 'editor', 'thumbnail'],
    ]);

    $registry->register_field_group('project-details', [
        'name' => 'Project details',
        'post_types' => ['project'],
        'fields' => [
            ['field_key' => 'client_name', 'label' => 'Client', 'type' => 'text'],
        ],
    ]);

    $registry->register_option_page('studio-settings', [
        'name' => 'Studio settings',
        'option_key' => 'studio_settings',
        'tabs' => [
            ['value' => 'projects', 'label' => 'Projects', 'icon' => 'grid'],
        ],
        'fields' => [
            ['field_key' => 'client_label', 'label' => 'Client label', 'type' => 'text', 'tab' => 'projects', 'default_value' => 'Client'],
        ],
    ]);

    // Registers blocks/{id}/block.php for every folder in blocks.
    $registry->discover_blocks('blocks');
});
```

`blocks/project-list/block.php`. The folder name is the block ID, so this is `voxyframe/project-list`:

```php
<?php

defined('ABSPATH') || exit;

return [
    'label' => 'Project list',
    'description' => 'A list of projects.',
    'icon' => 'portfolio',
    'live_preview' => true,
    'fields' => [
        ['field_key' => 'heading', 'label' => 'Heading', 'type' => 'text', 'default_value' => 'Our work'],
        ['field_key' => 'projects', 'label' => 'Projects', 'type' => 'query', 'max' => 12, 'default_value' => ['limit' => 6]],
        ['field_key' => 'show_link', 'label' => 'Show a link', 'type' => 'toggle'],
        ['field_key' => 'link', 'label' => 'Link', 'type' => 'link_button',
            'conditional_logic' => [['field' => 'show_link', 'operator' => '==', 'value' => true]]],
    ],
];
```

`blocks/project-list/render.php`:

```php
<?php

defined('ABSPATH') || exit;

$projects = voxycure_query_posts($attributes['projects'] ?? [], 'project');
if (!$projects) {
    return;
}

$heading = trim((string) ($attributes['heading'] ?? ''));
$link = !empty($attributes['show_link']) ? (array) ($attributes['link'] ?? []) : [];
$client_label = (string) voxycure_get_option('studio_settings.projects.client_label', 'Client');
?>
<section <?= get_block_wrapper_attributes(['class' => 'project-list']) ?>>
    <?php if ('' !== $heading) : ?>
        <h2><?= esc_html($heading) ?></h2>
    <?php endif; ?>
    <ul>
        <?php foreach ($projects as $project) : ?>
            <?php $client = (string) voxycure_get_field('client_name', $project->ID, ''); ?>
            <li>
                <a href="<?= esc_url(get_permalink($project)) ?>"><?= esc_html(get_the_title($project)) ?></a>
                <?php if ('' !== $client) : ?>
                    <span><?= esc_html(trim("$client_label $client")) ?></span>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
    <?php if (!empty($link['url']) && !empty($link['text'])) : ?>
        <a href="<?= esc_url($link['url']) ?>"><?= esc_html($link['text']) ?></a>
    <?php endif; ?>
</section>
```

Add `style.css` for the editor and the website, `editor.css` for the editor only or `script.js` for the website to the block folder. They load by themselves.

## Require the plugin in a theme

A theme that is given to other people has to ask for the plugin itself, because WordPress ignores the `Requires Plugins` header in themes. Do not write your own installer and do not copy the plugin into the theme.

1. Copy [voxycure-required-plugin.php](examples/voxycure-required-plugin.php) to `inc/voxycure-required-plugin.php` in the theme.
2. Replace `My_Theme` with the namespace and `my-theme` with the text domain of the theme.
3. Set `VERSION` to the oldest plugin version that the theme works with, and `SETTINGS_PAGE` to the slug of its option page or an empty string.
4. Load the file from `functions.php`, outside of any hook.
5. Check `function_exists()` before every `voxycure_*` call in theme files such as `header.php` and `footer.php`. Without the plugin such a call is a fatal error. Block templates and the code inside `voxycure/register` do not need the check.

See [the full guide](getting-started/require-plugin.md).

## Registry methods

Call these on the `$registry` object that the action passes in.

| Method | Purpose |
| --- | --- |
| `register_block($id, $definition)` | A dynamic block. See [block settings](blocks/settings.md). |
| `discover_blocks($directory = 'blocks')` | Register every `{directory}/{id}/block.php` of the active theme. See [modules](core/modules.md). |
| `has_block($id)` | Whether an ID is already registered. |
| `register_field_group($id, $definition)` | Fields on posts. `post_types` defaults to `page`. See [field groups](fields/groups.md). |
| `register_option_page($slug, $definition)` | A settings page. See [option pages](options/registering-pages.md). |
| `extend_option_page($slug, $parts)` | Add or change `tabs`, `sections` and `fields` of a settings page. See [sections](options/layout.md). |
| `register_post_type($slug, $definition)` | A post type. Put other native arguments in `args`. See [post types](content/post-types.md). |
| `register_taxonomy($slug, $definition)` | A taxonomy, with `post_types`. See [taxonomies](content/taxonomies.md). |
| `register_pattern($slug, $definition)`, `register_pattern_category($slug, $label)` | Block patterns. See [patterns](blocks/patterns.md). |
| `register_field_set($id, $fields)`, `field_set($id)` | A reusable list of fields. See [field sets](blocks/field-layout.md). |
| `register_module($id, $callback)`, `modules()` | Group registrations under a name that can be disabled. |
| `register_control($type, $script, $validate)` | A custom field type that starts with `vx_`. See [extensions](fields/extensions.md). |

## Block definition keys

| Key | Value |
| --- | --- |
| `label`, `description`, `category`, `icon`, `keywords` | How the block looks in the inserter. `icon` is a Dashicon name without `dashicons-`. |
| `fields` | List of fields. |
| `template` | Absolute path of the PHP template. A discovered block uses its own `render.php`. |
| `render_callback` | Used instead of the template. Receives `$attributes, $content, $block` and returns HTML. |
| `live_preview` | `true` shows the PHP output in the editor. Not for blocks with `inner_blocks`. |
| `inner_blocks` | `true`, or an array with `allowed_blocks`, `template`, `template_lock`, `orientation`. Print `$content` once. |
| `editor_scope` | Where the block is offered, such as `['post_types' => ['page']]`. |
| `design` | `true` turns on the WordPress color, type, spacing and border controls. |
| `display_rules` | When the block renders: `login`, `roles`, `from`, `until`. |
| `cache_ttl` | Seconds to cache the HTML. Leave it out unless the output is public and slow. |
| `supports`, `parent`, `ancestor`, `uses_context`, `provides_context`, `styles`, `variations`, `example`, `style_handles`, `editor_style_handles`, `view_script_handles` | The native WordPress settings. |

A template receives `$attributes`, `$content`, `$block`, `$block_id` and `$block_title`.

## Field types and saved values

Every field needs `field_key`, `label` and `type`.

| Type | Extra keys | Saved value |
| --- | --- | --- |
| `text`, `textarea`, `email`, `url`, `color` | | string |
| `password` | | string, stored as plain text |
| `date` | | string such as `2026-12-13T00:00:00` |
| `number` | `min`, `max`, `step` | number |
| `range_slider` | `range_config` with `min`, `max`, `step` | number |
| `toggle` | | boolean |
| `checkbox` | | boolean |
| `checkbox` with `options` | `options` | list of strings |
| `select`, `radio` | `options` | string |
| `multi_select` | `options` | list of strings |
| `image` | | `['id' => 42, 'url' => '…']` |
| `gallery` | | list of `['id' => 42, 'url' => '…']` |
| `link_button` | | `['text' => '…', 'url' => '…']` |
| `repeater` | `fields`, `row_label`, `add_label`, `min`, `max` | list of rows, each keyed by child `field_key` |
| `flexible_content` | `layouts` with `name`, `label`, `fields`; `max` | list of rows, each with `layout` and the keys of that layout |
| `relationship` | `source` (`post`, `product`, `term`, `user`), `post_type`, `taxonomy`, `max` | list of IDs, also when `max` is 1 |
| `query` | `taxonomy`, `max` | array with `limit`, `offset`, `orderby`, `order`, `exclude_current`, `terms` |
| `responsive` | `min`, `max`, `step`, `unit` | array with `desktop` and optional `tablet`, `mobile` |
| `note` | `text`, `link` | nothing. Settings pages only |

`options` is always a list of pairs: `[['value' => 'left', 'label' => 'Left']]`. On blocks, `options_callback` can return that list instead.

### Keys for every field

| Key | Purpose |
| --- | --- |
| `default_value` | Starting value, in the shape of the saved value. |
| `help` | Text below the control. |
| `required` | Checked on settings pages only. |
| `conditional_logic` | When the control is visible. A flat list means AND, a list of lists means OR. See [conditions](fields/conditional-logic.md). |
| `width` | Percent from 1 to 100. Blocks and settings pages. |
| `location` | `inspector` moves a block field to the sidebar. |
| `tab`, `tab_label` | Groups block fields. On settings pages `tab` is the `value` of a registered tab. |
| `section` | Settings pages: the `id` of a card. |
| `dynamic_tags`, `binding` | Blocks: insert site or post values. See [tags](blocks/display.md) and [bindings](blocks/bindings.md). |

## Functions

| Function | Returns |
| --- | --- |
| `voxycure_get_field($key, $post_id = null, $default = null)` | A post value. The current post is the default. |
| `voxycure_get_option($path, $default = null)` | A setting, with dots between the levels. |
| `voxycure_query_posts($value, $post_type = 'post', $taxonomy = '', $reuse = false)` | The posts for a `query` value. |
| `voxycure_get_related_posts($ids, $post_type = 'post')` | Published posts for a `relationship` value, in the chosen order. |
| `voxycure_matches_conditions($values, $logic)` | Whether `conditional_logic` rules match, for use in a template. |
| `voxycure_responsive_vars($name, $values, $unit = 'px')` | CSS variables `--{name}-desktop`, `-tablet` and `-mobile` for a `style` attribute. |
| `voxycure_token($type, $slug)` | The CSS variable of a theme preset, or an empty string. |
| `voxycure_design_supports()` | The supports that `'design' => true` turns on. |
| `voxycure_binding($key, $source = 'meta')` | The value for a field's `binding` key. |
| `voxycure_register_blocks($directory = 'blocks')` | Shortcut for `discover_blocks()`. |
| `voxycure_registry()` | The registry. Prefer the one from the action. |

See [template helpers](api/helpers.md) and [hooks and filters](api/hooks.md) for the rest.

## Common mistakes

- **Defaults of settings and post fields are not returned by PHP.** A `default_value` fills the control in the admin. Until somebody saves, `voxycure_get_option()` and `voxycure_get_field()` return the default passed to the function.
- **An empty post value returns the default.** A cleared text and a toggle that is off are both stored as an empty string. Pass `''` or `false` as the default when empty or off must stay so.
- **Do not set a `default_value` on a toggle or number in a field group.** The editor gets `false` or `0` for a post that has no value yet, so the default never shows.
- **A hidden field keeps its value.** `conditional_logic` hides the control only. Check the same condition in the template.
- **Blocks ignore custom defaults for `repeater`, `gallery`, `image` and `link_button`.** They start empty.
- **HTML does not survive in settings and post fields.** Text is stored without tags. Use separate fields instead of asking editors to type HTML.
- **A settings save replaces the whole option.** Removing a field from the definition deletes its saved value at the next save.
- **`relationship` is always a list.** Use `(int) ($value[0] ?? 0)` for a single choice.
- **`required` does not stop a post from being published.** Templates must handle empty values.
- **Cast numbers.** Block and settings values are floats and post values are strings, so use `(int)` or `(float)`.
- **WooCommerce products support simple fields only:** text, textarea, number, range slider, date, color, URL, select, radio, checkbox and toggle.

Do not use ACF functions such as `get_field()` or `the_field()`, and do not write `block.json` files, React edit components, `add_meta_box()` or `register_setting()` for things this plugin registers.

## Check your work

1. Run `php -l` on every changed PHP file.
2. Open a page that uses the block and read the HTML. Administrators see a notice when a template file is missing.
3. Test with every field empty, then with every field filled.
4. Save in the editor, reload and confirm that the values are still there.

If a block does not appear, follow [troubleshooting](help/troubleshooting.md).
