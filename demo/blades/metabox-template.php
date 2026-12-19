<?php
/**
 * Metabox template for the Blades demo options page.
 *
 * Load register-options-gallery.php once from your plugin bootstrap before init.
 *
 * @package CodeSoup\MetaboxSchema
 */

defined( 'ABSPATH' ) || exit;

blades_demo_render_metabox( __DIR__ . '/gallery-schema.php' );
