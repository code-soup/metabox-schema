<?php
/**
 * Invokes Validator protected helpers for branch coverage.
 *
 * @package CodeSoup\MetaboxSchema\Tests\Unit
 */

declare(strict_types=1);

namespace CodeSoup\MetaboxSchema\Tests\Unit;

use CodeSoup\MetaboxSchema\Validator;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

final class ValidatorProtectedMethodsTest extends TestCase
{
    public function test_protected_validators_return_true_for_valid_input(): void
    {
        $validator = new Validator();
        $ref       = new ReflectionClass($validator);

        $format = $ref->getMethod('validate_format');
        $format->setAccessible(true);
        self::assertTrue($format->invoke($validator, '', 'email', 'Label', array()));

        $email = $ref->getMethod('validate_email_format');
        $email->setAccessible(true);
        self::assertTrue($email->invoke($validator, 'user@example.com', 'Email', array()));

        $url = $ref->getMethod('validate_url_format');
        $url->setAccessible(true);
        self::assertTrue($url->invoke($validator, 'https://example.com', 'URL', array()));

        $max = $ref->getMethod('validate_max');
        $max->setAccessible(true);
        self::assertTrue($max->invoke($validator, 'abc', 5, 'text', 'Code', array()));

        $pattern = $ref->getMethod('validate_pattern');
        $pattern->setAccessible(true);
        self::assertTrue($pattern->invoke($validator, 'ABC', '/^[A-Z]+$/', 'Code', array()));

        $group = $ref->getMethod('validate_checkbox_group_options');
        $group->setAccessible(true);
        self::assertTrue(
            $group->invoke(
                $validator,
                array('a', 'b'),
                array('a' => 'A', 'b' => 'B'),
                'Choices',
                array()
            )
        );

        $date = $ref->getMethod('validate_date_format');
        $date->setAccessible(true);
        self::assertIsString(
            $date->invoke($validator, 'not-a-date', 'Day', array(), 'Y-m-d')
        );
        self::assertIsString(
            $date->invoke($validator, '2020-02-30', 'Day', array(), 'Y-m-d')
        );
    }
}