<?php
/**
 * Unit tests for Validator.
 *
 * @package CodeSoup\MetaboxSchema\Tests\Unit
 */

declare(strict_types=1);

namespace CodeSoup\MetaboxSchema\Tests\Unit;

use CodeSoup\MetaboxSchema\Validator;
use PHPUnit\Framework\TestCase;

final class ValidatorTest extends TestCase
{
    public function test_validate_happy_path_sanitizes_text_and_number(): void
    {
        $validator = new Validator();
        $schema    = array(
            'title' => array(
                'type'  => 'text',
                'label' => 'Title',
            ),
            'qty'   => array(
                'type' => 'number',
            ),
        );

        $result = $validator->validate(
            array(
                'title' => '  Hello World  ',
                'qty'   => '42',
            ),
            $schema
        );

        self::assertSame('Hello World', $result['title']);
        self::assertSame(42, $result['qty']);
        self::assertFalse($validator->has_errors());
        self::assertSame(array(), $validator->get_errors());
    }

    public function test_validate_required_field_empty_records_error_and_default(): void
    {
        $validator = new Validator();
        $schema    = array(
            'sku' => array(
                'type'       => 'text',
                'label'      => 'SKU',
                'default'    => 'N/A',
                'validation' => array(
                    'required' => true,
                ),
            ),
        );

        $result = $validator->validate(array(), $schema);

        self::assertSame('N/A', $result['sku']);
        self::assertTrue($validator->has_errors());
        self::assertArrayHasKey('sku', $validator->get_errors());
        self::assertStringContainsString('required', strtolower($validator->get_errors()['sku']));
    }

    public function test_validate_pattern_rejects_invalid_value(): void
    {
        $validator = new Validator();
        $schema    = array(
            'code' => array(
                'type'       => 'text',
                'label'      => 'Code',
                'default'    => '',
                'validation' => array(
                    'pattern' => '/^[A-Z]+$/',
                ),
            ),
        );

        $result = $validator->validate(
            array('code' => 'abc123'),
            $schema
        );

        self::assertSame('', $result['code']);
        self::assertTrue($validator->has_errors());
        self::assertArrayHasKey('code', $validator->get_errors());
    }

    public function test_validate_skips_decorative_field_types(): void
    {
        $validator = new Validator();
        $schema    = array(
            'notice' => array(
                'type' => 'help',
            ),
            'title'  => array(
                'type' => 'text',
            ),
        );

        $result = $validator->validate(
            array(
                'notice' => 'ignored',
                'title'  => 'ok',
            ),
            $schema
        );

        self::assertArrayNotHasKey('notice', $result);
        self::assertSame('ok', $result['title']);
    }
}