[Documentation](../README.md) / Core concepts

# Upgrade and migration tools

Test a code-first theme on the 3.0 release candidate and preview changes to exported Gutenberg content.

## Upgrade without renaming

Back up the site, theme and plugin before testing on staging. Replace plugin files and compiled assets together. Keep existing IDs, child keys, layouts and field types. The new modules are opt-in. Verify role-specific views, saved repeaters, editor and frontend before clearing caches. Existing code-first themes need no conversion when keys remain stable.

## Prepare a mapping

Export the raw post\_content of one post as post.html and create map.json. Use exact namespaced IDs. The tool walks nested blocks and renames top-level attributes. It rejects collisions and chains. It does not convert builder tables, post meta, options, bindings, inner HTML or repeater child keys.

```json
{"voxyframe/old":{"to":"voxyframe/studio-note","keys":{"title":"heading"}}}
```

## Preview and export

Run from the active plugin directory in a standard WordPress installation. Keep exported content outside the public web root. The first command lists proposed changes. The second creates a new output file and refuses to overwrite an existing file.

```shell
php includes/migrate.php post.html map.json
php includes/migrate.php post.html map.json updated.html
```

Review a diff because WordPress can normalize comment formatting. Test the output in a draft and confirm the target block is registered. Keep the source for rollback. The CLI does not update posts. PHP integrations can call `\Voxyframe\Core\Migration::plan($content, $map)` to receive changes and content.

---

Previous: [Theme modules and block discovery](../core/modules.md) | Next: [Post types](../content/post-types.md)
