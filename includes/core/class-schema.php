<?php
/**
 * Schema document helpers for persisted entity payloads.
 *
 * @package CodeSoup\MetaboxSchema
 */

declare( strict_types=1 );

namespace CodeSoup\MetaboxSchema;

/**
 * Normalize stored or incoming document arrays against a metabox schema.
 */
final class Schema {

	/**
	 * Field map with schema defaults (new post / empty document).
	 *
	 * @param array<string, array<string, mixed>> $schema Metabox field definitions.
	 * @param Validator|null                      $validator Optional validator instance (reuses error state).
	 *
	 * @return array<string, mixed>
	 */
	public static function defaults( array $schema, ?Validator $validator = null ): array {
		return self::normalize( array(), $schema, $validator );
	}

	/**
	 * Sanitize and validate a document fragment; missing keys use schema defaults.
	 *
	 * @param array<string, mixed>                $data   Stored JSON, POST fragment, or merge thereof.
	 * @param array<string, array<string, mixed>> $schema Metabox field definitions.
	 * @param Validator|null                      $validator Optional validator instance.
	 *
	 * @return array<string, mixed>
	 */
	public static function normalize( array $data, array $schema, ?Validator $validator = null ): array {
		$validator = $validator ?? new Validator();

		return $validator->validate( $data, $schema );
	}
}
