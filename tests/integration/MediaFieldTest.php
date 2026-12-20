<?php
/**
 * Media field asset paths and enqueue behavior.
 *
 * @package CodeSoup\MetaboxSchema\Tests\Integration
 */

declare(strict_types=1);

namespace CodeSoup\MetaboxSchema\Tests\Integration;

use CodeSoup\MetaboxSchema\Field_Factory;
use CodeSoup\MetaboxSchema\Fields\Media_Field;
use CodeSoup\MetaboxSchema\Tests\Support\FieldTestCase;
use ReflectionClass;

final class MediaFieldTest extends FieldTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->resetMediaFieldStatics();
    }

    public function test_enqueue_assets_deferred_and_immediate_paths(): void
    {
        $field = Field_Factory::create(
            'media_one',
            $this->fieldConfig(array('type' => 'media')),
            null,
            'demo'
        );

        self::assertNotEmpty($GLOBALS['wp_test_action_callbacks']['admin_enqueue_scripts']);

        wp_test_fire_action('admin_enqueue_scripts');
        self::assertTrue($GLOBALS['wp_test_enqueued']['media']);
        self::assertArrayHasKey('metabox-schema-media-field', $GLOBALS['wp_test_enqueued']['styles']);

        Field_Factory::create(
            'media_two',
            $this->fieldConfig(array('type' => 'media')),
            null,
            'demo'
        );

        $this->resetMediaFieldStatics();
        $GLOBALS['wp_test_actions_doing']['admin_enqueue_scripts'] = true;

        Field_Factory::create(
            'media_three',
            $this->fieldConfig(array('type' => 'media')),
            null,
            'demo'
        );

        self::assertTrue($GLOBALS['wp_test_enqueued']['media']);
        unset($field);
    }

    public function test_get_asset_url_detects_plugin_theme_child_and_content(): void
    {
        $field    = Field_Factory::create('m', $this->fieldConfig(array('type' => 'media')), null, 'demo');
        $method   = (new ReflectionClass($field))->getMethod('get_asset_url');
        $method->setAccessible(true);
        $mediaFile = dirname(__DIR__, 2) . '/includes/fields/media/class-media-field.php';
        $normalizedFile = wp_normalize_path($mediaFile);

        $GLOBALS['wp_test_template_directory']    = '/wp-content/themes/parent';
        $GLOBALS['wp_test_stylesheet_directory']  = '/wp-content/themes/child';
        $GLOBALS['wp_test_template_directory_uri']  = 'http://example/parent';
        $GLOBALS['wp_test_stylesheet_directory_uri'] = 'http://example/child';

        if (! defined('WP_PLUGIN_DIR')) {
            define('WP_PLUGIN_DIR', '/wp-content/plugins');
        }
        if (! defined('WP_CONTENT_DIR')) {
            define('WP_CONTENT_DIR', '/wp-content');
        }

        $pluginPath = WP_PLUGIN_DIR . '/my-plugin/includes/fields/media/class-media-field.php';
        $pluginUrl  = $method->invoke($field, $pluginPath);
        self::assertStringContainsString('http://plugins.example', $pluginUrl);

        $themePath = '/wp-content/themes/parent/includes/fields/media/class-media-field.php';
        $themeUrl  = $method->invoke($field, $themePath);
        self::assertSame('http://example/parent/includes/fields/media', $themeUrl);

        $childPath = '/wp-content/themes/child/includes/fields/media/class-media-field.php';
        $childUrl  = $method->invoke($field, $childPath);
        self::assertSame('http://example/child/includes/fields/media', $childUrl);

        $contentPath = '/wp-content/uploads/pkg/includes/fields/media/class-media-field.php';
        $contentUrl  = $method->invoke($field, $contentPath);
        self::assertSame('http://content.example/wp-content/uploads/pkg/includes/fields/media', $contentUrl);

        $fallbackUrl = $method->invoke($field, $normalizedFile);
        self::assertNotSame('', $fallbackUrl);
    }

    public function test_get_version_reads_composer_json_and_uses_cache(): void
    {
        if (defined('METABOX_SCHEMA_VERSION')) {
            self::markTestSkipped('METABOX_SCHEMA_VERSION already defined in this process.');
        }

        $this->resetMediaFieldStatics();
        $field  = Field_Factory::create('m', $this->fieldConfig(array('type' => 'media')), null, 'demo');
        $method = (new ReflectionClass($field))->getMethod('get_version');
        $method->setAccessible(true);

        self::assertSame('1.4.0', $method->invoke($field));
        self::assertSame('1.4.0', $method->invoke($field));
    }

    public function test_get_version_falls_back_when_composer_has_no_version_key(): void
    {
        if (defined('METABOX_SCHEMA_VERSION')) {
            self::markTestSkipped('METABOX_SCHEMA_VERSION already defined in this process.');
        }

        $composerPath = dirname(__DIR__, 2) . '/composer.json';
        $original     = (string) file_get_contents($composerPath);
        $data         = json_decode($original, true);
        unset($data['version']);
        file_put_contents($composerPath, (string) json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n");

        try {
            $this->resetMediaFieldStatics();
            $ref = new ReflectionClass(Media_Field::class);
            $ref->getProperty('cached_version')->setValue(null, null);

            $field  = Field_Factory::create('mv', $this->fieldConfig(array('type' => 'media')), null, 'demo');
            $method = (new ReflectionClass($field))->getMethod('get_version');
            $method->setAccessible(true);

            self::assertSame('1.0.0', $method->invoke($field));
        } finally {
            file_put_contents($composerPath, $original);
        }
    }

    public function test_get_version_uses_package_constant_when_defined(): void
    {
        if (! defined('METABOX_SCHEMA_VERSION')) {
            define('METABOX_SCHEMA_VERSION', '9.9.9');
        }

        $field  = Field_Factory::create('m2', $this->fieldConfig(array('type' => 'media')), null, 'demo');
        $method = (new ReflectionClass($field))->getMethod('get_version');
        $method->setAccessible(true);

        self::assertSame('9.9.9', $method->invoke($field));
    }

    public function test_media_getters_and_template_output(): void
    {
        $field = Field_Factory::create(
            'thumb',
            $this->fieldConfig(
                array(
                    'type'                  => 'media',
                    'button_text'           => 'Pick',
                    'change_button_text'    => 'Swap',
                    'remove_button_text'    => 'Clear',
                    'media_type'            => 'image',
                    'media_library_title'   => 'Library',
                    'media_library_button'  => 'Choose',
                    'preview_size'          => 'medium',
                    'value'                 => '99',
                )
            ),
            null,
            'demo'
        );

        self::assertSame('Pick', $field->get_button_text());
        self::assertSame('Swap', $field->get_change_button_text());
        self::assertSame('Clear', $field->get_remove_button_text());
        self::assertSame('image', $field->get_media_type());

        ob_start();
        $field->render();
        $html = (string) ob_get_clean();
        self::assertStringContainsString('data-has-media="true"', $html);
        self::assertStringContainsString('Swap', $html);
    }
}