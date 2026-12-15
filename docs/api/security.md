[Documentation](../README.md) / API reference

# Security model

Understand the trust boundaries and the responsibilities that remain in theme templates.

## Input protection

- Option writes are allow-listed by page and field.
- Post meta uses type-specific sanitizers and REST schemas.
- Post writes require permission for the exact post.
- Option pages require their configured capability.
- Template paths must resolve to approved PHP files.

## Protect preview output

Block attributes come from editable post content. Escape them on every render, including the preview. Use the same checks in a callback and a template. Editor scope, conditional visibility and a disabled preview do not restrict access to data. Avoid putting credentials or private data in block attributes, inspector options or REST-visible meta.

## Output escaping is your responsibility

Sanitizing stored data does not replace context-aware output escaping. Escape at the last possible moment in PHP templates.

```php
<a href="<?= esc_url($url) ?>" data-label="<?= esc_attr($label) ?>">
    <?= esc_html($label) ?>
</a>
```

## Caching security

Cached HTML can cross user requests when persistent object caching is enabled. Never cache output containing nonces, private data, account state, or cart/session content.

## Privacy and outbound requests

Voxycure Framework contains no telemetry client and sends no activation, deactivation, update, usage, site URL, content, field, block, or option data to Voxycure. Plugin activation only creates a short-lived local transient so WordPress can refresh rewrite rules once.

> [!NOTE]
> **Local WordPress processing**
> 
> “PHP-rendered” and “registered with WordPress using PHP” refer to code running on the customer’s own hosting server. They do not mean the Voxycure website or a remote API.

---

Previous: [Hooks and filters](../api/hooks.md) | Next: [Modern WordPress development](../integrations/wordpress.md)
