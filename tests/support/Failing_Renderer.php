<?php
/**
 * Renderer that throws from render_field to exercise the outer catch block.
 *
 * @package CodeSoup\MetaboxSchema\Tests\Support
 */

declare(strict_types=1);

namespace CodeSoup\MetaboxSchema\Tests\Support;

use CodeSoup\MetaboxSchema\Renderer;

final class Failing_Renderer extends Renderer
{
    protected function render_field(
        string $field_name,
        array $field_config,
        mixed $entity,
        string $form_prefix,
        ?string $template_base,
        bool $grid_is_open = false
    ): bool {
        throw new \RuntimeException('render_fields failure');
    }
}