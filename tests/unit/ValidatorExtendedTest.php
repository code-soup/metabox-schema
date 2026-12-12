<?php
/**
 * Extended Validator coverage tests.
 *
 * @package CodeSoup\MetaboxSchema\Tests\Unit
 */

declare(strict_types=1);

namespace CodeSoup\MetaboxSchema\Tests\Unit;

use CodeSoup\MetaboxSchema\String_Formatter;
use CodeSoup\MetaboxSchema\Validator;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class ValidatorExtendedTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        wp_test_reset_hooks();
    }

    public function test_build_field_context_uses_formatted_label_when_missing(): void
    {
        $validator = new Validator();
        $schema    = array(
            'my_field' => array(
                'type' => 'text',
            ),
        );

        $result = $validator->validate(array('my_field' => 'ok'), $schema);
        self::assertSame('ok', $result['my_field']);
        self::assertSame('My field', String_Formatter::format_field_name('my_field'));
    }

    public function test_sanitize_by_type_covers_numeric_email_url_textarea_and_arrays(): void
    {
        $validator = new Validator();
        $schema    = array(
            'qty_int' => array('type' => 'number'),
            'qty_flt' => array('type' => 'number'),
            'bad_num' => array('type' => 'number'),
            'mail'    => array('type' => 'email'),
            'site'    => array('type' => 'url'),
            'notes'   => array('type' => 'textarea'),
            'tags'    => array('type' => 'custom'),
            'scalar'  => array('type' => 'custom'),
        );

        add_filter(
            'codesoup_metabox_schema_sanitize_default',
            static function ($filtered, $value, $type) {
                if ('custom' === $type && is_scalar($value)) {
                    return 'filtered-' . $value;
                }
                return $filtered;
            },
            10,
            3
        );

        $result = $validator->validate(
            array(
                'qty_int' => '10',
                'qty_flt' => '10.5',
                'bad_num' => 'not-a-number',
                'mail'    => 'user@example.com',
                'site'    => 'https://example.com',
                'notes'   => " line ",
                'tags'    => array(' a ', 'b'),
                'scalar'  => ' raw ',
            ),
            $schema
        );

        self::assertSame(10, $result['qty_int']);
        self::assertSame(10.5, $result['qty_flt']);
        self::assertSame('not-a-number', $result['bad_num']);
        self::assertSame('user@example.com', $result['mail']);
        self::assertSame('https://example.com', $result['site']);
        self::assertSame('line', $result['notes']);
        self::assertSame(array('a', 'b'), $result['tags']);
        self::assertSame('filtered- raw ', $result['scalar']);
    }

    public function test_custom_sanitize_callable_and_array_callbacks(): void
    {
        $validator = new Validator();
        $schema    = array(
            'one' => array(
                'type'     => 'text',
                'sanitize' => static fn (string $value): string => strtoupper($value),
            ),
            'two' => array(
                'type'     => 'text',
                'sanitize' => array(
                    static fn (string $value): string => trim($value),
                    static fn (string $value): string => strtolower($value),
                ),
            ),
        );

        $result = $validator->validate(
            array(
                'one' => 'abc',
                'two' => '  ABC  ',
            ),
            $schema
        );

        self::assertSame('ABC', $result['one']);
        self::assertSame('abc', $result['two']);
    }

    public function test_sanitize_callbacks_throw_runtime_exception(): void
    {
        $validator = new Validator();
        $schema    = array(
            'fail' => array(
                'type'     => 'text',
                'sanitize' => static function (): void {
                    throw new \Exception('sanitize failed');
                },
            ),
        );

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Custom sanitize callback failed');
        $validator->validate(array('fail' => 'x'), $schema);
    }

    public function test_required_after_sanitize_empty_and_optional_empty_array(): void
    {
        $validator = new Validator();
        $schema    = array(
            'required_trim' => array(
                'type'       => 'text',
                'validation' => array('required' => true),
            ),
            'optional_list' => array(
                'type' => 'checkbox_group',
            ),
        );

        $result = $validator->validate(
            array(
                'required_trim' => '   ',
                'optional_list' => array(),
            ),
            $schema
        );

        self::assertTrue($validator->has_errors());
        self::assertArrayHasKey('required_trim', $validator->get_errors());
        self::assertSame('', $result['optional_list']);
    }

    public function test_min_max_validation_for_number_text_and_checkbox_group(): void
    {
        $validator = new Validator();
        $schema    = array(
            'qty' => array(
                'type'       => 'number',
                'label'      => 'Qty',
                'validation' => array(
                    'min' => 2,
                    'max' => 5,
                ),
            ),
            'code' => array(
                'type'       => 'text',
                'label'      => 'Code',
                'validation' => array(
                    'min' => 3,
                    'max' => 5,
                ),
            ),
            'choices' => array(
                'type'    => 'checkbox_group',
                'label'   => 'Choices',
                'options' => array('a' => 'A', 'b' => 'B', 'c' => 'C'),
                'validation' => array(
                    'min' => 2,
                    'max' => 2,
                ),
            ),
        );

        $result = $validator->validate(
            array(
                'qty'     => 1,
                'code'    => 'ab',
                'choices' => array('a'),
            ),
            $schema
        );

        self::assertArrayHasKey('qty', $validator->get_errors());
        self::assertArrayHasKey('code', $validator->get_errors());
        self::assertArrayHasKey('choices', $validator->get_errors());

        $validator2 = new Validator();
        $result2    = $validator2->validate(
            array(
                'qty'     => 6,
                'code'    => 'toolong',
                'choices' => array('a', 'b', 'c'),
            ),
            $schema
        );

        self::assertTrue($validator2->has_errors());
        self::assertIsArray($result2);
    }

    public function test_min_max_invalid_types_throw_invalid_argument(): void
    {
        $validator = new Validator();
        $schema    = array(
            'qty' => array(
                'type'       => 'number',
                'label'      => 'Qty',
                'validation' => array('min' => '2'),
            ),
        );

        $this->expectException(InvalidArgumentException::class);
        $validator->validate(array('qty' => 3), $schema);
    }

    public function test_pattern_pcre_error_and_mismatch(): void
    {
        $validator = new Validator();
        $schema    = array(
            'bad_pattern' => array(
                'type'       => 'text',
                'label'      => 'Bad',
                'validation' => array('pattern' => '/(?P<unclosed'),
            ),
            'code' => array(
                'type'       => 'text',
                'label'      => 'Code',
                'errors'     => array('pattern' => 'Custom pattern error'),
                'validation' => array('pattern' => '/^[A-Z]+$/'),
            ),
        );

        $validator->validate(array('bad_pattern' => 'x', 'code' => 'abc'), $schema);
        self::assertStringContainsString('PCRE error', $validator->get_errors()['bad_pattern']);

        $validator2 = new Validator();
        $validator2->validate(array('code' => 'abc'), $schema);
        self::assertSame('Custom pattern error', $validator2->get_errors()['code']);
    }

    public function test_format_email_url_and_date_validation(): void
    {
        $validator = new Validator();
        $schema    = array(
            'mail' => array(
                'type'       => 'text',
                'validation' => array('format' => 'email'),
            ),
            'site' => array(
                'type'       => 'text',
                'validation' => array('format' => 'url'),
            ),
            'day' => array(
                'type'       => 'text',
                'validation' => array(
                    'format'      => 'date',
                    'date_format' => 'Y-m-d',
                ),
            ),
            'unknown' => array(
                'type'       => 'text',
                'validation' => array('format' => 'custom'),
            ),
        );

        $validator->validate(
            array(
                'mail'    => 'not-an-email',
                'site'    => 'ftp://example.com',
                'day'     => '2020-13-40',
                'unknown' => 'ok',
            ),
            $schema
        );

        self::assertTrue($validator->has_errors());
        self::assertArrayHasKey('mail', $validator->get_errors());
        self::assertArrayHasKey('site', $validator->get_errors());
        self::assertArrayHasKey('day', $validator->get_errors());

        $validator2 = new Validator();
        $validator2->validate(
            array(
                'mail' => '',
                'site' => '',
                'day'  => '2020-01-15',
            ),
            $schema
        );
        self::assertFalse($validator2->has_errors());

        $validator3 = new Validator();
        $validator3->validate(array('day' => '2020-02-30'), $schema);
        self::assertArrayHasKey('day', $validator3->get_errors());
    }

    public function test_select_radio_and_checkbox_group_option_validation(): void
    {
        $validator = new Validator();
        $schema    = array(
            'color' => array(
                'type'    => 'select',
                'options' => array(
                    'Group' => array(
                        'red' => 'Red',
                    ),
                    'blue' => 'Blue',
                ),
            ),
            'size' => array(
                'type'    => 'radio',
                'options' => array('s' => 'S', 'm' => 'M'),
            ),
            'tags' => array(
                'type'    => 'checkbox_group',
                'options' => array('a' => 'A', 'b' => 'B'),
            ),
        );

        $validator->validate(
            array(
                'color' => 'red',
                'size'  => 'xl',
                'tags'  => 'not-array',
            ),
            $schema
        );
        self::assertTrue($validator->has_errors());
        self::assertArrayHasKey('size', $validator->get_errors());
        self::assertArrayHasKey('tags', $validator->get_errors());

        $validator2 = new Validator();
        $validator2->validate(
            array(
                'color' => 'green',
                'size'  => 's',
                'tags'  => array('a', 'z'),
            ),
            $schema
        );
        self::assertTrue($validator2->has_errors());
    }

    public function test_custom_validate_callback_messages(): void
    {
        $validator = new Validator();
        $schema    = array(
            'a' => array(
                'type'       => 'text',
                'label'      => 'Field A',
                'validation' => array(
                    'validate' => static fn (): string => 'Nope',
                ),
            ),
            'b' => array(
                'type'       => 'text',
                'label'      => 'Field B',
                'validation' => array(
                    'validate' => static fn (): bool => false,
                ),
            ),
            'c' => array(
                'type'       => 'text',
                'label'      => 'Field C',
                'validation' => array(
                    'validate' => static fn (): bool => true,
                ),
            ),
        );

        $validator->validate(array('a' => '1', 'b' => '2', 'c' => '3'), $schema);
        self::assertSame('Nope', $validator->get_errors()['a']);
        self::assertSame('Field B is invalid', $validator->get_errors()['b']);
        self::assertArrayNotHasKey('c', $validator->get_errors());
    }

    public function test_custom_errors_for_required_rule(): void
    {
        $validator = new Validator();
        $schema    = array(
            'sku' => array(
                'type'       => 'text',
                'errors'     => array('required' => 'SKU is mandatory'),
                'validation' => array('required' => true),
            ),
        );

        $validator->validate(array(), $schema);
        self::assertSame('SKU is mandatory', $validator->get_errors()['sku']);
    }

    public function test_non_required_empty_value_keeps_default(): void
    {
        $validator = new Validator();
        $schema    = array(
            'title' => array(
                'type'    => 'text',
                'default' => 'fallback',
            ),
        );

        $result = $validator->validate(array('title' => ''), $schema);
        self::assertSame('fallback', $result['title']);
        self::assertFalse($validator->has_errors());
    }
}