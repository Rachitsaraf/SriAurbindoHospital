<?php
$panel    = 'footer';
$priority = 1;

Healsoul_Kirki::add_section( 'footer', array(
	'title'    => esc_html__( 'General', 'healsoul' ),
	'panel'    => $panel,
	'priority' => $priority ++,
) );

Healsoul_Kirki::add_section( 'footer_01', array(
	'title'    => esc_html__( 'Style 01', 'healsoul' ),
	'panel'    => $panel,
	'priority' => $priority ++,
) );

Healsoul_Kirki::add_section( 'footer_02', array(
	'title'    => esc_html__( 'Style 02', 'healsoul' ),
	'panel'    => $panel,
	'priority' => $priority ++,
) );

Healsoul_Kirki::add_section( 'footer_simple', array(
	'title'    => esc_html__( 'Footer Simple', 'healsoul' ),
	'panel'    => $panel,
	'priority' => $priority ++,
) );
