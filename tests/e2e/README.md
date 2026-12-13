# E2E / WordPress integration scaffold

Full browser or `wp-admin` E2E is out of scope for the default Composer test run. This folder holds a thin PHPUnit smoke test and documents how to run manual or CI-backed WordPress integration checks.

## Manual smoke script

From the repository root (with Composer dependencies installed):

```bash
php tests/e2e/manual-wp-smoke.php
```

The script loads the package autoloader and exercises `Validator` against a small schema. It does not boot WordPress.

## Optional: WordPress test library

To run inside `wordpress-develop` / `wp-phpunit`:

1. Clone [WordPress develop](https://github.com/WordPress/wordpress-develop) and install its test dependencies.
2. Point `WP_TESTS_DIR` at the checkout’s `tests/phpunit` tree.
3. Load this package from your test plugin’s `bootstrap.php` via `vendor/autoload.php` (Composer dependency or path repository).
4. Move or duplicate cases from `tests/integration/` into the WP test suite as needed.

Until that wiring exists, `composer test` runs unit + integration stubs + this scaffold via PHPUnit.