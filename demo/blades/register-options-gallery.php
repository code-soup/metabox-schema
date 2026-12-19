<?php
/**
 * Example: codesoup/options page + metabox-schema Renderer with Blades CSS.
 *
 * Copy into your plugin bootstrap (after Composer autoload). Requires
 * `codesoup/metabox-schema`, `codesoup/options`, and built admin assets.
 *
 * @package CodeSoup\MetaboxSchema
 */

declare( strict_types=1 );

use CodeSoup\MetaboxSchema\Renderer;
use CodeSoup\Options\Manager as OptionsManager;

defined( 'ABSPATH' ) || exit;

const BLADES_DEMO_MANAGER_KEY = 'blades_field_gallery';
const BLADES_DEMO_PAGE_ID     = 'gallery';
const BLADES_DEMO_FORM_PREFIX = 'blades_field_gallery';

/**
 * Register the gallery options instance.
 */
function blades_demo_register_options(): void {
	$manager = OptionsManager::create(
		BLADES_DEMO_MANAGER_KEY,
		array(
			'post_type'    => 'blades-field-gallery',
			'prefix'       => 'blades_demo_',
			'menu'         => array(
				'label'    => __( 'Blades', 'your-textdomain' ),
				'icon'     => 'dashicons-art',
				'position' => 81,
			),
			'ui'           => array(
				'mode'         => 'tabs',
				'tab_position' => 'top',
			),
			'assets'       => array(
				'disable_branding' => true,
			),
			'integrations' => array(
				'acf' => array( 'enabled' => false ),
			),
		)
	);

	$manager->register_pages(
		array(
			array(
				'id'          => BLADES_DEMO_PAGE_ID,
				'title'       => __( 'Blades', 'your-textdomain' ),
				'description' => __( 'Field types rendered by metabox-schema.', 'your-textdomain' ),
				'capability'  => 'manage_options',
			),
		)
	);

	$manager->register_metabox(
		array(
			'page'  => BLADES_DEMO_PAGE_ID,
			'title' => __( 'Field types', 'your-textdomain' ),
			'path'  => __DIR__ . '/metabox-template.php',
		)
	);

	$manager->init();
}
add_action( 'init', 'blades_demo_register_options', 5 );

/**
 * Enqueue Blades conditional CSS (@scope .pico) plus your admin overrides.
 *
 * @param string $dist_url  URL to webpack `dist/` (no trailing slash).
 * @param string $version   Asset version string.
 */
function blades_demo_enqueue_assets( string $dist_url, string $version ): void {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( (string) $_GET['page'] ) ) : '';
	if ( 'codesoup-options-' . BLADES_DEMO_MANAGER_KEY !== $page ) {
		return;
	}

	wp_enqueue_style( 'your-plugin-blades-vendor', $dist_url . '/styles/vendor-libs.css', array(), $version );
	wp_enqueue_style(
		'your-plugin-blades-admin',
		$dist_url . '/styles/admin-common.css',
		array( 'your-plugin-blades-vendor' ),
		$version
	);

	$forms_css = plugin_dir_path( __FILE__ ) . 'admin-forms.css';
	if ( is_readable( $forms_css ) ) {
		wp_enqueue_style(
			'your-plugin-blades-forms',
			plugins_url( 'admin-forms.css', __FILE__ ),
			array( 'your-plugin-blades-admin' ),
			(string) filemtime( $forms_css )
		);
	}
}

/**
 * Default demo values for the gallery metabox.
 *
 * @return array<string, mixed>
 */
function blades_demo_default_values(): array {
	return array(
		'demo_text'           => 'DEMO-0001',
		'demo_email'          => 'demo@example.test',
		'demo_url'            => 'https://example.com',
		'demo_number'         => '3',
		'demo_date'           => gmdate( 'Y-m-d' ),
		'demo_select'         => 'active',
		'demo_textarea'       => __( 'Short description.', 'your-textdomain' ),
		'demo_checkbox'       => '1',
		'demo_radio'          => 'yes',
		'demo_checkbox_group' => array( 'email', 'api' ),
		'demo_color'          => '#206bc4',
		'demo_tel'            => '+1 555 0100',
		'demo_range'          => '50',
		'demo_media'          => '',
	);
}

/**
 * Render helper used by metabox-template.php.
 *
 * @param string $schema_path Absolute path to a gallery schema PHP file.
 */
function blades_demo_render_metabox( string $schema_path ): void {
	$schema  = require $schema_path;
	$manager = OptionsManager::get( BLADES_DEMO_MANAGER_KEY );
	$stored  = $manager ? $manager->get_options( BLADES_DEMO_PAGE_ID ) : array();
	$values  = array_merge( blades_demo_default_values(), $stored );

	$renderer = new Renderer();

	echo '<div class="pico pico-admin blades-demo" data-theme="light">';
	$renderer->render_fields(
		array(
			'schema'      => $schema,
			'values'      => $values,
			'form_prefix' => BLADES_DEMO_FORM_PREFIX,
		)
	);
	echo '</div>';
}
