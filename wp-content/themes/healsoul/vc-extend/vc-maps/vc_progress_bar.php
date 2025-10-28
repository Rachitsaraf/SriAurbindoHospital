<?php
vc_map_update( 'vc_progress_bar', array(
	'category' => HEALSOUL_VC_SHORTCODE_CATEGORY,
	'icon'     => 'insight-i insight-i-processbar',
) );

vc_remove_param( 'vc_progress_bar', 'bgcolor' );
vc_remove_param( 'vc_progress_bar', 'custombgcolor' );
vc_remove_param( 'vc_progress_bar', 'customtxtcolor' );
vc_remove_param( 'vc_progress_bar', 'values' );
vc_remove_param( 'vc_progress_bar', 'css' );
vc_remove_param( 'vc_progress_bar', 'title' );

$weight = 100;

vc_add_params( 'vc_progress_bar', array_merge( Healsoul_VC::get_vc_spacing_tab(), array(
	array(
		'heading'    => esc_html__( 'Style', 'healsoul' ),
		'type'       => 'dropdown',
		'param_name' => 'style',
		'value'      => array(
			esc_html__( '01', 'healsoul' ) => '1',
			esc_html__( '02', 'healsoul' ) => '2',
		),
		'std'        => '1',
		'weight'     => $weight --,
	),
	array(
		'heading'     => esc_html__( 'Bar height', 'healsoul' ),
		'description' => esc_html__( 'Controls the height of bar.', 'healsoul' ),
		'type'        => 'number',
		'param_name'  => 'bar_height',
		'std'         => 4,
		'min'         => 1,
		'max'         => 50,
		'step'        => 1,
		'suffix'      => 'px',
		'weight'      => $weight --,
	),
	array(
		'heading'    => esc_html__( 'Background Color', 'healsoul' ),
		'type'       => 'dropdown',
		'param_name' => 'background_color',
		'value'      => array(
			esc_html__( 'Default Color', 'healsoul' )   => '',
			esc_html__( 'Primary Color', 'healsoul' )   => 'primary',
			esc_html__( 'Secondary Color', 'healsoul' ) => 'secondary',
			esc_html__( 'Third Color', 'healsoul' )     => 'third',
			esc_html__( 'Custom Color', 'healsoul' )    => 'custom',
		),
		'std'        => '',
		'weight'     => $weight --,
	),
	array(
		'heading'    => esc_html__( 'Custom Background Color', 'healsoul' ),
		'type'       => 'colorpicker',
		'param_name' => 'custom_background_color',
		'dependency' => array(
			'element' => 'background_color',
			'value'   => array( 'custom' ),
		),
		'std'        => '#222',
		'weight'     => $weight --,
	),
	array(
		'heading'    => esc_html__( 'Track Color', 'healsoul' ),
		'type'       => 'dropdown',
		'param_name' => 'track_color',
		'value'      => array(
			esc_html__( 'Default Color', 'healsoul' )   => '',
			esc_html__( 'Primary Color', 'healsoul' )   => 'primary',
			esc_html__( 'Secondary Color', 'healsoul' ) => 'secondary',
			esc_html__( 'Third Color', 'healsoul' )     => 'third',
			esc_html__( 'Custom Color', 'healsoul' )    => 'custom',
		),
		'std'        => '',
		'weight'     => $weight --,
	),
	array(
		'heading'    => esc_html__( 'Custom Track Color', 'healsoul' ),
		'type'       => 'colorpicker',
		'param_name' => 'custom_track_color',
		'dependency' => array(
			'element' => 'track_color',
			'value'   => array( 'custom' ),
		),
		'std'        => '#ededed',
		'weight'     => $weight --,
	),
	array(
		'heading'    => esc_html__( 'Text Color', 'healsoul' ),
		'type'       => 'dropdown',
		'param_name' => 'text_color',
		'value'      => array(
			esc_html__( 'Default Color', 'healsoul' )   => '',
			esc_html__( 'Primary Color', 'healsoul' )   => 'primary',
			esc_html__( 'Secondary Color', 'healsoul' ) => 'secondary',
			esc_html__( 'Third Color', 'healsoul' )     => 'third',
			esc_html__( 'Custom Color', 'healsoul' )    => 'custom',
		),
		'std'        => '',
		'weight'     => $weight --,
	),
	array(
		'heading'    => esc_html__( 'Custom Text Color', 'healsoul' ),
		'type'       => 'colorpicker',
		'param_name' => 'custom_text_color',
		'dependency' => array(
			'element' => 'text_color',
			'value'   => array( 'custom' ),
		),
		'std'        => '#333',
		'weight'     => $weight --,
	),
	array(
		'heading'    => esc_html__( 'Units Color', 'healsoul' ),
		'type'       => 'dropdown',
		'param_name' => 'units_color',
		'value'      => array(
			esc_html__( 'Default Color', 'healsoul' )   => '',
			esc_html__( 'Primary Color', 'healsoul' )   => 'primary',
			esc_html__( 'Secondary Color', 'healsoul' ) => 'secondary',
			esc_html__( 'Third Color', 'healsoul' )     => 'third',
			esc_html__( 'Custom Color', 'healsoul' )    => 'custom',
		),
		'std'        => '',
		'weight'     => $weight --,
	),
	array(
		'heading'    => esc_html__( 'Custom Units Color', 'healsoul' ),
		'type'       => 'colorpicker',
		'param_name' => 'custom_units_color',
		'dependency' => array(
			'element' => 'units_color',
			'value'   => array( 'custom' ),
		),
		'std'        => '#333',
		'weight'     => $weight --,
	),
	array(
		'group'       => esc_html__( 'Items', 'healsoul' ),
		'type'        => 'param_group',
		'heading'     => esc_html__( 'Values', 'healsoul' ),
		'param_name'  => 'values',
		'description' => esc_html__( 'Enter values for graph - value, title and color.', 'healsoul' ),
		'value'       => rawurlencode( wp_json_encode( array(
			array(
				'label' => esc_html__( 'Development', 'healsoul' ),
				'value' => '90',
			),
			array(
				'label' => esc_html__( 'Design', 'healsoul' ),
				'value' => '80',
			),
			array(
				'label' => esc_html__( 'Marketing', 'healsoul' ),
				'value' => '70',
			),
		) ) ),
		'params'      => array(
			array(
				'type'        => 'textfield',
				'heading'     => esc_html__( 'Label', 'healsoul' ),
				'param_name'  => 'label',
				'description' => esc_html__( 'Enter text used as title of bar.', 'healsoul' ),
				'admin_label' => true,
			),
			array(
				'type'        => 'textfield',
				'heading'     => esc_html__( 'Value', 'healsoul' ),
				'param_name'  => 'value',
				'description' => esc_html__( 'Enter value of bar.', 'healsoul' ),
				'admin_label' => true,
			),
			array(
				'heading'    => esc_html__( 'Background Color', 'healsoul' ),
				'type'       => 'dropdown',
				'param_name' => 'background_color',
				'value'      => array(
					esc_html__( 'Default', 'healsoul' )         => '',
					esc_html__( 'Primary Color', 'healsoul' )   => 'primary',
					esc_html__( 'Secondary Color', 'healsoul' ) => 'secondary',
					esc_html__( 'Third Color', 'healsoul' )     => 'third',
					esc_html__( 'Custom Color', 'healsoul' )    => 'custom',
				),
				'std'        => '',
			),
			array(
				'heading'    => esc_html__( 'Custom Background Color', 'healsoul' ),
				'type'       => 'colorpicker',
				'param_name' => 'custom_background_color',
				'dependency' => array(
					'element' => 'background_color',
					'value'   => array( 'custom' ),
				),
				'std'        => '#222',
			),
			array(
				'heading'    => esc_html__( 'Track Color', 'healsoul' ),
				'type'       => 'dropdown',
				'param_name' => 'track_color',
				'value'      => array(
					esc_html__( 'Default', 'healsoul' )         => '',
					esc_html__( 'Primary Color', 'healsoul' )   => 'primary',
					esc_html__( 'Secondary Color', 'healsoul' ) => 'secondary',
					esc_html__( 'Third Color', 'healsoul' )     => 'third',
					esc_html__( 'Custom Color', 'healsoul' )    => 'custom',
				),
				'std'        => '',
			),
			array(
				'heading'    => esc_html__( 'Custom Track Color', 'healsoul' ),
				'type'       => 'colorpicker',
				'param_name' => 'custom_track_color',
				'dependency' => array(
					'element' => 'track_color',
					'value'   => array( 'custom' ),
				),
				'std'        => '#ededed',
			),
			array(
				'heading'    => esc_html__( 'Text Color', 'healsoul' ),
				'type'       => 'dropdown',
				'param_name' => 'text_color',
				'value'      => array(
					esc_html__( 'Default', 'healsoul' )         => '',
					esc_html__( 'Primary Color', 'healsoul' )   => 'primary',
					esc_html__( 'Secondary Color', 'healsoul' ) => 'secondary',
					esc_html__( 'Third Color', 'healsoul' )     => 'third',
					esc_html__( 'Custom Color', 'healsoul' )    => 'custom',
				),
				'std'        => '',
			),
			array(
				'heading'    => esc_html__( 'Custom Text Color', 'healsoul' ),
				'type'       => 'colorpicker',
				'param_name' => 'custom_text_color',
				'dependency' => array(
					'element' => 'text_color',
					'value'   => array( 'custom' ),
				),
				'std'        => '#333',
			),
		),
	),
) ) );
