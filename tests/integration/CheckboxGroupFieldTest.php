<?php
/**
 * Checkbox group sorting and value helpers.
 *
 * @package CodeSoup\MetaboxSchema\Tests\Integration
 */

declare(strict_types=1);

namespace CodeSoup\MetaboxSchema\Tests\Integration;

use CodeSoup\MetaboxSchema\Field_Factory;
use CodeSoup\MetaboxSchema\Fields\Checkbox_Group_Field;
use CodeSoup\MetaboxSchema\Tests\Support\FieldTestCase;

final class CheckboxGroupFieldTest extends FieldTestCase
{
    public function test_get_options_sorting_variants(): void
    {
        $options = array(
            'b' => 'Bravo',
            'a' => 'Alpha',
            'c' => 'Charlie',
        );

        $onlySort = Field_Factory::create(
            'tags',
            $this->fieldConfig(
                array(
                    'type'    => 'checkbox_group',
                    'options' => $options,
                    'sort_az' => true,
                )
            ),
            null,
            'demo'
        );
        self::assertSame(array('Alpha', 'Bravo', 'Charlie'), array_values($onlySort->get_options()));

        $checkedTop = Field_Factory::create(
            'tags2',
            $this->fieldConfig(
                array(
                    'type'            => 'checkbox_group',
                    'options'         => $options,
                    'value'           => array('c'),
                    'checked_on_top'  => true,
                )
            ),
            null,
            'demo'
        );
        self::assertSame('Charlie', array_values($checkedTop->get_options())[0]);

        $both = Field_Factory::create(
            'tags3',
            $this->fieldConfig(
                array(
                    'type'            => 'checkbox_group',
                    'options'         => $options,
                    'value'           => array('b'),
                    'sort_az'         => true,
                    'checked_on_top'  => true,
                )
            ),
            null,
            'demo'
        );
        $bothOptions = $both->get_options();
        self::assertSame('Bravo', array_values($bothOptions)[0]);
        self::assertSame('Alpha', array_values($bothOptions)[1]);
    }

    public function test_get_value_normalizes_scalar_and_empty(): void
    {
        /** @var Checkbox_Group_Field $emptyField */
        $emptyField = Field_Factory::create(
            'empty',
            $this->fieldConfig(
                array(
                    'type'  => 'checkbox_group',
                    'value' => '',
                )
            ),
            null,
            'demo'
        );
        self::assertSame(array(), $emptyField->get_value());

        $scalarField = Field_Factory::create(
            'scalar',
            $this->fieldConfig(
                array(
                    'type'  => 'checkbox_group',
                    'value' => 'solo',
                )
            ),
            null,
            'demo'
        );
        self::assertSame(array('solo'), $scalarField->get_value());
    }

    public function test_get_options_without_sorting_returns_original_order(): void
    {
        $options = array('z' => 'Zulu', 'a' => 'Alpha');
        $field   = Field_Factory::create(
            'plain',
            $this->fieldConfig(
                array(
                    'type'    => 'checkbox_group',
                    'options' => $options,
                )
            ),
            null,
            'demo'
        );

        self::assertSame($options, $field->get_options());
    }

    public function test_render_with_empty_options_exits_template_early(): void
    {
        $field = Field_Factory::create(
            'empty_render',
            $this->fieldConfig(
                array(
                    'type'    => 'checkbox_group',
                    'options' => array(),
                )
            ),
            null,
            'demo'
        );

        ob_start();
        $field->render();
        $html = (string) ob_get_clean();
        self::assertStringNotContainsString('checkbox-group', $html);
    }

    public function test_empty_options_returns_early(): void
    {
        $field = Field_Factory::create(
            'none',
            $this->fieldConfig(
                array(
                    'type'    => 'checkbox_group',
                    'options' => array(),
                )
            ),
            null,
            'demo'
        );
        self::assertSame(array(), $field->get_options());
    }
}