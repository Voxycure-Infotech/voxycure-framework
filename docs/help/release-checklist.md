[Documentation](../README.md) / Help

# Test, deploy and roll back

Check a project on staging, ship matching PHP and editor assets, and recover safely when definitions change.

## Choose the correct package

| Package | Destination |
| --- | --- |
| Framework plugin ZIP | WordPress Plugins → Add Plugin → Upload Plugin. Keep the folder voxycure-framework. Verify build/admin and build/css exist. |
| Theme ZIP | WordPress Appearance → Themes → Add Theme → Upload Theme. Let it [ask for the plugin](../getting-started/require-plugin.md) and test it on a site without the plugin. |

## Record a baseline

1. Back up the database, uploads, theme and current plugin. Test restoration on a separate site.
2. Record active theme and plugin versions, post types, settings keys, published component IDs and representative URLs.
3. Export raw content for a page containing a repeater, one containing a container block and one using bindings. Compare the new registration list in Tools → Site Health → Info.
4. If names change, review the [migration plan](../core/migration.md) before opening and saving old content.

## Check author and visitor workflows

| Check | Pass condition |
| --- | --- |
| Existing posts | Open a draft copy, change one value and reload. Other fields, hidden values and row order survive. |
| Responsive editor | Test wide canvas, narrow sidebar, keyboard movement and pointer drag. Confirm the block stays in place. |
| Templates | Test empty values, links, missing images, long names, ampersands and quotes. Preview and public markup use the same escaped values. |
| Visibility | Test signed-out visitors, editors and the target role. Recheck the start and end of a scheduled rule in the site time zone. |
| Performance | Compare a page with the block to one without it. Check the frontend Network panel for discovery assets and measure uncached, repeated and invalidated renders. |
| Commerce | On a WooCommerce staging site, verify product editing permissions, catalog visibility, product fields and the storefront after saving. |

## Recover without compounding a failure

Pause editing if blocks become unavailable or settings disappear. Restore the matched plugin, compiled assets and theme. Clear object, page, CDN and browser caches. If content was already rewritten, inspect revisions or restore affected records from the backup. Verify forms and a logged-out page before resuming edits. Reinstalling PHP alone cannot undo database changes.

## Run the source checks

Framework maintainers can run these commands from a source checkout installed in a test WordPress site. The standalone documentation check only needs PHP. The drag test uses Puppeteer with Chrome, a running site and its installed WordPress components. Set CHROME\_PATH for other installations. The agency theme is not required for the synthetic drag fixture.

```shell
npm ci
npm run build
php -d zend.assertions=1 -d assert.exception=1 tests/smoke.php
php tests/wordpress.php
php tests/roadmap.php
php tests/advanced.php
php tests/design.php
php tests/design.php editor
node tests/preview.cjs
node tests/drag.cjs
php tests/docs.php
```

Use a test installation with an administrator and sample published pages. The editor unit test uses a simulated REST transport. The Chrome test uses an iframe and inspector fixture. Neither replaces a staging save and reload in Gutenberg.

---

Previous: [Troubleshooting](../help/troubleshooting.md)
