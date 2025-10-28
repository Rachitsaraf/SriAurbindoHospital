<?php
$panel    = 'navigation';
$priority = 1;

Healsoul_Kirki::add_section( 'navigation', array(
	'title'    => esc_html__( 'Desktop Menu', 'healsoul' ),
	'panel'    => $panel,
	'priority' => $priority ++,
) );

Healsoul_Kirki::add_section( 'navigation_minimal', array(
	'title'    => esc_html__( 'Off Canvas Menu', 'healsoul' ),
	'panel'    => $panel,
	'priority' => $priority ++,
) );

Healsoul_Kirki::add_section( 'navigation_mobile', array(
	'title'    => esc_html__( 'Mobile Menu', 'healsoul' ),
	'panel'    => $panel,
	'priority' => $priority ++,
) );
