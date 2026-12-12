<?php
/**
 * Unit tests for Renderer.
 *
 * @package CodeSoup\MetaboxSchema\Tests\Unit
 */

declare(strict_types=1);

namespace CodeSoup\MetaboxSchema\Tests\Unit;

use CodeSoup\MetaboxSchema\Fields\Input_Field;
use CodeSoup\MetaboxSchema\Renderer;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class RendererTest extends TestCase
{
    public function test_render_fields_outputs_text_input(): void
    {
        $renderer = new Renderer();
        $config   = array(
            'form_prefix' => 'demo',
            'schema'      => array(
                'item_name' => array(
                    'type'  => 'text',
                    'label' => 'Item name',
                    'value' => 'Sample',
                ),
            ),
        );

        ob_start();
        $renderer->render_fields($config);
        $html = (string) ob_get_clean();

        self::assertStringContainsString('type="text"', $html);
        self::assertStringContainsString('name="demo[item_name]"', $html);
        self::assertStringContainsString('value="Sample"', $html);
    }

    public function test_register_field_type_requires_abstract_field_subclass(): void
    {
        $renderer = new Renderer();

        $this->expectException(InvalidArgumentException::class);
        $renderer->register_field_type('custom', \stdClass::class);
    }

    public function test_register_field_type_accepts_valid_custom_type(): void
    {
        $renderer = new Renderer();
        $renderer->register_field_type('custom_text', Input_Field::class);

        $config = array(
            'form_prefix' => 'demo',
            'schema'      => array(
                'x' => array(
                    'type'  => 'custom_text',
                    'label' => 'Custom',
                    'value' => 'v',
                ),
            ),
        );

        ob_start();
        $renderer->render_fields($config);
        $html = (string) ob_get_clean();

        self::assertStringContainsString('type="custom_text"', $html);
    }

    public function test_render_fields_rejects_missing_schema(): void
    {
        $renderer = new Renderer();

        $this->expectException(InvalidArgumentException::class);
        $renderer->render_fields(array('form_prefix' => 'demo'));
    }
}