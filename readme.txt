=== Voxycure Framework ===
Contributors: voxycureinfotech
Tags: block editor, custom fields, custom post types, developer tools, gutenberg blocks
Requires at least: 6.0
Tested up to: 7.2
Stable tag: 3.1.0
Requires PHP: 8.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Build custom Gutenberg blocks, fields, content types, taxonomies, reusable components, and option pages.

== Description ==

Voxycure Framework helps you build flexible, custom WordPress websites.

With Voxycure Framework, you can:

* Create custom Gutenberg blocks.
* Preview PHP-rendered blocks in Gutenberg while editing fields.
* Build nested layouts and enable native WordPress design controls.
* Add custom fields to posts, pages, blocks, and WooCommerce products.
* Search and select related posts, products, users and taxonomy terms.
* Combine, reorder and duplicate structured sections with flexible content fields.
* Organize block fields in tabs and responsive columns, and reuse PHP field sets.
* Drag, duplicate, expand and collapse repeater rows with optional editor limits.
* Bind block content to post meta and explicitly public site settings.
* Register block patterns and inserter categories in PHP.
* Set numeric design values for desktop, tablet and mobile.
* Build listings with result limits, sorting and optional taxonomy filters.
* Combine nested AND and OR rules for field visibility.
* Create custom post types and taxonomies.
* Build custom settings and option pages.
* Create reusable components for use across multiple pages.
* Control where blocks are available in the editor.

