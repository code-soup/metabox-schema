<?php
/**
 * Unit tests for Config_Sanitizer.
 *
 * @package CodeSoup\MetaboxSchema\Tests\Unit
 */

declare(strict_types=1);

namespace CodeSoup\MetaboxSchema\Tests\Unit;

use CodeSoup\MetaboxSchema\Config_Sanitizer;
use CodeSoup\MetaboxSchema\Constants;
use PHPUnit\Framework\TestCase;

final class ConfigSanitizerTest extends TestCase
{
    public function test_sanitize_applies_rules_and_nested_handlers(): void
    {
        $sanitizer = new Config_Sanitizer();
        $raw       = array(
            'name'           => 'MY_Field',
            'type'           => 'TEXT',
            'label'          => '  Hello  ',
            'form_prefix'    => 'PREFIX',
            'rows'           => '7',
            'required_class' => 'class<script>',
            'wrapper'        => 'invalid-tag',
            'wrapper_class'  => array('one', 'two!!'),
            'help_position'  => 'middle',
            'options'        => array(
                'Group' => array(
                    'a' => '  Alpha  ',
                ),
                'flat' => '  Flat  ',
            ),
            'attributes'     => array(
                'data-foo' => '  bar  ',
                'nested'   => array('skip'),
            ),
            'extra'          => 'kept',
        );

        $result = $sanitizer->sanitize($raw);

        self::assertSame('my_field', $result['name']);
        self::assertSame('text', $result['type']);
        self::assertSame('Hello', $result['label']);
        self::assertSame('prefix', $result['form_prefix']);
        self::assertSame(7, $result['rows']);
        self::assertSame(Constants::DEFAULT_WRAPPER, $result['wrapper']);
        self::assertSame('one two', $result['wrapper_class']);
        self::assertSame(Constants::DEFAULT_HELP_POSITION, $result['help_position']);
        self::assertSame('Alpha', $result['options']['Group']['a']);
        self::assertSame('Flat', $result['options']['flat']);
        self::assertArrayHasKey('data-foo', $result['attributes']);
        self::assertArrayNotHasKey('nested', $result['attributes']);
        self::assertSame('kept', $result['extra']);
    }

    public function test_sanitize_wrapper_class_string_and_invalid_type(): void
    {
        $sanitizer = new Config_Sanitizer();

        $fromString = $sanitizer->sanitize(
            array(
                'wrapper_class' => 'foo bar!!',
            )
        );
        self::assertSame('foo bar', $fromString['wrapper_class']);

        $invalid = $sanitizer->sanitize(
            array(
                'wrapper_class' => 123,
            )
        );
        self::assertArrayNotHasKey('wrapper_class', $invalid);
    }
}