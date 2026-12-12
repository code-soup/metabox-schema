<?php
/**
 * Unit tests for Field_Factory.
 *
 * @package CodeSoup\MetaboxSchema\Tests\Unit
 */

declare(strict_types=1);

namespace CodeSoup\MetaboxSchema\Tests\Unit;

use CodeSoup\MetaboxSchema\Field_Factory;
use CodeSoup\MetaboxSchema\Fields\Checkbox_Field;
use CodeSoup\MetaboxSchema\Fields\Input_Field;
use CodeSoup\MetaboxSchema\Fields\Media_Field;
use CodeSoup\MetaboxSchema\Tests\Support\FieldTestCase;
use InvalidArgumentException;

final class FieldFactoryTest extends FieldTestCase
{
    public function test_get_supported_types_and_is_supported(): void
    {
        $types = Field_Factory::get_supported_types();
        self::assertContains('text', $types);
        self::assertTrue(Field_Factory::is_supported('media'));
        self::assertFalse(Field_Factory::is_supported('not_a_type'));
    }

    /**
     * @dataProvider supportedTypeProvider
     */
    public function test_create_builds_each_supported_type(string $type, string $expectedClass): void
    {
        if (Media_Field::class === $expectedClass) {
            $this->resetMediaFieldStatics();
        }

        $field = Field_Factory::create(
            'demo_field',
            $this->fieldConfig(array('type' => $type)),
            null,
            'demo'
        );

        self::assertInstanceOf($expectedClass, $field);
    }

    /**
     * @return array<string, array{0: string, 1: class-string}>
     */
    public static function supportedTypeProvider(): array
    {
        return array(
            'checkbox'       => array('checkbox', Checkbox_Field::class),
            'checkbox_group' => array('checkbox_group', \CodeSoup\MetaboxSchema\Fields\Checkbox_Group_Field::class),
            'color'          => array('color', Input_Field::class),
            'date'           => array('date', Input_Field::class),
            'email'          => array('email', Input_Field::class),
            'help'           => array('help', \CodeSoup\MetaboxSchema\Fields\Help_Field::class),
            'html'           => array('html', \CodeSoup\MetaboxSchema\Fields\HTML_Field::class),
            'label'          => array('label', \CodeSoup\MetaboxSchema\Fields\Label_Field::class),
            'media'          => array('media', Media_Field::class),
            'number'         => array('number', Input_Field::class),
            'password'       => array('password', Input_Field::class),
            'radio'          => array('radio', \CodeSoup\MetaboxSchema\Fields\Radio_Field::class),
            'range'          => array('range', Input_Field::class),
            'select'         => array('select', \CodeSoup\MetaboxSchema\Fields\Select_Field::class),
            'tel'            => array('tel', Input_Field::class),
            'text'           => array('text', Input_Field::class),
            'textarea'       => array('textarea', \CodeSoup\MetaboxSchema\Fields\Textarea_Field::class),
            'url'            => array('url', Input_Field::class),
            'wp_editor'      => array('wp_editor', \CodeSoup\MetaboxSchema\Fields\WP_Editor_Field::class),
        );
    }

    public function test_create_rejects_non_string_type(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Field_Factory::create('demo', array('type' => 123, 'entity' => null, 'form_prefix' => 'demo'), null, 'demo');
    }

    public function test_create_rejects_unsupported_type(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Field_Factory::create(
            'demo',
            $this->fieldConfig(array('type' => 'unknown')),
            null,
            'demo'
        );
    }

    public function test_create_passes_template_base(): void
    {
        $base = dirname(__DIR__, 2) . '/docs/templates';
        $field = Field_Factory::create(
            'demo_field',
            $this->fieldConfig(array('type' => 'text', 'label' => 'Demo')),
            null,
            'demo',
            $base
        );

        ob_start();
        $field->render();
        $html = (string) ob_get_clean();

        self::assertStringContainsString('name="demo[demo_field]"', $html);
    }
}