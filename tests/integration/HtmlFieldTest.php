<?php
/**
 * HTML field content and allowlist handling.
 *
 * @package CodeSoup\MetaboxSchema\Tests\Integration
 */

declare(strict_types=1);

namespace CodeSoup\MetaboxSchema\Tests\Integration;

use CodeSoup\MetaboxSchema\Field_Factory;
use CodeSoup\MetaboxSchema\Fields\HTML_Field;
use CodeSoup\MetaboxSchema\Tests\Support\FieldTestCase;

final class HtmlFieldTest extends FieldTestCase
{
    public function test_callable_content_and_custom_allowed_html(): void
    {
        /** @var HTML_Field $field */
        $field = Field_Factory::create(
            'html_block',
            $this->fieldConfig(
                array(
                    'type'          => 'html',
                    'content'       => static fn (): string => '<p>Callable</p>',
                    'allowed_html'  => array('p' => array()),
                )
            ),
            null,
            'demo'
        );

        self::assertSame('<p>Callable</p>', $field->get_content());
        self::assertSame(array('p' => array()), $field->get_allowed_html());

        ob_start();
        $field->render();
        $html = (string) ob_get_clean();
        self::assertStringContainsString('Callable', $html);
    }

    public function test_default_allowed_html_used_when_not_configured(): void
    {
        /** @var HTML_Field $field */
        $field = Field_Factory::create(
            'html_default',
            $this->fieldConfig(
                array(
                    'type'    => 'html',
                    'content' => '<strong>x</strong>',
                )
            ),
            null,
            'demo'
        );

        self::assertArrayHasKey('strong', $field->get_allowed_html());
    }
}