<?php
$panel    = 'search';
$priority = 1;

Healsoul_Kirki::add_section( 'search_page', array(
	'title'    => esc_html__( 'Search Page', 'healsoul' ),
	'panel'    => $panel,
	'priority' => $priority ++,
) );

Healsoul_Kirki::add_section( 'search_popup', array(
	'title'    => esc_html__( 'Search Popup', 'healsoul' ),
	'panel'    => $panel,
	'priority' => $priority ++,
) );
