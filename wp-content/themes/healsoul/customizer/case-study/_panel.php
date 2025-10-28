<?php
$panel    = 'case_study';
$priority = 1;

Healsoul_Kirki::add_section( 'archive_case_study', array(
	'title'    => esc_html__( 'Resource Archive', 'healsoul' ),
	'panel'    => $panel,
	'priority' => $priority ++,
) );

Healsoul_Kirki::add_section( 'single_case_study', array(
	'title'    => esc_html__( 'Resource Single', 'healsoul' ),
	'panel'    => $panel,
	'priority' => $priority ++,
) );
