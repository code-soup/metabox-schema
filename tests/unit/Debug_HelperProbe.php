<?php
/**
 * Test double exposing Debug_Helper methods.
 *
 * @package CodeSoup\MetaboxSchema\Tests\Unit
 */

declare(strict_types=1);

namespace CodeSoup\MetaboxSchema;

final class Debug_HelperProbe
{
    use Debug_Helper;

    public function emitComment(string $message): void
    {
        $this->maybe_output_debug_comment($message);
    }

    public function emitNotice(string $message): void
    {
        $this->maybe_trigger_error($message, E_USER_NOTICE);
    }
}