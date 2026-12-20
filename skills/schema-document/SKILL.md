---
name: schema-document
description: Normalize persisted entity documents (JSON, imports) with Schema::defaults and Schema::normalize. Use when hydrating CPT entities, merging stored data with patches, or building default documents outside admin POST validation.
license: MIT
location: includes/core/class-schema.php
metadata:
    author: code-soup
    version: "1.4"
    package: codesoup/metabox-schema
---

# Schema document normalization

Use when the **same** metabox field schema defines both admin forms and a **stored document** (for example JSON in `post_content`).

## When to use

- New post / empty document — `Schema::defaults( $schema )`
- Load from database or API — `Schema::normalize( $decoded, $schema )`
- Partial update — `Schema::normalize( array_merge( $stored, $patch ), $schema )`

## API

- `Schema::defaults( array $schema, ?Validator $validator = null ): array`
- `Schema::normalize( array $data, array $schema, ?Validator $validator = null ): array`

Both delegate to `Validator::validate()`. Display-only types (`html`, `label`, `help`) are not included in the returned document.

## Related

- **validator** skill — POST save, error messages, validation rules
- **schema-definition** skill — field arrays and defaults