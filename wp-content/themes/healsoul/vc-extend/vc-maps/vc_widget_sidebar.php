<?php

vc_add_params( 'vc_widget_sidebar', array(
	array(
		'heading'    => esc_html__( 'Sidebar Position', 'healsoul' ),
		'type'       => 'dropdown',
		'param_name' => 'sidebar_position',
		'value'      => array(
			esc_html__( 'Left', 'healsoul' )  => 'left',
			esc_html__( 'Right', 'healsoul' ) => 'right',
		),
		'std'        => 'right',
	),
) );
