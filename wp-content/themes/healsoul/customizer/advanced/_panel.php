<?php
$panel    = 'advanced';
$priority = 1;

Healsoul_Kirki::add_section( 'advanced', array(
	'title'    => esc_html__( 'Advanced', 'healsoul' ),
	'panel'    => $panel,
	'priority' => $priority ++,
) );

Healsoul_Kirki::add_section( 'preloader', array(
	'title'    => esc_html__( 'Pre Loader', 'healsoul' ),
	'panel'    => $panel,
	'priority' => $priority ++,
) );

Healsoul_Kirki::add_section( 'light_gallery', array(
	'title'    => esc_html__( 'Light Gallery', 'healsoul' ),
	'panel'    => $panel,
	'priority' => $priority ++,
) );
