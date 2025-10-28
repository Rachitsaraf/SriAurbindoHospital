<?php
$section  = 'shortcode_animation';
$priority = 1;
$prefix   = 'shortcode_animation_';

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'radio-buttonset',
	'settings'    => $prefix . 'enable',
	'label'       => esc_html__( 'Mobile Animation', 'healsoul' ),
	'description' => esc_html__( 'Controls the animations on mobile & tablet.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'desktop',
	'choices'     => array(
		'none'    => esc_html__( 'None', 'healsoul' ),
		'mobile'  => esc_html__( 'Only Mobile', 'healsoul' ),
		'desktop' => esc_html__( 'Only Desktop', 'healsoul' ),
		'both'    => esc_html__( 'Both', 'healsoul' ),
	),
) );
