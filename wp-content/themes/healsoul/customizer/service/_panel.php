<?php
$panel    = 'service';
$priority = 1;

Healsoul_Kirki::add_section( 'archive_service', array(
	'title'    => esc_html__( 'Service Archive', 'healsoul' ),
	'panel'    => $panel,
	'priority' => $priority ++,
) );

Healsoul_Kirki::add_section( 'single_service', array(
	'title'    => esc_html__( 'Service Single', 'healsoul' ),
	'panel'    => $panel,
	'priority' => $priority ++,
) );
