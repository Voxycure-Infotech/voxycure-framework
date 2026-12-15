[Documentation](../README.md) / Options

# Tabbed option pages

Group larger settings screens into predictable nested arrays.

## Define tabs and assignments

```php
'tabs' => [
    ['value' => 'branding', 'label' => 'Branding'],
    ['value' => 'social', 'label' => 'Social profiles'],
],
'fields' => [
    ['field_key' => 'logo_text', 'label' => 'Logo text', 'type' => 'text', 'tab' => 'branding'],
    ['field_key' => 'linkedin', 'label' => 'LinkedIn URL', 'type' => 'text', 'tab' => 'social'],
],
```

## Field keys and tabs

Each tab keeps its own values, so a header tab and a footer tab can both have a `logo` field. Inside one tab every key must be unique. Conditions read the value from their own tab first. Set each field tab to a registered tab value. Fields without a tab use `settings`.

## Arrange a large screen

See [sections and navigation](../options/layout.md) to add groups, icons, cards and columns.

## Saved option shape

```php
[
    'branding' => ['logo_text' => 'Voxycure'],
    'social' => ['linkedin' => 'https://linkedin.com/company/example'],
]
```

## Read a nested value

```php
$linkedin = voxycure_get_option('theme_settings.social.linkedin');
```

---

Previous: [Option pages](../options/registering-pages.md) | Next: [Sections and navigation](../options/layout.md)
