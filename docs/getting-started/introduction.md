[Documentation](../README.md) / Getting started

# Voxycure Framework Developer Resources

A lightweight, code-first toolkit for building WordPress themes with dynamic blocks, structured fields, content types, and settings pages.

## What the framework does

Voxycure provides a single PHP registry and shared editor controls. Your theme or companion plugin owns every definition; WordPress owns every saved value.

- **Define in code:** Reviewable definitions that move with Git and deployments.

- **Store natively:** Block attributes, post meta, and options—no framework tables.

- **Render in PHP:** Use one PHP renderer for the website and optional editor preview.

## Choose a starting point

- Start with the [feature selection guide](../getting-started/choose.md) to decide how to store data.
- Build a complete [sortable services block](../getting-started/services.md) with a preview and conditional links.
- Trace [REST responses](../api/requests.md) or review the [deployment checklist](../help/release-checklist.md).
- To build a page section, try the [Small Hero live preview](../blocks/live-preview.md).
- To let authors arrange headings, text and buttons, build a [container block](../blocks/registering-blocks.md#build-a-section-with-nested-blocks).
- For structured content, follow the [Projects tutorial](../getting-started/first-project.md).
- For site-wide values, register an [option page](../options/registering-pages.md).

## Where data is stored

| Feature | Definition | Saved values |
| --- | --- | --- |
| Blocks | Theme/plugin PHP | Block attributes and any serialized child blocks in `post_content` |
| Reusable Components | Built-in private content type | Native `posts` and `post_content` |
| Document fields | Theme/plugin PHP | Registered post meta |
| Option pages | Theme/plugin PHP | `wp_options` |
| Post types & taxonomies | Theme/plugin PHP | Native WordPress content tables |

## Requirements

- PHP 8.0 or newer
- WordPress 6.0 or newer
- A block theme, classic theme, or companion plugin for registrations

> [!NOTE]
> **No Node.js or asset build required**
> 
> Official Voxycure releases already contain the compiled editor assets. Theme and plugin developers should not edit `build/`, `src/`, or any file inside Voxycure Framework. Put project definitions, PHP templates, and styles in your own theme or companion plugin; plugin updates can replace every Voxycure file.

---

Next: [Choose the right feature](../getting-started/choose.md)
