<?php
/**
 * Representative metabox-schema field gallery for Blades CSS demos.
 *
 * @package CodeSoup\MetaboxSchema
 */

declare( strict_types=1 );

defined( 'ABSPATH' ) || exit;

return array(
	'_heading_basic' => array(
		'type'    => 'html',
		'content' => '<h3>' . esc_html__( 'Basic inputs', 'codesoup-metabox-schema' ) . '</h3>',
	),
	'demo_text'      => array(
		'type'       => 'text',
		'label'      => __( 'Text', 'codesoup-metabox-schema' ),
		'grid'       => 'start',
		'attributes' => array(
			'placeholder' => __( 'Sample text', 'codesoup-metabox-schema' ),
		),
	),
	'demo_email'     => array(
		'type'  => 'email',
		'label' => __( 'Email', 'codesoup-metabox-schema' ),
		'grid'  => 'end',
	),
	'demo_url'       => array(
		'type'       => 'url',
		'label'      => __( 'URL', 'codesoup-metabox-schema' ),
		'grid'       => 'start',
		'validation' => array(
			'format' => 'url',
		),
	),
	'demo_number'    => array(
		'type'  => 'number',
		'label' => __( 'Number', 'codesoup-metabox-schema' ),
		'grid'  => 'end',
	),
	'demo_date'      => array(
		'type'  => 'date',
		'label' => __( 'Date', 'codesoup-metabox-schema' ),
		'grid'  => 'start',
	),
	'demo_select'    => array(
		'type'    => 'select',
		'label'   => __( 'Select', 'codesoup-metabox-schema' ),
		'grid'    => 'end',
		'options' => array(
			'active'   => __( 'Active', 'codesoup-metabox-schema' ),
			'inactive' => __( 'Inactive', 'codesoup-metabox-schema' ),
		),
	),
	'demo_textarea'  => array(
		'type'  => 'textarea',
		'label' => __( 'Textarea', 'codesoup-metabox-schema' ),
		'rows'  => 3,
	),
	'demo_checkbox'  => array(
		'type'  => 'checkbox',
		'label' => __( 'Checkbox', 'codesoup-metabox-schema' ),
	),
	'demo_radio'     => array(
		'type'    => 'radio',
		'label'   => __( 'Radio', 'codesoup-metabox-schema' ),
		'options' => array(
			'yes' => __( 'Yes', 'codesoup-metabox-schema' ),
			'no'  => __( 'No', 'codesoup-metabox-schema' ),
		),
	),
	'demo_checkbox_group' => array(
		'type'    => 'checkbox_group',
		'label'   => __( 'Checkbox group', 'codesoup-metabox-schema' ),
		'options' => array(
			'email'   => __( 'Email', 'codesoup-metabox-schema' ),
			'api'     => __( 'API', 'codesoup-metabox-schema' ),
			'webhook' => __( 'Webhooks', 'codesoup-metabox-schema' ),
		),
	),
	'demo_color'     => array(
		'type'  => 'color',
		'label' => __( 'Color', 'codesoup-metabox-schema' ),
		'grid'  => 'start',
	),
	'demo_tel'       => array(
		'type'  => 'tel',
		'label' => __( 'Telephone', 'codesoup-metabox-schema' ),
		'grid'  => 'end',
	),
	'demo_range'     => array(
		'type'       => 'range',
		'label'      => __( 'Range', 'codesoup-metabox-schema' ),
		'attributes' => array(
			'min'  => '0',
			'max'  => '100',
			'step' => '1',
		),
	),
	'demo_media'     => array(
		'type'  => 'media',
		'label' => __( 'Media', 'codesoup-metabox-schema' ),
	),
);