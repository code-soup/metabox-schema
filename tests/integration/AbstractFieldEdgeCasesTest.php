<?php
/**
 * Abstract_Field edge cases and configuration validation.
 *
 * @package CodeSoup\MetaboxSchema\Tests\Integration
 */

declare(strict_types=1);

namespace CodeSoup\MetaboxSchema\Tests\Integration;

use CodeSoup\MetaboxSchema\Field_Factory;
use CodeSoup\MetaboxSchema\Fields\Input_Field;
use CodeSoup\MetaboxSchema\Tests\Support\FieldTestCase;
use InvalidArgumentException;
use ReflectionClass;
use RuntimeException;

final class AbstractFieldEdgeCasesTest extends FieldTestCase
{
    public function test_constructor_validates_required_config(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new Input_Field(array('name' => 'x'));
    }

    public function test_constructor_rejects_blank_name_and_form_prefix(): void
    {
        try {
            Field_Factory::create('   ', $this->fieldConfig(), null, 'demo');
            self::fail('Expected empty field name exception');
        } catch (InvalidArgumentException $e) {
            self::assertStringContainsString('non-empty string', $e->getMessage());
        }

        try {
            Field_Factory::create('ok', $this->fieldConfig(), null, '   ');
            self::fail('Expected empty form prefix exception');
        } catch (InvalidArgumentException $e) {
            self::assertStringContainsString('Form prefix', $e->getMessage());
        }
    }

    public function test_resolve_value_defaults_to_empty_string(): void
    {
        $field = Field_Factory::create(
            'no_value',
            $this->fieldConfig(array('type' => 'text')),
            null,
            'demo'
        );

        self::assertSame('', $field->get_value());
    }

    public function test_resolve_value_uses_default_when_value_key_missing(): void
    {
        $field = Field_Factory::create(
            'with_default',
            $this->fieldConfig(
                array(
                    'type'    => 'text',
                    'default' => 'default-only',
                )
            ),
            null,
            'demo'
        );

        self::assertSame('default-only', $field->get_value());
    }

    public function test_constructor_rejects_invalid_name_prefix_and_entity(): void
    {
        try {
            Field_Factory::create('Bad Name', $this->fieldConfig(), null, 'demo');
            self::fail('Expected invalid field name exception');
        } catch (InvalidArgumentException $e) {
            self::assertStringContainsString('invalid characters', $e->getMessage());
        }

        try {
            Field_Factory::create('ok', $this->fieldConfig(), null, 'Bad Prefix');
            self::fail('Expected invalid form prefix exception');
        } catch (InvalidArgumentException $e) {
            self::assertStringContainsString('Form prefix', $e->getMessage());
        }

        try {
            Field_Factory::create('ok', $this->fieldConfig(array('entity' => 'nope')), 'nope', 'demo');
            self::fail('Expected invalid entity exception');
        } catch (InvalidArgumentException $e) {
            self::assertStringContainsString('entity', strtolower($e->getMessage()));
        }
    }

    public function test_template_path_override_and_missing_template_comment(): void
    {
        $tmpdir = sys_get_temp_dir() . '/mbx-' . uniqid('', true);
        mkdir($tmpdir);
        $template = $tmpdir . '/template.php';
        file_put_contents($template, '<?php echo "<input />";');

        $field = Field_Factory::create(
            'custom_template',
            $this->fieldConfig(
                array(
                    'type'          => 'text',
                    'template_path' => $template,
                )
            ),
            null,
            'demo'
        );

        ob_start();
        $field->render();
        $html = (string) ob_get_clean();
        self::assertStringContainsString('<input />', $html);

        $missing = Field_Factory::create(
            'missing_template',
            $this->fieldConfig(
                array(
                    'type'          => 'text',
                    'template_base' => $tmpdir . '/does-not-exist',
                )
            ),
            null,
            'demo'
        );

        ob_start();
        $missing->render();
        $missingHtml = (string) ob_get_clean();
        self::assertStringContainsString('<!-- Template file not found:', $missingHtml);

        @unlink($template);
        @rmdir($tmpdir);
    }

    public function test_template_render_failure_throws_runtime_exception(): void
    {
        $tmpdir   = sys_get_temp_dir() . '/mbx-' . uniqid('', true);
        $base     = $tmpdir . '/input';
        mkdir($base, 0777, true);
        file_put_contents($base . '/template.php', '<?php throw new Exception("tpl fail");');

        $field = Field_Factory::create(
            'throws',
            $this->fieldConfig(
                array(
                    'type'          => 'text',
                    'template_base' => $tmpdir,
                )
            ),
            null,
            'demo'
        );

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Template rendering failed');
        $field->render();
    }

    public function test_wrapper_tag_open_close_skips_invalid_via_reflection(): void
    {
        $field = Field_Factory::create(
            'wrap',
            $this->fieldConfig(
                array(
                    'type'  => 'text',
                    'wrapper' => 'section',
                )
            ),
            null,
            'demo'
        );

        $ref    = new ReflectionClass($field);
        $open   = $ref->getMethod('open_wrapper');
        $close  = $ref->getMethod('close_wrapper');
        $open->setAccessible(true);
        $close->setAccessible(true);

        ob_start();
        $open->invoke($field, 'section');
        $open->invoke($field, 'invalid-wrapper');
        $close->invoke($field, 'invalid-wrapper');
        $close->invoke($field, 'section');
        $html = (string) ob_get_clean();

        self::assertStringContainsString('<section', $html);
        self::assertStringNotContainsString('invalid-wrapper', $html);
    }

    public function test_attributes_skip_reserved_keys_and_filters_apply(): void
    {
        add_filter(
            'codesoup_metabox_field_required_class',
            static fn (string $class): string => 'filtered-required',
            10,
            3
        );
        add_filter(
            'codesoup_metabox_field_help_position',
            static fn (string $position): string => 'before',
            10,
            3
        );

        $field = Field_Factory::create(
            'meta',
            $this->fieldConfig(
                array(
                    'type'       => 'text',
                    'label'      => 'Meta',
                    'help'       => 'Tip',
                    'validation' => array('required' => true),
                    'attributes' => array(
                        'id'   => 'skip',
                        'name' => 'skip',
                        'data-x' => 'yes',
                    ),
                )
            ),
            null,
            'demo'
        );

        self::assertStringContainsString('data-x="yes"', $field->get_attributes_string());
        self::assertStringNotContainsString('id="skip"', $field->get_attributes_string());

        ob_start();
        $field->render();
        $html = (string) ob_get_clean();

        self::assertStringContainsString('filtered-required', $html);
        self::assertStringContainsString('data-x="yes"', $html);
    }

    public function test_no_wrapper_when_wrapper_empty_string(): void
    {
        $field = Field_Factory::create(
            'plain',
            $this->fieldConfig(
                array(
                    'type'    => 'text',
                    'wrapper' => '',
                )
            ),
            null,
            'demo'
        );

        ob_start();
        $field->render();
        $html = (string) ob_get_clean();
        self::assertStringNotContainsString('-wrap"', $html);
    }
}