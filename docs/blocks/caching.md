[Documentation](../README.md) / Dynamic blocks

# Block output caching

Opt in to WordPress object-cache storage for expensive, context-stable dynamic output.

## Enable per block

Register this from the theme file loaded by `functions.php`. A TTL of 300 caches matching output for five minutes.

```php
<?php

defined('ABSPATH') || exit;

use Voxyframe\Core\Registry;

add_action('voxycure/register', function (Registry $registry): void {
    $registry->register_block('project-grid', [
        'label' => 'Project grid',
        'template' => get_theme_file_path('blocks/project-grid.php'),
        'cache_ttl' => 300,
        'fields' => [],
    ]);
});
```

## Cache key inputs

The key includes block ID, attributes, rendered children, block context, post ID, queried object ID and locale. Logged-in users, previews and REST requests bypass the cache. Only cache public output that stays the same for these inputs. A persistent object cache is required for reuse between requests.

## Inspect performance

Open Tools → Site Health → Info → Voxycure Framework for registration counts. On a test installation set `define("VOXYCURE_PROFILE", true);` in wp-config.php. Read `\Voxyframe\Core\Cache::profile()` after rendering to see up to 500 entries per request with block ID, cache status, milliseconds and SQL query count. Nested measurements include child calls made inside the renderer. Nothing is printed automatically.

## Refresh cached results

Post and term cache changes, post metadata changes, registered settings, theme switches and upgrades refresh cache keys. Call `\Voxyframe\Core\Cache::invalidate()` after changing other dependencies. Top-level queries, relationships, resolved binding definitions, dynamic tag fields and display rules bypass block HTML caching.

To share the IDs of identical public queries within one request use `voxycure_query_posts($settings, "page", "", true)`. Only opt in for context-stable listings. Products, logged-in users, previews and REST requests skip this optimization.

## Central cache policy

```php
add_filter('voxycure_block_cache_ttl', function (int $ttl, string $blockId): int {
    return 'project-grid' === $blockId ? HOUR_IN_SECONDS : $ttl;
}, 10, 2);
```

> [!WARNING]
> **Avoid personalized output**
> 
> Do not cache blocks containing user-specific, nonce, cart, session, or capability-dependent markup.

---

Previous: [Attributes and persistence](../blocks/attributes.md) | Next: [Field reference](../fields/overview.md)
