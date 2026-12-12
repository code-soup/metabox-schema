<?php
/**
 * Extended Renderer coverage tests.
 *
 * @package CodeSoup\MetaboxSchema\Tests\Unit
 */

declare(strict_types=1);

namespace CodeSoup\MetaboxSchema\Tests\Unit;

use CodeSoup\MetaboxSchema\Fields\Input_Field;
use CodeSoup\MetaboxSchema\Renderer;
use CodeSoup\MetaboxSchema\Tests\Support\Failing_Renderer;
use CodeSoup\MetaboxSchema\Tests\Support\FieldTestCase;
use CodeSoup\MetaboxSchema\Tests\Support\Throwing_Field;
use InvalidArgumentException;

final class RendererExtendedTest extends FieldTestCase
{
    public function test_static_render_facade(): void
    {
        ob_start();
        Renderer::render(
            array(
                'form_prefix' => 'demo',
                'schema'      => array(
                    'title' => array(
                        'type'  => 'text',
                        'label' => 'Title',
                        'value' => 'Hi',
                    ),
                ),
            )
        );
        $html = (string) ob_get_clean();

        self::assertStringContainsString('value="Hi"', $html);
    }

    public function test_render_fields_validates_config(): void
    {
        $renderer = new Renderer();

        $this->expectException(InvalidArgumentException::class);
        $renderer->render_fields(array('schema' => array()));
    }

    public function test_render_fields_rejects_missing_form_prefix(): void
    {
        $renderer = new Renderer();

        $this->expectException(InvalidArgumentException::class);
        $renderer->render_fields(array('schema' => array('x' => array('type' => 'text'))));
    }

    public function test_render_fields_rejects_invalid_entity_and_schema_shapes(): void
    {
        $renderer = new Renderer();

        try {
            $renderer->render_fields(
                array(
                    'form_prefix' => 'demo',
                    'entity'      => 'not-object',
                    'schema'      => array(),
                )
            );
            self::fail('Expected InvalidArgumentException for entity');
        } catch (InvalidArgumentException $e) {
            self::assertStringContainsString('entity', $e->getMessage());
        }

        try {
            $renderer->render_fields(
                array(
                    'form_prefix' => 'demo',
                    'schema'      => array(123 => array('type' => 'text')),
                )
            );
            self::fail('Expected InvalidArgumentException for field name');
        } catch (InvalidArgumentException $e) {
            self::assertStringContainsString('Field name', $e->getMessage());
        }

        $this->expectException(InvalidArgumentException::class);
        $renderer->render_fields(
            array(
                'form_prefix' => 'demo',
                'schema'      => array('bad' => 'nope'),
            )
        );
    }

    public function test_render_fields_maps_values_and_global_defaults(): void
    {
        $html = $this->renderSchema(
            array(
                'title' => array(
                    'type'         => 'text',
                    'label'        => 'Title',
                    'help'         => 'Help text',
                    'help_position'=> 'before',
                    'validation'   => array('required' => true),
                    'wrapper'      => 'span',
                    'wrapper_class'=> 'custom',
                ),
            ),
            array(
                'values'                 => array('title' => 'Mapped'),
                'default_required_class' => 'req-global',
                'default_help_position'  => 'after',
            )
        );

        self::assertStringContainsString('value="Mapped"', $html);
        self::assertStringContainsString('req-global', $html);
        self::assertStringContainsString('<small>Help text</small>', $html);
    }

    public function test_grid_start_end_and_auto_close(): void
    {
        $html = $this->renderSchema(
            array(
                'a' => array(
                    'type' => 'text',
                    'grid' => 'start',
                ),
                'b' => array(
                    'type' => 'text',
                ),
            )
        );

        self::assertStringContainsString('class="grid"', $html);
        self::assertSame(1, substr_count($html, 'class="grid"'));
    }

    public function test_register_field_type_empty_and_missing_class(): void
    {
        $renderer = new Renderer();

        try {
            $renderer->register_field_type('', Input_Field::class);
            self::fail('Expected exception for empty type');
        } catch (InvalidArgumentException $e) {
            self::assertStringContainsString('empty', strtolower($e->getMessage()));
        }

        $this->expectException(InvalidArgumentException::class);
        $renderer->register_field_type('x', 'Definitely_Not_A_Real_Class_Zzz');
    }

    public function test_render_fields_outer_catch_rethrows_and_cleans_buffer(): void
    {
        $renderer = new Failing_Renderer();

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('render_fields failure');
        $renderer->render_fields(
            array(
                'form_prefix' => 'demo',
                'schema'      => array(
                    'x' => array('type' => 'text'),
                ),
            )
        );
    }

    public function test_custom_field_registry_and_template_base(): void
    {
        $renderer = new Renderer();
        $renderer->register_field_type('throwing', Throwing_Field::class);

        ob_start();
        $renderer->render_fields(
            array(
                'form_prefix' => 'demo',
                'schema'      => array(
                    'boom' => array('type' => 'throwing'),
                    'ok'   => array(
                        'type'  => 'text',
                        'label' => 'OK',
                        'value' => 'fine',
                    ),
                ),
            )
        );
        $html = (string) ob_get_clean();

        self::assertStringContainsString('<!-- Field rendering error:', $html);
        self::assertStringContainsString('fine', $html);

        $renderer2 = new Renderer();
        $renderer2->register_field_type('custom_text', Input_Field::class);

        ob_start();
        $renderer2->render_fields(
            array(
                'form_prefix'   => 'demo',
                'template_base' => dirname(__DIR__, 2) . '/docs/templates',
                'schema'        => array(
                    'x' => array(
                        'type'  => 'custom_text',
                        'label' => 'X',
                        'value' => 'v',
                    ),
                ),
            )
        );
        $customHtml = (string) ob_get_clean();
        self::assertStringContainsString('name="demo[x]"', $customHtml);
    }
}