<?php
/**
 * Unit tests for Value_Resolver trait behavior.
 *
 * @package CodeSoup\MetaboxSchema\Tests\Unit
 */

declare(strict_types=1);

namespace CodeSoup\MetaboxSchema\Tests\Unit;

use CodeSoup\MetaboxSchema\Tests\Support\FieldTestCase;
use CodeSoup\MetaboxSchema\Validator;
use RuntimeException;

final class ValueResolverTest extends FieldTestCase
{
    public function test_validator_resolve_default_executes_callable(): void
    {
        $validator = new Validator();
        $schema    = array(
            'title' => array(
                'type'    => 'text',
                'default' => static fn (): string => 'from-callable',
            ),
        );

        $result = $validator->validate(array(), $schema);

        self::assertSame('from-callable', $result['title']);
    }

    public function test_field_resolves_entity_method_and_callable_value(): void
    {
        $entity = new class () {
            public function resolved_title(): string
            {
                return 'entity-value';
            }
        };

        $field = \CodeSoup\MetaboxSchema\Field_Factory::create(
            'title',
            $this->fieldConfig(
                array(
                    'type'  => 'text',
                    'value' => 'resolved_title',
                    'entity' => $entity,
                )
            ),
            $entity,
            'demo'
        );

        self::assertSame('entity-value', $field->get_value());

        $callableField = \CodeSoup\MetaboxSchema\Field_Factory::create(
            'subtitle',
            $this->fieldConfig(
                array(
                    'type'  => 'text',
                    'value' => static fn (): string => 'callable-value',
                )
            ),
            null,
            'demo'
        );

        self::assertSame('callable-value', $callableField->get_value());
    }

    public function test_resolve_callable_failure_wraps_runtime_exception(): void
    {
        $validator = new Validator();
        $schema    = array(
            'title' => array(
                'type'    => 'text',
                'default' => static function (): void {
                    throw new \Exception('boom');
                },
            ),
        );

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Callable resolution failed');
        $validator->validate(array(), $schema);
    }
}