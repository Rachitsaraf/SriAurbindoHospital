<?php
$panel    = 'caregiver';
$priority = 1;

Healsoul_Kirki::add_section( 'archive_caregiver', array(
	'title'    => esc_html__( 'Caregiver Archive', 'healsoul' ),
	'panel'    => $panel,
	'priority' => $priority ++,
) );