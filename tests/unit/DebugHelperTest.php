<?php
/**
 * Unit tests for Debug_Helper trait.
 *
 * @package CodeSoup\MetaboxSchema\Tests\Unit
 */

declare(strict_types=1);

namespace CodeSoup\MetaboxSchema\Tests\Unit;

use CodeSoup\MetaboxSchema\Debug_HelperProbe;
use PHPUnit\Framework\TestCase;

final class DebugHelperTest extends TestCase
{
    public function test_debug_outputs_when_wp_debug_enabled(): void
    {
        $probe = new Debug_HelperProbe();

        ob_start();
        $probe->emitComment('hello-debug');
        $comment = (string) ob_get_clean();

        self::assertStringContainsString('<!-- hello-debug -->', $comment);

        $probe->emitNotice('notice-me');
        self::assertTrue(true);
    }
}