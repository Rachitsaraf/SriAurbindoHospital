<?php

vc_add_params( 'vc_separator', array(
	array(
		'heading'     => esc_html__( 'Position', 'healsoul' ),
		'description' => esc_html__( 'Make the separator position absolute with column', 'healsoul' ),
		'type'        => 'dropdown',
		'param_name'  => 'position',
		'value'       => array(
			esc_html__( 'None', 'healsoul' )   => '',
			esc_html__( 'Top', 'healsoul' )    => 'top',
			esc_html__( 'Bottom', 'healsoul' ) => 'bottom',
		),
		'std'         => '',
	),
) );
