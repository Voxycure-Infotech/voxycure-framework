[Documentation](../README.md) / Getting started

# Architecture and lifecycle

Understand when definitions load, when WordPress registers them, and how content is persisted.

## Request lifecycle

1. **Plugin bootstrap**Core services and optional integration hooks load.
2. **`voxycure/register`**Your definitions are collected once per request.
3. **WordPress `init`**Content types, blocks, and post meta are registered.
4. **Editor or frontend**Only the relevant adapter, assets, and definitions run for that screen.

## Performance model

Definitions remain in memory for the request. There are no definition-table queries. Component choices and block field callbacks load when the block editor opens. Uncached blocks skip cache key generation. Live preview uses the WordPress block renderer and bypasses shared HTML caching.

---

Previous: [Require the plugin in your theme](../getting-started/require-plugin.md) | Next: [Registry API](../core/registry.md)
