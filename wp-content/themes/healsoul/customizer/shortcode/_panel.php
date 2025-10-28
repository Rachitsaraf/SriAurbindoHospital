<?php
$panel    = 'shortcode';
$priority = 1;

Healsoul_Kirki::add_section( 'shortcode_animation', array(
	'title'    => esc_html__( 'Animation', 'healsoul' ),
	'panel'    => $panel,
	'priority' => $priority ++,
) );
