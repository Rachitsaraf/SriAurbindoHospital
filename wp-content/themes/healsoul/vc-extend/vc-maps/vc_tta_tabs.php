<?php
$_color_field                                                = WPBMap::getParam( 'vc_tta_tabs', 'color' );
$_color_field['value'][ esc_html__( 'Primary', 'healsoul' ) ] = 'primary';
$_color_field['std']                                         = 'primary';
vc_update_shortcode_param( 'vc_tta_tabs', $_color_field );

vc_update_shortcode_param( 'vc_tta_tabs', array(
	'param_name' => 'style',
	'value'      => array(
		esc_html__( 'Healsoul 01', 'healsoul' ) => 'healsoul-01',
		esc_html__( 'Healsoul 02', 'healsoul' ) => 'healsoul-02',
		esc_html__( 'Healsoul 03', 'healsoul' ) => 'healsoul-03',
		esc_html__( 'Classic', 'healsoul' )    => 'classic',
		esc_html__( 'Modern', 'healsoul' )     => 'modern',
		esc_html__( 'Flat', 'healsoul' )       => 'flat',
		esc_html__( 'Outline', 'healsoul' )    => 'outline',
	),
) );
