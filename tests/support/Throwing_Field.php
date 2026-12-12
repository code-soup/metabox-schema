<?php
/**
 * Field that throws during render for Renderer error handling tests.
 *
 * @package CodeSoup\MetaboxSchema\Tests\Support
 */

declare(strict_types=1);

namespace CodeSoup\MetaboxSchema\Tests\Support;

use CodeSoup\MetaboxSchema\Fields\Input_Field;

final class Throwing_Field extends Input_Field
{
    public function render(): void
    {
        throw new \RuntimeException('boom');
    }
}