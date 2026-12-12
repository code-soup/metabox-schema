<?php
/**
 * Unit tests for String_Formatter.
 *
 * @package CodeSoup\MetaboxSchema\Tests\Unit
 */

declare(strict_types=1);

namespace CodeSoup\MetaboxSchema\Tests\Unit;

use CodeSoup\MetaboxSchema\String_Formatter;
use PHPUnit\Framework\TestCase;

final class StringFormatterTest extends TestCase
{
    public function test_format_field_name_replaces_separators_and_ucfirst(): void
    {
        self::assertSame('Field name', String_Formatter::format_field_name('field_name'));
        self::assertSame('Field name', String_Formatter::format_field_name('field-name'));
    }

    public function test_to_id_format_converts_underscores_to_dashes(): void
    {
        self::assertSame('field-name', String_Formatter::to_id_format('field_name'));
    }

    public function test_to_attribute_format_converts_dashes_to_underscores(): void
    {
        self::assertSame('field_name', String_Formatter::to_attribute_format('field-name'));
    }
}