[View the documentation](https://github.com/Voxycure-Infotech/voxycure-framework/tree/main/docs)

== Installation ==

1. Download `voxycure-framework.zip` from the [latest release on GitHub](https://github.com/Voxycure-Infotech/voxycure-framework/releases/latest) and upload it in **Plugins > Add Plugin > Upload Plugin**.
2. Activate **Voxycure Framework** from **Plugins → Installed Plugins**.
3. Add your registrations to a theme or companion plugin using the `voxycure/register` action.
4. Follow the [First project tutorial](https://github.com/Voxycure-Infotech/voxycure-framework/blob/main/docs/getting-started/first-project.md) to verify the setup.

There is intentionally no Voxycure builder menu after activation. WordPress displays the native editor screens created by your PHP registrations.

The short **Components** menu is the native content editor for the built-in Reusable Components feature. It is not a definition builder.

== Frequently Asked Questions ==

= Where is the admin builder? =

Version 2.0 is a code-first developer framework and does not provide an admin UI for creating blocks, fields, post types, or taxonomies. Definitions belong in your theme or companion plugin so they can be reviewed, version controlled, tested, and deployed safely.

= Where does `$registry` come from? =

Voxycure passes its registry object to callbacks attached to `voxycure/register`. The callback parameter receives that object automatically:

    add_action('voxycure/register', function ($registry) {
        // Register blocks, fields, post types, taxonomies, or option pages here.
    });

[Read the Registry API guide](https://github.com/Voxycure-Infotech/voxycure-framework/blob/main/docs/core/registry.md)

= How can my theme require this plugin? =

Copy one file into your theme. It shows administrators a notice that installs, updates or activates Voxycure Framework with one click, so your clients only need the theme.

[Read the guide for theme developers](https://github.com/Voxycure-Infotech/voxycure-framework/blob/main/docs/getting-started/require-plugin.md)

= Do I need Node.js, npm, or a build step? =

No. Official releases contain the compiled editor assets. Do not edit files inside Voxycure Framework or run npm commands on a production/client installation. Keep registrations, block templates, and project styles in your own theme or companion plugin because WordPress plugin updates can replace plugin files.

= Where is content saved? =

Block values are saved by WordPress as block attributes in post content. Document fields use registered post meta. Option pages use `wp_options`. Voxycure does not require custom database tables for definitions.

= Does the plugin send site or usage data to Voxycure? =

No. The plugin does not send activation, deactivation, update, site, administrator, or usage information to Voxycure or another tracking service. Activation only schedules a one-time local rewrite-rule refresh.

= Can dynamic block output be cached? =

Yes. Set `cache_ttl` on an individual block registration. Caching is disabled by default, and a value greater than zero enables it for that block.

Only cache public output. Logged-in users, previews and REST requests bypass the shared HTML cache. Reuse across requests requires a persistent object cache.

[Read the output caching guide](https://github.com/Voxycure-Infotech/voxycure-framework/blob/main/docs/blocks/caching.md)

= How can I preview a PHP block while editing? =

Add `'live_preview' => true` alongside the block's `template` or `render_callback`. Select the block and edit its fields in the settings sidebar. Choose **Edit fields** in the toolbar to use the canvas and **Preview** to return. Preview requests render unsaved attributes. Save the page to keep changes.

Existing blocks default to field editing. Blocks with `inner_blocks` keep the nested editor because the WordPress preview endpoint receives only attributes.

= How do I mix different layouts in one field? =

Use the `flexible_content` field type. Supply a `layouts` list with a stable `name`, a `label` and child `fields` for each layout. Set an optional `max` to limit the total number of sections. Each saved row contains a reserved `layout` key and the values of that section. Use the layout name to choose a trusted renderer in PHP.

= How do I select related pages? =

Add a field with `type` set to `relationship`, `source` set to `post` and `post_type` set to `page`. Use `max` to limit selections. The picker saves an ordered array of IDs. Resolve pages with `voxycure_get_related_posts($ids, 'page')`. Other sources include `product`, `term` and `user`. User searches require the list_users capability.

= Can authors add other blocks inside my section? =

Set `inner_blocks` to true or provide an array with `allowed_blocks`, `template`, `template_lock` and `orientation`. Output the rendered children from `$content` in your PHP template. Use `get_block_wrapper_attributes()` on the outer element to apply supported design controls.

= What are Reusable Components? =

Open **Components → Add New**, build a section with WordPress blocks, and publish it. Then insert the **Reusable Component** block on any compatible block-editor screen and select that component. Updating the component updates every placement. Components use native private WordPress posts; they are not sent to Voxycure and do not have public URLs.

[Read the Reusable Components guide](https://github.com/Voxycure-Infotech/voxycure-framework/blob/main/docs/blocks/reusable-components.md)

= Does it work with WooCommerce? =

Yes. Register a product field group with `post_types => ['product']` and `editor => 'woocommerce'`. Voxycure renders supported controls in WooCommerce Product data tabs and saves them through the WooCommerce product object. The documentation also explains HPOS-safe data access and dynamic blocks for Single Product templates.

[Read the WooCommerce guides](https://github.com/Voxycure-Infotech/voxycure-framework/blob/main/docs/integrations/woocommerce.md)

WooCommerce groups skip WordPress REST meta registration by default. Set `show_in_rest` to true on a product field group only when those fields are suitable for REST exposure.

== Privacy ==

Voxycure Framework does not collect telemetry and does not transmit site data to Voxycure. Data entered into registered fields remains in the site's WordPress database using native WordPress storage APIs.

To find new versions, WordPress requests one small file from the plugin's public releases on github.com during its normal update check. The request contains the plugin version, not the address of your site. Updates are downloaded from github.com by WordPress itself. See the [GitHub privacy statement](https://docs.github.com/site-policy/privacy-policies/github-privacy-statement).

Editor previews, relationship searches and settings screens use the site's WordPress REST API. Block bindings require WordPress 6.5 or newer. Set `public_binding` to true only on individual settings intended for public display. The editor receives those values as read-only data.

== Developer Documentation ==

Full documentation, field references, copyable examples, architecture explanations, and WordPress/WooCommerce integration guides are available at:

[https://github.com/Voxycure-Infotech/voxycure-framework/tree/main/docs](https://github.com/Voxycure-Infotech/voxycure-framework/tree/main/docs)

== Changelog ==

= Unreleased =
* Added a ready-made file and a guide for theme developers: a theme can now ask for the plugin and install, update or activate it with one click.
* Added `AGENTS.md`, a guide that helps AI assistants write correct code for the plugin.
* Links to the documentation now open on GitHub.

= 3.1.0 =

* New versions now come from GitHub and appear on the normal WordPress Plugins and Updates screens, with automatic updates. Sites on an older version need this release uploaded once.
* Added `help` text to every standard field and `min`, `max` and `step` to number fields.
* New option page screen: side navigation with groups and icons, search through labels, help and saved text, a card for each section, unsaved changes, Discard, Restore defaults and Ctrl+S.
* Added `sections` to option pages with title, description, icon, columns, conditions and folding. Tabs accept `group`, `icon`, `description` and `keywords`.
* Added `$registry->extend_option_page()`, so a theme, child theme or plugin can add or change tabs, sections and fields on any option page. Use `order` to position them.
* Added the `note` field for text and links between settings, `width` for fields on option pages and inside repeater rows, and custom controls on option pages.
* Option page tabs now sit at the side. Set `tab_alignment` to `horizontal` to keep them on top.
* Fixed option pages overwriting saved values with empty ones after the settings failed to load.
* Fixed option pages where two tabs use the same field key. Each tab now keeps its own value.

= 3.0.0-rc.2 =

* Fixed repeater dragging in Gutenberg with pointer capture, animated card movement, a drop placeholder and Escape cancellation.
* Added mouse, touch and reduced-motion browser checks and a documented Studio Services example.

= 3.0.0-rc.1 =

* Added theme modules, directory discovery, conditional assets and a file-based migration preview.
* Added native design supports, theme presets, dynamic tags and role, login and schedule display rules.
* Added a chainable PHP field builder, custom text controls, Site Health diagnostics and request profiling.
* Added field layouts, sortable repeaters, bindings, patterns, responsive fields, query controls and nested conditions.
* Existing code-first registrations remain supported. The migration tool does not convert legacy builder tables.

= 2.0.0 =

* Rebuilt Voxycure as a code-first developer framework.
* Added a central hook-based registry for blocks, fields, content types, taxonomies, and option pages.
* Restored Reusable Components with private native storage, a dynamic selector block, and circular-reference protection.
* Removed the legacy definition builder, custom definition tables, tracking code, and retired WooCommerce product-editor beta integration.
* Added type-aware field sanitization and explicit REST schemas for complex metadata.
* Added secure native option-page saving with allow-listed fields and capability checks.
* Added opt-in dynamic block output caching.
* Added block-editor visibility scopes for post types, exact content, templates, and editor contexts.
* Added registry-defined WooCommerce product fields with native Product data tab rendering and CRUD saving.
* Improved editor asset loading so assets run only on relevant WordPress screens.
* Added complete standalone developer documentation.

== Upgrade Notice ==

= 2.0.0 =

Version 2.0 is a breaking, code-first rewrite. Legacy admin-builder definitions are not supported. Define your blocks, fields, post types, taxonomies, and option pages in a theme or companion plugin before upgrading.
