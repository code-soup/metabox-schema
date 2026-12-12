<?php
/**
 * Shared helpers for field and renderer tests.
 *
 * @package CodeSoup\MetaboxSchema\Tests\Support
 */

declare(strict_types=1);

namespace CodeSoup\MetaboxSchema\Tests\Support;

use CodeSoup\MetaboxSchema\Fields\Media_Field;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

abstract class FieldTestCase extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        wp_test_reset_hooks();
    }

    /**
     * @param array<string, mixed> $overrides
     * @return array<string, mixed>
     */
    protected function fieldConfig(array $overrides = array()): array
    {
        return array_merge(
            array(
                'name'        => 'test_field',
                'type'        => 'text',
                'entity'      => null,
                'form_prefix' => 'demo',
            ),
            $overrides
        );
    }

    /**
     * @param array<string, mixed> $schema
     */
    protected function renderSchema(array $schema, array $configExtras = array()): string
    {
        $renderer = new \CodeSoup\MetaboxSchema\Renderer();
        $config   = array_merge(
            array(
                'form_prefix' => 'demo',
                'schema'      => $schema,
            ),
            $configExtras
        );

        ob_start();
        $renderer->render_fields($config);
        return (string) ob_get_clean();
    }

    protected function resetMediaFieldStatics(): void
    {
        $ref = new ReflectionClass(Media_Field::class);
        foreach (array('assets_enqueued', 'cached_version') as $propertyName) {
            if ($ref->hasProperty($propertyName)) {
                $property = $ref->getProperty($propertyName);
                $property->setValue(null, 'assets_enqueued' === $propertyName ? false : null);
            }
        }
    }
}