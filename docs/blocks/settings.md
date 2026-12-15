[Documentation](../README.md) / Dynamic blocks

# Block registration options

Choose a rendering mode, configure WordPress design tools, load assets and populate dynamic choices.

## Registration and rendering

Call `$registry->register_block($id, $definition)` on `voxycure/register`. Use a lowercase, hyphenated ID such as `feature-card`. WordPress registers it as `voxyframe/feature-card`.

| Definition keys | How to use them |
| --- | --- |
| `label`, `description`, `category`, `icon`, `keywords` | Describe the block in the inserter. Category defaults to design. Use a Dashicon slug or trusted developer-supplied SVG. |
| `fields` | A list of [field definitions](../fields/overview.md). Each key becomes a block attribute. |
| `template` | Absolute path to a trusted PHP file. It receives `$attributes`, `$content` and `$block`. |
| `render_callback` | A callable takes precedence over the template. Accept the same three arguments and return an HTML string. |
| `live_preview` | Defaults to false. Enable [live rendering](../blocks/live-preview.md) for a field-based block. |
| `inner_blocks` | Use true or a settings array with `allowed_blocks`, `template`, `template_lock` and `orientation`. Render `$content` once. See the [Callout example](../blocks/registering-blocks.md#build-a-section-with-nested-blocks). |
| `cache_ttl` | Seconds of shared HTML caching. Defaults to zero. Read the [cache rules](../blocks/caching.md) first. |

## Native WordPress settings

| Option | Effect |
| --- | --- |
| `supports` | Enable design tools allowed by WordPress and the theme. Use `get_block_wrapper_attributes()` on the outer element. |
| `styles`, `variations`, `example` | Supply style choices, preset configurations and inserter sample data. An example is separate from live editor rendering. |
| `editor_scope` | Limit the inserter by post type, post ID, editor context or template. See [scope examples](../blocks/registering-blocks.md#choose-where-the-block-appears). |
| `parent`, `ancestor` | List full block names for direct parents or any ancestor. |
| `uses_context`, `provides_context` | Request context keys or map namespaced keys to attributes for descendants. Read values from `$block->context`. |
| `style_handles`, `editor_style_handles`, `view_script_handles` | Supply arrays of registered WordPress handles for shared styles, editor styles or frontend scripts. Loading depends on WordPress and the active theme. |

Native settings depend on the installed editor version. See [WordPress block supports](https://developer.wordpress.org/block-editor/reference-guides/block-api/block-supports/).

## Load choices when the editor opens

Place this definition in a block field list. The callback replaces static `options` when the editor loads. It runs for registered blocks even before insertion. Keep queries bounded and return only choices the editor can see.

```php
[
    'field_key' => 'featured_page',
    'label' => 'Featured page',
    'type' => 'select',
    'options_callback' => static function (): array {
        $choices = [['value' => '', 'label' => 'Choose a page']];
        foreach (get_posts([
            'post_type' => 'page',
            'post_status' => 'publish',
            'posts_per_page' => 25,
            'orderby' => 'title',
            'order' => 'ASC',
            'has_password' => false,
            'no_found_rows' => true,
        ]) as $page) {
            $choices[] = ['value' => (string) $page->ID, 'label' => $page->post_title];
        }
        return $choices;
    },
]
```

Only the selected value is saved. Check the referenced post and its visibility again when rendering. Reload the editor to refresh the list.

---

Previous: [Live block preview in Gutenberg](../blocks/live-preview.md) | Next: [Design tokens and native controls](../blocks/design.md)
