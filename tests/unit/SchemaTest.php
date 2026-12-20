<?php
/**
 * Schema document helper tests.
 *
 * @package CodeSoup\MetaboxSchema\Tests
 */

declare( strict_types=1 );

namespace CodeSoup\MetaboxSchema\Tests\Unit;

use CodeSoup\MetaboxSchema\Schema;
use CodeSoup\MetaboxSchema\Validator;
use PHPUnit\Framework\TestCase;

final class SchemaTest extends TestCase {

	/** @var array<string, array<string, mixed>> */
	private array $schema = array(
		'title' => array(
			'type'       => 'text',
			'default'    => 'Untitled',
			'validation' => array(
				'required' => true,
			),
		),
		'note'  => array(
			'type'    => 'text',
			'default' => '',
		),
	);

	public function test_defaults_returns_schema_defaults(): void {
		$result = Schema::defaults( $this->schema );

		$this->assertSame(
			array(
				'title' => 'Untitled',
				'note'  => '',
			),
			$result
		);
	}

	public function test_normalize_merges_and_sanitizes(): void {
		$result = Schema::normalize(
			array(
				'title' => '  Run A  ',
			),
			$this->schema
		);

		$this->assertSame(
			array(
				'title' => 'Run A',
				'note'  => '',
			),
			$result
		);
	}

	public function test_normalize_reuses_validator_instance(): void {
		$validator = new Validator();
		$schema    = array(
			'note' => array(
				'type'    => 'text',
				'default' => 'ok',
			),
		);

		$result = Schema::normalize( array(), $schema, $validator );

		$this->assertSame( 'ok', $result['note'] );
		$this->assertFalse( $validator->has_errors() );
	}
}