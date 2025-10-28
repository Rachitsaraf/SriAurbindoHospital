<?php
$section  = 'top_bar';
$priority = 1;
$prefix   = 'top_bar_';

Healsoul_Kirki::add_field( 'theme', array(
	'type'     => 'select',
	'settings' => 'global_top_bar',
	'label'    => esc_html__( 'Default Top Bar', 'healsoul' ),
	'section'  => $section,
	'priority' => $priority ++,
	'default'  => '12',
	'choices'  => Healsoul_Helper::get_top_bar_list(),
) );
