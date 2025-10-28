<?php

class WPBakeryShortCode_TM_Line_Chart extends WPBakeryShortCode {

	public function get_inline_css( $selector, $atts ) {
		Healsoul_VC::get_vc_spacing_css( $selector, $atts );
	}
}

$legend_tab = esc_html__( 'Tooltips and Legends', 'healsoul' );

vc_map( array(
	'name'                      => esc_html__( 'Line Chart', 'healsoul' ),
	'base'                      => 'tm_line_chart',
	'category'                  => HEALSOUL_VC_SHORTCODE_CATEGORY,
	'icon'                      => 'insight-i insight-i-accordion',
	'allowed_container_element' => 'vc_row',
	'params'                    => array_merge( array(
		array(
			'heading'     => esc_html__( 'X axis labels', 'healsoul' ),
			'description' => esc_html__( 'List of labels for X axis (separate labels with ";").', 'healsoul' ),
			'type'        => 'textfield',
			'param_name'  => 'labels',
			'std'         => 'Jul; Aug; Sep; Oct; Nov; Dec',
		),
		array(
			'heading'    => esc_html__( 'Datasets', 'healsoul' ),
			'type'       => 'param_group',
			'param_name' => 'datasets',
			'params'     => array(
				array(
					'heading'     => esc_html__( 'Title', 'healsoul' ),
					'description' => esc_html__( 'Dataset title used in tooltips and legends.', 'healsoul' ),
					'type'        => 'textfield',
					'param_name'  => 'title',
					'admin_label' => true,
				),
				array(
					'heading'     => esc_html__( 'Values', 'healsoul' ),
					'description' => esc_html__( 'text format for the tooltip (available placeholders: {d} dataset title, {x} X axis label, {y} Y axis value)', 'healsoul' ),
					'type'        => 'textfield',
					'param_name'  => 'values',
				),
				array(
					'heading'    => esc_html__( 'Dataset Color', 'healsoul' ),
					'type'       => 'colorpicker',
					'param_name' => 'color',
				),
				array(
					'heading'     => esc_html__( 'Area filling', 'healsoul' ),
					'description' => esc_html__( 'How to fill the area below the line', 'healsoul' ),
					'type'        => 'dropdown',
					'param_name'  => 'fill',
					'value'       => array(
						esc_html__( 'Custom', 'healsoul' ) => 'custom',
						esc_html__( 'None', 'healsoul' )   => 'none',
					),
					'std'         => 'none',
				),
				array(
					'heading'    => esc_html__( 'Fill Color', 'healsoul' ),
					'type'       => 'colorpicker',
					'param_name' => 'fill_color',
					'dependency' => array(
						'element' => 'fill',
						'value'   => array( 'custom' ),
					),
				),
				array(
					'type'       => 'dropdown',
					'param_name' => 'point_style',
					'heading'    => esc_html__( 'Point Style', 'healsoul' ),
					'value'      => array(
						esc_html__( 'none', 'healsoul' )              => 'none',
						esc_html__( 'circle', 'healsoul' )            => 'circle',
						esc_html__( 'triangle', 'healsoul' )          => 'triangle',
						esc_html__( 'rectangle', 'healsoul' )         => 'rect',
						esc_html__( 'rotated rectangle', 'healsoul' ) => 'rectRot',
						esc_html__( 'cross', 'healsoul' )             => 'cross',
						esc_html__( 'rotated cross', 'healsoul' )     => 'crossRot',
						esc_html__( 'star', 'healsoul' )              => 'star',
					),
					'std'        => 'circle',
				),
				array(
					'type'       => 'dropdown',
					'param_name' => 'line_type',
					'heading'    => esc_html__( 'Line type', 'healsoul' ),
					'value'      => array(
						esc_html__( 'normal', 'healsoul' )  => 'normal',
						esc_html__( 'stepped', 'healsoul' ) => 'step',
					),
					'std'        => 'normal',
				),
				array(
					'type'       => 'dropdown',
					'param_name' => 'line_style',
					'heading'    => esc_html__( 'Line style', 'healsoul' ),
					'value'      => array(
						esc_html__( 'solid', 'healsoul' )  => 'solid',
						esc_html__( 'dashed', 'healsoul' ) => 'dashed',
						esc_html__( 'dotted', 'healsoul' ) => 'dotted',
					),
					'std'        => 'solid',
				),
				array(
					'heading'     => esc_html__( 'Thickness', 'healsoul' ),
					'description' => esc_html__( 'line and points thickness', 'healsoul' ),
					'type'        => 'dropdown',
					'param_name'  => 'thickness',
					'value'       => array(
						esc_html__( 'thin', 'healsoul' )    => 'thin',
						esc_html__( 'normal', 'healsoul' )  => 'normal',
						esc_html__( 'thick', 'healsoul' )   => 'thick',
						esc_html__( 'thicker', 'healsoul' ) => 'thicker',
					),
					'std'         => 'normal',
				),
				array(
					'heading'     => esc_html__( 'Line tension', 'healsoul' ),
					'description' => esc_html__( 'tension of the line ( 100 for a straight line )', 'healsoul' ),
					'type'        => 'number',
					'param_name'  => 'line_tension',
					'std'         => 10,
					'min'         => 0,
					'max'         => 100,
					'step'        => 1,
				),
			),
			'value'      => rawurlencode( wp_json_encode( array(
				array(
					'title'        => esc_html__( 'Item 01', 'healsoul' ),
					'values'       => '15; 10; 22; 19; 23; 17',
					'color'        => 'rgba(105, 59, 255, 0.55)',
					'fill'         => 'none',
					'thickness'    => 'normal',
					'point_style'  => 'circle',
					'line_style'   => 'solid',
					'line_tension' => 10,

				),
				array(
					'title'        => esc_html__( 'Item 02', 'healsoul' ),
					'values'       => '34; 38; 35; 33; 37; 40',
					'color'        => 'rgba(0, 110, 253, 0.56)',
					'fill'         => 'none',
					'thickness'    => 'normal',
					'point_style'  => 'circle',
					'line_style'   => 'solid',
					'line_tension' => 10,
				),
			) ) ),
		),
		Healsoul_VC::extra_class_field(),
		array(
			'group'      => $legend_tab,
			'heading'    => esc_html__( 'Enable legends', 'healsoul' ),
			'type'       => 'checkbox',
			'param_name' => 'legend',
			'value'      => array(
				esc_html__( 'Yes', 'healsoul' ) => '1',
			),
			'std'        => '1',
		),
		array(
			'group'      => $legend_tab,
			'heading'    => esc_html__( 'Legends Style', 'healsoul' ),
			'type'       => 'dropdown',
			'param_name' => 'legend_style',
			'value'      => array(
				esc_html__( 'Normal', 'healsoul' )          => 'normal',
				esc_html__( 'Use Point Style', 'healsoul' ) => 'point',
			),
			'std'        => 'normal',
		),
		array(
			'group'      => $legend_tab,
			'heading'    => esc_html__( 'Legends Position', 'healsoul' ),
			'type'       => 'dropdown',
			'param_name' => 'legend_position',
			'value'      => array(
				esc_html__( 'Top', 'healsoul' )    => 'top',
				esc_html__( 'Right', 'healsoul' )  => 'right',
				esc_html__( 'Bottom', 'healsoul' ) => 'bottom',
				esc_html__( 'Left', 'healsoul' )   => 'left',
			),
			'std'        => 'bottom',
		),
		array(
			'group'       => $legend_tab,
			'heading'     => esc_html__( 'Click on legends', 'healsoul' ),
			'description' => esc_html__( 'Hide dataset on click on legend', 'healsoul' ),
			'type'        => 'checkbox',
			'param_name'  => 'legend_onclick',
			'value'       => array(
				esc_html__( 'Yes', 'healsoul' ) => '1',
			),
			'std'         => '1',
		),
		array(
			'group'      => esc_html__( 'Chart Options', 'healsoul' ),
			'heading'    => esc_html__( 'Aspect Ratio', 'healsoul' ),
			'type'       => 'dropdown',
			'param_name' => 'aspect_ratio',
			'value'      => array(
				'1:1'  => '1:1',
				'21:9' => '21:9',
				'16:9' => '16:9',
				'4:3'  => '4:3',
				'3:4'  => '3:4',
				'9:16' => '9:16',
				'9:21' => '9:21',
			),
			'std'        => '4:3',
		),
	), Healsoul_VC::get_vc_spacing_tab() ),
) );
