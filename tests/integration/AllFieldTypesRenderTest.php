<?php
/**
 * Renders every built-in field type for template coverage.
 *
 * @package CodeSoup\MetaboxSchema\Tests\Integration
 */

declare(strict_types=1);

namespace CodeSoup\MetaboxSchema\Tests\Integration;

use CodeSoup\MetaboxSchema\Field_Factory;
use CodeSoup\MetaboxSchema\Tests\Support\FieldTestCase;

final class AllFieldTypesRenderTest extends FieldTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->resetMediaFieldStatics();
    }

    public function test_render_all_builtin_field_types(): void
    {
        $html = $this->renderSchema(
            array(
                'headline' => array(
                    'type'    => 'label',
                    'label'   => 'Headline',
                    'grid'    => 'start',
                ),
                'notice' => array(
                    'type' => 'help',
                    'help' => 'Help <strong>inline</strong>',
                ),
                'content' => array(
                    'type'    => 'html',
                    'content' => '<p>HTML <em>block</em></p>',
                ),
                'title' => array(
                    'type'  => 'text',
                    'label' => 'Title',
                    'value' => 'T',
                ),
                'email' => array(
                    'type'  => 'email',
                    'label' => 'Email',
                    'value' => 'a@b.co',
                ),
                'qty' => array(
                    'type'  => 'number',
                    'value' => '3',
                ),
                'bio' => array(
                    'type' => 'textarea',
                    'rows' => 3,
                ),
                'pick' => array(
                    'type'    => 'select',
                    'options' => array(
                        'Colors' => array('r' => 'Red'),
                        'g'      => 'Green',
                    ),
                    'value'   => 'r',
                ),
                'size' => array(
                    'type'    => 'radio',
                    'options' => array('s' => 'S', 'm' => 'M'),
                    'value'   => 'm',
                ),
                'agree' => array(
                    'type'  => 'checkbox',
                    'label' => 'Agree',
                    'value' => '1',
                ),
                'tags' => array(
                    'type'           => 'checkbox_group',
                    'options'        => array('a' => 'A', 'b' => 'B'),
                    'value'          => array('b'),
                    'sort_az'        => true,
                    'checked_on_top' => true,
                ),
                'thumb' => array(
                    'type'  => 'media',
                    'value' => '42',
                ),
                'body' => array(
                    'type'            => 'wp_editor',
                    'value'           => 'Editor content',
                    'editor_settings' => array('media_buttons' => false),
                ),
                'end_grid' => array(
                    'type' => 'text',
                    'grid' => 'end',
                ),
            ),
            array()
        );

        self::assertStringContainsString('<label', $html);
        self::assertStringContainsString('<select', $html);
        self::assertStringContainsString('type="radio"', $html);
        self::assertStringContainsString('media-field-wrapper', $html);
        self::assertStringContainsString('Editor content', $html);
    }

    public function test_radio_field_with_empty_options_renders_nothing(): void
    {
        $field = Field_Factory::create(
            'size',
            $this->fieldConfig(
                array(
                    'type'    => 'radio',
                    'options' => array(),
                )
            ),
            null,
            'demo'
        );

        ob_start();
        $field->render();
        $html = (string) ob_get_clean();
        self::assertStringNotContainsString('radio-group', $html);
    }

    public function test_input_types_color_date_password_range_tel_url(): void
    {
        foreach (array('color', 'date', 'password', 'range', 'tel', 'url') as $type) {
            $field = Field_Factory::create(
                $type . '_field',
                $this->fieldConfig(array('type' => $type, 'value' => 'x')),
                null,
                'demo'
            );
            ob_start();
            $field->render();
            $html = (string) ob_get_clean();
            self::assertStringContainsString('type="' . $type . '"', $html);
        }
    }
}