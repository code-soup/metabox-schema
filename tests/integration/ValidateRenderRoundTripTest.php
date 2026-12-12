<?php
/**
 * Integration assertions across Validator and Renderer.
 *
 * @package CodeSoup\MetaboxSchema\Tests\Integration
 */

declare(strict_types=1);

namespace CodeSoup\MetaboxSchema\Tests\Integration;

use CodeSoup\MetaboxSchema\Config_Sanitizer;
use CodeSoup\MetaboxSchema\Field_Factory;
use CodeSoup\MetaboxSchema\Renderer;
use CodeSoup\MetaboxSchema\Validator;
use PHPUnit\Framework\TestCase;

final class ValidateRenderRoundTripTest extends TestCase
{
    public function test_valid_post_data_matches_rendered_field_name_prefix(): void
    {
        $schema = array(
            'email' => array(
                'type'       => 'email',
                'label'      => 'Contact email',
                'validation' => array(
                    'required' => true,
                ),
                'value'      => 'user@example.com',
            ),
        );

        $validator = new Validator();
        $validated = $validator->validate(
            array('email' => 'user@example.com'),
            $schema
        );

        self::assertFalse($validator->has_errors());
        self::assertSame('user@example.com', $validated['email']);

        $renderer = new Renderer();
        ob_start();
        $renderer->render_fields(
            array(
                'form_prefix' => 'product_meta',
                'schema'      => $schema,
                'values'      => $validated,
            )
        );
        $html = (string) ob_get_clean();

        self::assertStringContainsString('name="product_meta[email]"', $html);
        self::assertStringContainsString('value="user@example.com"', $html);
    }

    public function test_field_factory_and_config_sanitizer_wire_together(): void
    {
        $raw_config = array(
            'name'        => 'MY_Field',
            'type'        => 'text',
            'label'       => '  Label  ',
            'form_prefix' => 'prefix',
            'entity'      => null,
            'attributes'  => array(
                'placeholder' => '  Type here  ',
            ),
        );

        $sanitizer  = new Config_Sanitizer();
        $sanitized  = $sanitizer->sanitize($raw_config);
        $sanitized['name']        = 'my_field';
        $sanitized['form_prefix'] = 'prefix';
        $sanitized['entity']      = null;

        $field = Field_Factory::create(
            'my_field',
            $sanitized,
            null,
            'prefix'
        );

        ob_start();
        $field->render();
        $html = (string) ob_get_clean();

        self::assertStringContainsString('name="prefix[my_field]"', $html);
        self::assertStringContainsString('placeholder="Type here"', $html);
    }
}