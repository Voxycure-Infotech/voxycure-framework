[Documentation](../README.md) / Help

# Troubleshooting

Common registration, editor, persistence, template, and caching problems.

## Definition does not appear

- Confirm the plugin is active.
- Register on `voxycure/register`, not after `init`.
- Use a unique sanitized slug or block ID.
- Ensure the target post type exists and `show_in_rest` is enabled.

## Fatal error when the plugin is off

A theme template calls a `voxycure_*` function while the plugin is missing or inactive. Check `function_exists()` first and let your theme [ask for the plugin](../getting-started/require-plugin.md).

## Field does not save

- Confirm `field_key` is present and stable.
- Check the browser REST response for schema errors.
- Verify the current user can edit that post or manage that option page.
- For option tabs, ensure the field `tab` matches a tab `value`.

## Block template warning

- Use an absolute path such as `get_theme_file_path()`.
- The file must exist, end in `.php`, and be under an approved root.
- Do not pass a public URL as the template path.

## Live preview does not refresh

Check the [preview checklist](../blocks/live-preview.md#if-preview-is-missing). Confirm the plugin PHP and compiled editor scripts came from the same build. A nested block always uses the child editor.

## Repeater drag and drop fails

Use the dotted handle inside a row. If the old editor is still loaded, save other changes, reload the editor and confirm the plugin build matches the PHP version. See [reordering checks](../fields/row-editor.md#diagnose-a-missing-move).

## A conditional field breaks the editor

A flat list requires all conditions. Use explicit relation and rules for nested groups. Compare the definition to the [AND and OR example](../fields/overview.md#combine-rules-with-and-and-or). Check that the controlling field key exists in the same editing context.

## New URLs return 404

Deactivate and reactivate the plugin once, or visit Settings → Permalinks. Never flush rewrite rules on every request.

---

Previous: [WooCommerce](../integrations/woocommerce.md) | Next: [Test, deploy and roll back](../help/release-checklist.md)
