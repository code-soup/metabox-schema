<?php
/**
 * Targeted Validator tests for remaining uncovered branches.
 *
 * @package CodeSoup\MetaboxSchema\Tests\Unit
 */

declare(strict_types=1);

namespace CodeSoup\MetaboxSchema\Tests\Unit;

use CodeSoup\MetaboxSchema\Validator;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class ValidatorCoverageGapsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        wp_test_reset_hooks();
    }

    public function test_apply_sanitize_callbacks_skips_invalid_and_throws_on_failure(): void
    {
        $validator = new Validator();
        $schema    = array(
            'skip' => array(
                'type'     => 'text',
                'sanitize' => array(
                    'not-callable',
                    static fn (string $value): string => 'ok-' . $value,
                ),
            ),
            'boom' => array(
                'type'     => 'text',
                'sanitize' => array(
                    static function (): void {
                        throw new \Exception('cb fail');
                    },
                ),
            ),
        );

        $result = $validator->validate(array('skip' => 'x'), $schema);
        self::assertSame('ok-x', $result['skip']);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Sanitize callback failed');
        $validator->validate(array('boom' => 'x'), $schema);
    }

    public function test_max_rule_invalid_type_and_valid_success_paths(): void
    {
        $validator = new Validator();
        $invalid   = array(
            'qty' => array(
                'type'       => 'number',
                'label'      => 'Qty',
                'validation' => array('max' => '5'),
            ),
        );

        $this->expectException(InvalidArgumentException::class);
        $validator->validate(array('qty' => 1), $invalid);

        $valid = new Validator();
        $ok    = $valid->validate(
            array(
                'email_ok' => 'user@example.com',
                'url_ok'   => 'https://example.com',
                'date_ok'  => '2020-01-01',
                'qty_ok'   => 3,
                'text_ok'  => 'abcd',
                'choice_ok'=> array('a', 'b'),
                'empty_fmt'=> '',
                'spaces'   => '   ',
            ),
            array(
                'email_ok' => array(
                    'type'       => 'text',
                    'validation' => array('format' => 'email'),
                ),
                'url_ok' => array(
                    'type'       => 'text',
                    'validation' => array('format' => 'url'),
                ),
                'date_ok' => array(
                    'type'       => 'text',
                    'validation' => array('format' => 'date'),
                ),
                'qty_ok' => array(
                    'type'       => 'number',
                    'validation' => array('max' => 5, 'min' => 1),
                ),
                'text_ok' => array(
                    'type'       => 'text',
                    'validation' => array('max' => 10, 'min' => 1, 'pattern' => '/^[a-z]+$/'),
                ),
                'choice_ok' => array(
                    'type'    => 'checkbox_group',
                    'options' => array('a' => 'A', 'b' => 'B', 'c' => 'C'),
                    'validation' => array('max' => 2, 'min' => 1),
                ),
                'empty_fmt' => array(
                    'type'       => 'text',
                    'validation' => array('format' => 'email'),
                ),
                'spaces' => array(
                    'type'       => 'text',
                    'validation' => array('format' => 'email'),
                ),
            )
        );

        self::assertFalse($valid->has_errors());
        self::assertSame('user@example.com', $ok['email_ok']);
    }
}