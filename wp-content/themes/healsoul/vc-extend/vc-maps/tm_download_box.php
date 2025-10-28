<?php

class WPBakeryShortCode_TM_Download_Box extends WPBakeryShortCode {
	public function get_inline_css( $selector, $atts ) {
	}
}

vc_map( array(
	'name'                      => esc_html__( 'Download Box', 'healsoul' ),
	'base'                      => 'tm_download_box',
	'category'                  => HEALSOUL_VC_SHORTCODE_CATEGORY,
	'icon'                      => 'insight-i insight-i-icons',
	'allowed_container_element' => 'vc_row',
	'params'                    => array_merge( array(
		array(
			'heading'     => esc_html__( 'Style', 'healsoul' ),
			'type'        => 'dropdown',
			'param_name'  => 'style',
			'value'       => array(
				esc_html__( 'Style 01', 'healsoul' ) => '1',
				esc_html__( 'Style 02', 'healsoul' ) => '2',
			),
			'std'         => '1',
			'admin_label' => true,
		),
		Healsoul_VC::extra_class_field(),
		array(
			'heading'    => esc_html__( 'Items', 'healsoul' ),
			'type'       => 'param_group',
			'param_name' => 'items',
			'params'     => array(
				array(
					'heading'     => esc_html__( 'Image', 'healsoul' ),
					'type'        => 'attach_image',
					'param_name'  => 'image',
					'admin_label' => true,
				),
				array(
					'heading'     => esc_html__( 'Heading', 'healsoul' ),
					'type'        => 'textfield',
					'param_name'  => 'heading',
					'admin_label' => true,
				),
				array(
					'heading'    => esc_html__( 'Link', 'healsoul' ),
					'type'       => 'vc_link',
					'param_name' => 'link',
				),
				array(
					'heading'     => esc_html__( 'File size', 'healsoul' ),
					'type'        => 'textfield',
					'param_name'  => 'size',
					'admin_label' => true,
				),
			),
		),
	) ),
) );
