<?php
/**
 * Thin E2E scaffold: documents full WP test-lib setup; runs a smoke assertion offline.
 *
 * @package CodeSoup\MetaboxSchema\Tests\E2E
 */

declare(strict_types=1);

namespace CodeSoup\MetaboxSchema\Tests\E2E;

use PHPUnit\Framework\TestCase;

/**
 * Replace this suite with wordpress-develop test library bootstrap when WP E2E is wired.
 *
 * @see tests/e2e/README.md
 */
final class WpIntegrationScaffoldTest extends TestCase
{
    public function test_e2e_scaffold_is_present(): void
    {
        self::assertFileExists(dirname(__DIR__) . '/e2e/README.md');
        self::assertTrue(class_exists(\CodeSoup\MetaboxSchema\Validator::class));
    }
}