<?php
/**
 * PHPUnit bootstrap for CodeSoup Metabox Schema.
 *
 * @package CodeSoup\MetaboxSchema\Tests
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    define('ABSPATH', dirname(__DIR__) . '/');
}

if (! defined('WP_DEBUG')) {
    define('WP_DEBUG', false);
}

require dirname(__DIR__) . '/tests/support/wp-function-stubs.php';
require dirname(__DIR__) . '/vendor/autoload.php';
require dirname(__DIR__) . '/tests/unit/Debug_HelperProbe.php';
require dirname(__DIR__) . '/tests/support/FieldTestCase.php';
require dirname(__DIR__) . '/tests/support/Throwing_Field.php';
require dirname(__DIR__) . '/tests/support/Failing_Renderer.php';