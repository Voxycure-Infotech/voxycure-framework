[Documentation](../README.md) / API reference

# Hooks and filters

Adjust definitions, native registration arguments, caching policy, and save behavior.

## When filters run

The registry applies definition filters once per request after `voxycure/register`. Return the complete list from each filter. At render time the cache filter receives the TTL, block ID and current attributes.

## Registration hooks

| Hook | Type | Purpose |
| --- | --- | --- |
| `voxycure/register` | Action | Primary definition entry point. |
| `voxycure_register_post_types` | Filter | Filter collected post-type definitions. |
| `voxycure_register_taxonomies` | Filter | Filter taxonomy definitions. |
| `voxycure_blocks` | Filter | Filter dynamic blocks. |
| `voxycure_meta_fields` | Filter | Filter document field groups. |
| `voxycure_option_pages` | Filter | Filter option pages. |

## Module and pattern hooks

| Hook and arguments | Contract |
| --- | --- |
| `voxycure_module_enabled($enabled, $id)` | Return false to skip a named module. Attach before registration. |
| `voxycure/discovery_skipped($slug, $id)` | Action for a duplicate ID, invalid ID or missing renderer. Use during development to identify the conflicting folder. |
| `voxycure_pattern_categories($categories)` | Return the complete category list, including any entries added by other extensions. |
| `voxycure_patterns($patterns)` | Return the complete pattern list. Keep slugs stable and provide serialized block content. |

## Runtime hooks

| Hook | Purpose |
| --- | --- |
| `voxycure_post_type_args` | Modify final native post-type arguments. |
| `voxycure_taxonomy_args` | Modify final native taxonomy arguments. |
| `voxycure_block_cache_ttl` | Set output cache lifetime. |
| `voxycure_block_editor_scope_match` | Override the final inserter-visibility decision for one Voxycure block and editor context. |
| `voxycure_template_roots` | Add a trusted PHP-template root. |
| `voxycure_components_enabled` | Enable or disable the built-in Reusable Components feature. |
| `voxycure_components_post_type_args` | Modify the private Components content-type arguments. |
| `voxycure_component_options` | Filter the editor choices and inspect the published components used to build them. |
| `voxycure_component_max_depth` | Limit nested component calls. The default is 10. |
| `voxycure_component_html` | Filter a rendered component after WordPress processes its block content. |
| `voxycure_options_saved` | Run after a registered option page saves. |

---

Previous: [REST requests and permissions](../api/requests.md) | Next: [Security model](../api/security.md)
