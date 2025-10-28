<?php
$section  = 'single_case_study';
$priority = 1;
$prefix   = 'single_case_study_';

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'radio-buttonset',
	'settings'    => $prefix . 'comment_enable',
	'label'       => esc_html__( 'Comments', 'healsoul' ),
	'description' => esc_html__( 'Turn on to display comments on single resource posts.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => '0',
	'choices'     => array(
		'0' => esc_html__( 'Off', 'healsoul' ),
		'1' => esc_html__( 'On', 'healsoul' ),
	),
) );
