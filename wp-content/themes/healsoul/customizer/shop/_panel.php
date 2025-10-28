<?php
$panel    = 'shop';
$priority = 1;

Healsoul_Kirki::add_section( 'shop_archive', array(
	'title'    => esc_html__( 'Shop Archive', 'healsoul' ),
	'panel'    => $panel,
	'priority' => $priority ++,
) );

Healsoul_Kirki::add_section( 'shop_single', array(
	'title'    => esc_html__( 'Shop Single', 'healsoul' ),
	'panel'    => $panel,
	'priority' => $priority ++,
) );

Healsoul_Kirki::add_section( 'shopping_cart', array(
	'title'    => esc_html__( 'Shopping Cart', 'healsoul' ),
	'panel'    => $panel,
	'priority' => $priority ++,
) );
