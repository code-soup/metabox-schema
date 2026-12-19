# Demo: Blades styling with metabox-schema

This folder shows how to style [codesoup/metabox-schema](https://github.com/code-soup/metabox-schema) admin forms with [@sveti/blades](https://github.com/open-sveti/blades) (Pico-compatible CSS) and [codesoup/options](https://github.com/code-soup/options) options pages.

![Field gallery with Blades CSS](screenshot.png)

## 1. Install npm + Composer packages

```bash
npm install @sveti/blades
composer require codesoup/metabox-schema codesoup/options
```

## 2. Webpack: ship Blades conditional CSS

Import the conditional build (rules are scoped to `.pico`):

```css
/* src/styles/admin-blades.css */
@import "@sveti/blades/css/pico.conditional.css";
```

Add that file **first** in your admin webpack entry, before plugin SCSS:

```js
entry: {
  "admin-common": [
    "./styles/admin-blades.css",
    "./styles/admin.scss",
  ],
},
```

Run `npm run build` (or your dev build). Webpack typically emits:

| File | Role |
|------|------|
| `dist/styles/vendor-libs.css` | Blades/Pico base (`@scope (.pico)`) |
| `dist/styles/admin-common.css` | Plugin overrides (e.g. `.pico-admin` density) |
| `demo/blades/admin-forms.css` | metabox-schema field layout fixes (single checkbox + help, color input, wp-editor isolation) |

**Enqueue vendor + admin CSS, then `admin-forms.css`** on your options admin screen (see `blades_demo_enqueue_assets()`). The Pico scope only applies inside an element with class `pico`.

`admin-forms.css` targets single checkboxes where the renderer outputs **label → input → help**. Pico’s `input + small` rule pulls help text up with a negative margin; the `:has(> input[type=checkbox])` rules in this file restore block layout under `.pico-admin`.

## 3. Wrap rendered fields

```html
<div class="pico pico-admin" data-theme="light">
  <!-- Renderer::render_fields() output -->
</div>
```

Use `pico-admin` (or your own BEM block) for plugin-specific SCSS variables and layout tweaks layered on top of Blades.

## 4. codesoup/options page

See `register-options-gallery.php` and `metabox-template.php` for a top-level **Blades** menu that renders `gallery-schema.php` through `Renderer`.

Hook asset loading with `admin_enqueue_scripts` and match the page slug `codesoup-options-{manager_key}` (see `blades_demo_enqueue_assets()` in the register file).

## 5. Schema

`gallery-schema.php` lists common built-in field types (text, email, select, checkbox group, media, etc.). Copy or extend it in your plugin.

## Screenshot

`screenshot.png` is a wp-admin capture of the gallery with Blades CSS applied (`.pico` + `vendor-libs.css` + `admin-common.css`).