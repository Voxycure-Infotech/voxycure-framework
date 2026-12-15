[Documentation](../README.md) / Getting started

# Choose the right feature

Decide who owns a value, how often it changes and where editors should change it.

## Where should the value live?

| Requirement | Use | What happens when edited |
| --- | --- | --- |
| Different text in every hero | [Block attributes](../blocks/live-preview.md) | Only the selected instance changes. Duplicating the block copies its values. |
| One subtitle shared by several blocks on a page | [Document fields](../fields/groups.md) | Save once on that page. Read its meta using the correct post ID, especially in query loops. |
| A contact email for the whole site | [Option page](../options/registering-pages.md) | Templates read the saved option. Use a public binding only for a value intended for everyone. |
| A complete banner edited in one place | [Reusable Component](../blocks/reusable-components.md) | The selector stores a reference. Future renders use the published source. |
| A layout editors can insert and customize | [Pattern](../blocks/patterns.md) | Inserted blocks are independent. Editing the PHP pattern affects future insertions. |
| Projects with their own URLs and categories | [Post type](../content/post-types.md) and [taxonomy](../content/taxonomies.md) | Each project has its own post ID, status and metadata. |

## How should editors arrange content?

| Choose | When to use it | Example |
| --- | --- | --- |
| [Repeater](../fields/repeater.md) | Every row uses the same fields. Row order matters. | A capability list with a name, icon and optional link. |
| [Flexible content](../fields/flexible-content.md) | Editors choose among specific row layouts declared in PHP. | A quote, then an image section, then another quote. |
| [Inner blocks](../blocks/registering-blocks.md#build-a-section-with-nested-blocks) | Editors need independent WordPress blocks with their own toolbars. | A container that allows headings and paragraphs. |
| [Relationship](../fields/relationship.md) | An editor hand-picks existing items and their order. | Three featured projects. |
| [Query](../fields/query.md) | The result should update as matching posts are published. | The latest three projects in a category. |
| [Field set](../blocks/field-layout.md) | Developers want to reuse declarations across several blocks. | Shared title and subtitle definitions, with separate saved values. |

## Which visibility setting applies?

Use [editor\_scope](../blocks/settings.md) to control where authors can insert a block. Use [conditional\_logic](../fields/conditional-logic.md) to reveal an input based on a sibling value. Use [display\_rules](../blocks/display.md) to decide whether the server returns HTML. Enforce permissions separately when retrieving restricted data.

## Start a project

1. Choose a theme for presentation-specific code or a companion plugin for definitions that should survive a theme switch.
2. Reserve a prefix for block IDs, field keys and options. Keep those identifiers stable even if the customer renames a label.
3. Build the [Studio Services example](../getting-started/services.md) and save a draft.
4. Check the published output, then follow the [release checklist](../help/release-checklist.md) before deployment.

---

Previous: [Voxycure Framework Developer Resources](../getting-started/introduction.md) | Next: [Build a sortable services block](../getting-started/services.md)
