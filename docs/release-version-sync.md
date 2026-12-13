# Release version sync

When shipping a new release, update **all** of the following to the same version string (e.g. `1.3.1`):

| Location | Field |
|----------|--------|
| `composer.json` | `"version"` |
| `CHANGELOG.md` | `## [x.y.z]` heading and date |

WordPress compatibility for development (PHPCS and README on `develop`):

| Location | Fields |
|----------|--------|
| `phpcs.xml` | `minimum_supported_wp_version` |
| `README.md` | **Requirements** section |

`Media_Field` uses an optional `METABOX_SCHEMA_VERSION` constant when a consumer defines it for asset cache busting, then falls back to `composer.json` `version`, then `1.0.0`.

**Tested up to (documentation):** when noting WordPress compatibility in README, use the latest stable WordPress **major.minor** branch (e.g. `7.1` when core is at 7.1.3), not the patch version. Check [wordpress.org/download/releases](https://wordpress.org/download/releases/).

After changes on `develop`, promote the slim runtime tree to `master` (library sources, consumer README/CHANGELOG, assets, and `composer.json` only) and tag on `master`.