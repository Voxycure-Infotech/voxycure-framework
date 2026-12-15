# Voxycure Framework documentation

Build WordPress blocks with live PHP previews, nested content and design controls. Learn about fields, post types, taxonomies, options and WooCommerce.

## For AI assistants

- [Guide for AI assistants](ai.md): The rules, the full API, the shape of every saved value and one tested example.

## Getting started

- [Introduction](getting-started/introduction.md): A lightweight, code-first toolkit for building WordPress themes with dynamic blocks, structured fields, content types, and settings pages.
- [Choose a feature](getting-started/choose.md): Decide who owns a value, how often it changes and where editors should change it.
- [Build a services block](getting-started/services.md): Create a working companion plugin with a PHP preview, a repeatable service list and an optional link on each row.
- [Installation](getting-started/installation.md): Install the framework and place project definitions in code that loads after the plugin.
- [First project](getting-started/first-project.md): Register a post type, attach structured fields, and read the saved values in a theme template.
- [Require the plugin in your theme](getting-started/require-plugin.md): Add one file to your theme that installs, updates or activates the plugin with one click, so clients only need the theme.
- [Architecture](getting-started/architecture.md): Understand when definitions load, when WordPress registers them, and how content is persisted.

## Core concepts

- [Registry API](core/registry.md): The registry is the public entry point for every framework definition.
- [Modules and discovery](core/modules.md): Organize theme registrations into named modules. Load each block’s assets only where its output appears.
- [Upgrade and migration](core/migration.md): Test a code-first theme on the 3.0 release candidate and preview changes to exported Gutenberg content.

## Content types

- [Post types](content/post-types.md): Register editor-ready content types using familiar WordPress arguments.
- [Taxonomies](content/taxonomies.md): A beginner-friendly, complete theme example that registers Project types and displays assigned terms.

## Dynamic blocks

- [Registering blocks](blocks/registering-blocks.md): Build a complete Hero block in a theme: registration, fields, secure PHP rendering, CSS, editor use, and saving.
- [Live block preview](blocks/live-preview.md): Render a PHP template as authors type. Try the Small Hero example or enable preview on an existing block.
- [Block settings](blocks/settings.md): Choose a rendering mode, configure WordPress design tools, load assets and populate dynamic choices.
- [Global design tokens](blocks/design.md): Use the active WordPress theme’s presets for consistent block styles.
- [Dynamic tags and visibility](blocks/display.md): Insert public values in block fields and choose when a PHP block renders.
- [Field tabs and columns](blocks/field-layout.md): Organize top-level block fields in the canvas and sidebar while keeping the same saved attribute keys.
- [Dynamic bindings](blocks/bindings.md): Connect block content to a document field or an explicitly public site setting. Reuse one value across multiple placements.
- [Block patterns](blocks/patterns.md): Register reusable starting layouts in the WordPress pattern inserter using PHP.
- [Reusable Components](blocks/reusable-components.md): Build a section once with WordPress blocks and place its published content on multiple pages through one dynamic selector block.
- [PHP templates](blocks/templates.md): Render attributes safely while keeping markup in your theme.
- [Attributes & saving](blocks/attributes.md): Block field values are serialized by WordPress into the block comment stored in post content.
- [Output caching](blocks/caching.md): Opt in to WordPress object-cache storage for expensive, context-stable dynamic output.

## Field reference

- [Overview](fields/overview.md): Choose a control, define its value shape and display it in a block, document or option page.
- [Document field groups](fields/groups.md): Attach registered fields to posts, pages, products, or your own REST-enabled post types.
- [Field builder and React](fields/extensions.md): Compose ordinary PHP definitions and pair a custom string field with a React control and validator.
- [Drag and drop rows](fields/row-editor.md): Use drag and drop, touch or keyboard controls to change row order without changing the surrounding Gutenberg block.
- [Advanced conditions](fields/conditional-logic.md): Combine nested AND and OR groups and use the same conditions in your PHP templates.
- [Text](fields/text.md): A single-line value for titles, labels, IDs, and short content.
- [Relationship](fields/relationship.md): Search for posts, pages, WooCommerce products, users or taxonomy terms. Keep the selected IDs in a chosen order.
- [Flexible content](fields/flexible-content.md): Let authors build an ordered list of sections from different PHP-defined layouts. Each section has its own fields and can be duplicated or moved.
- [Responsive controls](fields/responsive.md): Edit numeric values independently for desktop, tablet and mobile, with inheritance between sizes.
- [Query builder](fields/query.md): Let editors choose how many posts to show, how to sort them and which terms to include in a listing.
- [URL](fields/url.md): A web address entered through a URL control.
- [Email](fields/email.md): An email input for public contact details.
- [Password input](fields/password.md): A masked text control. Masking only changes the appearance of the input.
- [Textarea](fields/textarea.md): Multi-line plain text such as summaries, notes, or addresses.
- [Number](fields/number.md): A numeric value stored through the REST API as a number.
- [Range slider](fields/range-slider.md): A visual numeric range control with an optional minimum, maximum, and step.
- [Toggle](fields/toggle.md): A true/false switch for feature flags and display decisions.
- [Checkbox](fields/checkbox.md): A single checkbox stores a boolean. Supplying options turns it into a multiple-choice checkbox group.
- [Radio](fields/radio.md): A single value selected from a short, visible list of choices.
- [Select](fields/select.md): A compact single-choice dropdown.
- [Multi select](fields/multi-select.md): A token-based control for choosing more than one value.
- [Date](fields/date.md): A calendar date value for events, deadlines, or publishing context.
- [Color](fields/color.md): A color picker that stores a CSS color value.
- [Image](fields/image.md): A Media Library selection stored as an object containing an attachment ID and URL.
- [Gallery](fields/gallery.md): An ordered list of Media Library images.
- [Link button](fields/link-button.md): A paired button label and destination URL.
- [Repeater](fields/repeater.md): A repeatable list of rows with a defined child-field schema.

## Options

- [Option pages](options/registering-pages.md): Create settings screens from PHP while saving only explicitly registered and sanitized fields.
- [Tabs & nested values](options/tabs.md): Group larger settings screens into predictable nested arrays.
- [Sections & navigation](options/layout.md): Arrange a settings screen in groups, tabs and cards, and extend a screen registered elsewhere.

## API reference

- [Template helpers](api/helpers.md): Read native WordPress values with defaults and nested option paths.
- [REST and permissions](api/requests.md): Trace settings, relationship searches, previews and post saves in the browser Network panel.
- [Hooks & filters](api/hooks.md): Adjust definitions, native registration arguments, caching policy, and save behavior.
- [Security model](api/security.md): Understand the trust boundaries and the responsibilities that remain in theme templates.

## Integrations

- [WordPress](integrations/wordpress.md): Use Voxycure for concise theme features while following current WordPress block and REST conventions.
- [Product editor & blocks](integrations/woocommerce-product-editor.md): Add fields to WooCommerce Product data and build a dynamic block for the Single Product template.
- [WooCommerce](integrations/woocommerce.md): Keep commerce extensions HPOS-safe and use the supported Blocks extension surfaces.

## Help

- [Troubleshooting](help/troubleshooting.md): Common registration, editor, persistence, template, and caching problems.
- [Test and deploy](help/release-checklist.md): Check a project on staging, ship matching PHP and editor assets, and recover safely when definitions change.
