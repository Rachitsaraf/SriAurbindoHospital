<?php
$panel    = 'blog';
$priority = 1;

Healsoul_Kirki::add_section( 'blog_archive', array(
	'title'    => esc_html__( 'Blog Archive', 'healsoul' ),
	'panel'    => $panel,
	'priority' => $priority ++,
) );

Healsoul_Kirki::add_section( 'blog_single', array(
	'title'    => esc_html__( 'Blog Single Post', 'healsoul' ),
	'panel'    => $panel,
	'priority' => $priority ++,
) );
