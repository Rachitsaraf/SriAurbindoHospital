<?php
$section  = 'blog_archive';
$priority = 1;
$prefix   = 'blog_archive_';

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => $prefix . 'style',
	'label'       => esc_html__( 'Blog Style', 'healsoul' ),
	'description' => esc_html__( 'Select blog style that display for archive pages.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'grid_classic_03',
	'choices'     => array(
		'list' 			=> esc_html__( 'List Large Image', 'healsoul' ),
		'grid_classic_01' => esc_html__( 'Grid Classic 01', 'healsoul' ),
		'grid_classic_02' => esc_html__( 'Grid Classic 02', 'healsoul' ),
		'grid_classic_03' => esc_html__( 'Grid Classic 03', 'healsoul' ),
	),
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'text',
	'settings'    => 'blog_archive_columns',
	'label'       => esc_html__( 'Columns', 'healsoul' ),
	'description' => esc_html__( 'Columns of grid style', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'xs:1;sm:2;md:2;lg:2',
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'     => 'number',
	'settings' => 'blog_archive_gutter',
	'label'    => esc_html__( 'Gutter', 'healsoul' ),
	'section'  => $section,
	'priority' => $priority ++,
	'default'  => 30,
	'choices'  => array(
		'min'  => 0,
		'step' => 1,
	),
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'     => 'number',
	'settings' => 'blog_archive_row_gutter',
	'label'    => esc_html__( 'Row Gutter', 'healsoul' ),
	'section'  => $section,
	'priority' => $priority ++,
	'default'  => 30,
	'choices'  => array(
		'min'  => 0,
		'step' => 1,
	),
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'blog_archive_animation',
	'label'       => esc_html__( 'Animation', 'healsoul' ),
	'description' => esc_html__( 'Select type of animation for element to be animated when it "enters" the browsers viewport (Note: works only in modern browsers).', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'fall-perspective',
	'choices'     => array(
		'none'             => esc_attr__( 'None', 'healsoul' ),
		'fade-in'          => esc_attr__( 'Fade In', 'healsoul' ),
		'move-up'          => esc_attr__( 'Move Up', 'healsoul' ),
		'scale-up'         => esc_attr__( 'Scale Up', 'healsoul' ),
		'fall-perspective' => esc_attr__( 'Fall Perspective', 'healsoul' ),
		'fly'              => esc_attr__( 'Fly', 'healsoul' ),
		'flip'             => esc_attr__( 'Flip', 'healsoul' ),
		'helix'            => esc_attr__( 'Helix', 'healsoul' ),
		'pop-up'           => esc_attr__( 'Pop Up', 'healsoul' ),
	),
) );
