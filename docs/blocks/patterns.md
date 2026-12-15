[Documentation](../README.md) / Dynamic blocks

# Block patterns

Register reusable starting layouts in the WordPress pattern inserter using PHP.

## Register a category and pattern

Put this in your theme registration file. Copy block markup from the WordPress code editor to preserve valid HTML and block comments.

```php
<?php

defined('ABSPATH') || exit;

use Voxyframe\Core\Registry;

add_action('voxycure/register', function (Registry $registry): void {
    $registry->register_pattern_category('studio', 'Studio');
    $registry->register_pattern('studio-welcome', [
        'title' => 'Studio welcome',
        'description' => 'An introduction for a new landing page.',
        'categories' => ['studio'],
        'keywords' => ['intro', 'welcome'],
        'postTypes' => ['page'],
        'content' => '<!-- wp:heading --><h2 class="wp-block-heading">Welcome</h2><!-- /wp:heading -->'
            . '<!-- wp:paragraph --><p>Introduce your work here.</p><!-- /wp:paragraph -->',
    ]);
});
```

## Insert and customize

Open a page, then choose **Block inserter → Patterns → Studio**. Insert Studio welcome and edit its blocks. Changing the registered pattern later affects new insertions. For content that changes in every placement, use [Reusable Components](../blocks/reusable-components.md) or [bindings](../blocks/bindings.md).

## Names and supported settings

Pass a short slug without a namespace. The example registers `voxyframe/studio-welcome`. Use unique category slugs. Supply `title` and a nonempty serialized `content` string. Optional settings include `description`, `categories`, `keywords`, `viewportWidth`, `blockTypes`, `postTypes`, `templateTypes` and `inserter`. See the [WordPress patterns reference](https://developer.wordpress.org/block-editor/reference-guides/block-api/block-patterns/).

## Test the pattern

Insert Studio welcome twice in a draft. Change the first heading, save and reload. The second heading should keep its original text. To add a dynamic listing, see the [query builder](../fields/query.md), [responsive controls](../fields/responsive.md) and [conditional rules](../fields/conditional-logic.md).

---

Previous: [Dynamic block bindings](../blocks/bindings.md) | Next: [Reusable Components](../blocks/reusable-components.md)
