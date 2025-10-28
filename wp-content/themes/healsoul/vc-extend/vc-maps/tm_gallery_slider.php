<?php

class WPBakeryShortCode_TM_Gallery_Slider extends WPBakeryShortCode {

	public function get_inline_css( $selector, $atts ) {
		global $healsoul_shortcode_lg_css;
		$image_tmp = '';

		if ( isset( $atts['image_rounded'] ) && $atts['image_rounded'] !== '' ) {
			$image_tmp .= Healsoul_Helper::get_css_prefix( 'border-radius', $atts['image_rounded'] );
		}

		if ( $image_tmp !== '' ) {
			$healsoul_shortcode_lg_css .= "$selector .grid-item { {$image_tmp} }";
		}

		Healsoul_VC::get_grid_css( $selector, $atts );

		Healsoul_VC::get_vc_spacing_css( $selector, $atts );
	}
}

$styling_tab = esc_html__( 'Styling', 'healsoul' );

vc_map( array(
	'name'     => esc_html__( 'Gallery Slider', 'healsoul' ),
	'base'     => 'tm_gallery_slider',
	'category' => HEALSOUL_VC_SHORTCODE_CATEGORY,
	'icon'     => 'insight-i insight-i-gallery',
	'params'   => array_merge( array(
		array(
			'heading'    => esc_html__( 'Images', 'healsoul' ),
			'type'       => 'attach_images',
			'param_name' => 'images',
		),
		array(
			'heading'    => esc_html__( 'Image Size', 'healsoul' ),
			'type'       => 'dropdown',
			'param_name' => 'image_size',
			'value'      => array(
				esc_html__( 'Full', 'healsoul' )     => 'full',
				esc_html__( 'Custom', 'healsoul' )   => 'custom',
				esc_html__( '1170x680', 'healsoul' ) => '1170x680',
			),
			'std'        => '1170x680',
		),
		array(
			'heading'          => esc_html__( 'Image Width', 'healsoul' ),
			'type'             => 'number',
			'param_name'       => 'image_size_width',
			'min'              => 0,
			'max'              => 1920,
			'step'             => 10,
			'suffix'           => 'px',
			'dependency'       => array(
				'element' => 'image_size',
				'value'   => array( 'custom' ),
			),
			'edit_field_class' => 'vc_col-sm-6 col-break',
		),
		array(
			'heading'          => esc_html__( 'Image Height', 'healsoul' ),
			'type'             => 'number',
			'param_name'       => 'image_size_height',
			'min'              => 0,
			'max'              => 1920,
			'step'             => 10,
			'suffix'           => 'px',
			'dependency'       => array(
				'element' => 'image_size',
				'value'   => array( 'custom' ),
			),
			'edit_field_class' => 'vc_col-sm-6',
		),


		Healsoul_VC::extra_class_field(),
	), Healsoul_VC::get_vc_spacing_tab() ),
) );

