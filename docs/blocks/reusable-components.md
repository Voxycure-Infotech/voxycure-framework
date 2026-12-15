[Documentation](../README.md) / Dynamic blocks

# Reusable Components

Build a section once with WordPress blocks and place its published content on multiple pages through one dynamic selector block.

## What a Reusable Component is

A Reusable Component is a private WordPress content item made from normal blocks. Voxycure provides the content type and the **Reusable Component** dynamic block; developers do not register either one. Editors build the component once and select it wherever the same section is needed.

> [!NOTE]
> **Short admin menu**
> 
> The feature is named **Reusable Components**, but its WordPress admin menu is deliberately shortened to **Components** so it stays on one line. This is a content editor, not the removed definition builder.

## 1. Create and publish a component

1. In WordPress admin, open **Components → Add New**.
2. Enter a clear title, such as **Global delivery notice**. The title is used in the selector.
3. Build the section with Paragraph, Group, Columns, Image, or your registered Voxycure blocks.
4. Click **Publish**. Draft components are intentionally unavailable on the frontend.

No theme file is required for this step. WordPress stores the title and block markup in its native posts table.

## 2. Insert it on a page or post type

1. Edit a page, post, product, or another block-editor content type.
2. Open the **+** inserter and search for **Reusable Component**.
3. Insert the block, then choose the published component from its **Component** field.
4. Click **Update** or **Publish**.

The containing page saves only the selected component ID in its block attributes. On the frontend, the customer’s WordPress installation reads that local component and runs its content through the normal `the_content` pipeline.

## 3. Update every placement

Open **Components**, edit the shared component, and click **Update**. Every page that selects it displays the new published block content on its next render. You do not need to edit each page.

## Storage and safety

| Concern | Behavior |
| --- | --- |
| Storage | Native private post type `voxy-components`; no framework table and no remote service. |
| Public URLs and REST | Public component URLs are disabled. REST source is limited to authenticated users who can edit posts. |
| Publication | Only published components without a password appear in the picker and render publicly. Reload the editor after publishing a new component. |
| Recursion | Self-references and circular nesting are stopped before they can loop indefinitely. |
| Output | Nested WordPress blocks render through `the_content`; custom block templates must still escape their own output. |
| Caching | No separate component HTML cache is enabled, so an update appears immediately. WordPress may still use its normal object cache. |

## Developer controls

The feature works without theme code. Use these filters only when a project needs a deliberate override.

```php
// Disable the built-in feature completely.
add_filter('voxycure_components_enabled', '__return_false');

// Adjust the private post type arguments.
add_filter('voxycure_components_post_type_args', function (array $args): array {
    $args['menu_position'] = 58;
    return $args;
});

// Filter rendered HTML for one component.
add_filter('voxycure_component_html', function (string $html, WP_Post $component): string {
    return '<div class="site-component">' . $html . '</div>';
}, 10, 2);
```

> [!WARNING]
> **Keep components private**
> 
> Do not set `publicly_queryable` to `true` unless the project intentionally needs separate component URLs and you have designed their template, canonical URLs, and indexing policy.

## Reusable Components and WordPress patterns

Use a Voxycure Reusable Component when a private content item should be selected by title and rendered dynamically wherever it is placed. Use a WordPress pattern for an editor layout users copy and then edit independently. WordPress also supports synced patterns for core-managed synchronized content.

[Official WordPress patterns documentation](https://wordpress.org/documentation/article/site-editor-patterns/) · [Core block reference](https://developer.wordpress.org/block-editor/reference-guides/core-blocks/)

## If a component is missing

- Confirm the component is published, not a draft or in Trash.
- Save or refresh the page editor after publishing a new component so the selector reloads.
- Confirm Voxycure Framework is active and search the inserter for **Reusable Component**.
- If the frontend is empty, check that the component still exists and review the WordPress debug log for an error in a nested custom block.

---

Previous: [Block patterns](../blocks/patterns.md) | Next: [PHP block templates](../blocks/templates.md)
