<?php

class WPBakeryShortCode_TM_Social_Networks extends WPBakeryShortCode {

	public function get_inline_css( $selector, $atts ) {
		global $healsoul_shortcode_lg_css;
		global $healsoul_shortcode_md_css;
		global $healsoul_shortcode_sm_css;
		global $healsoul_shortcode_xs_css;

		$tmp = $link_css = $link_hover_css = $icon_css = $icon_hover_css = $text_css = $text_hover_css = '';
		extract( $atts );

		$icon_css       .= Healsoul_Helper::get_shortcode_css_color_inherit( 'color', $atts['icon_color'], $atts['custom_icon_color'] );
		$icon_hover_css .= Healsoul_Helper::get_shortcode_css_color_inherit( 'color', $atts['icon_hover_color'], $atts['custom_icon_hover_color'] );
		$text_css       .= Healsoul_Helper::get_shortcode_css_color_inherit( 'color', $atts['text_color'], $atts['custom_text_color'] );
		$text_hover_css .= Healsoul_Helper::get_shortcode_css_color_inherit( 'color', $atts['text_hover_color'], $atts['custom_text_hover_color'] );
		$link_css       .= Healsoul_Helper::get_shortcode_css_color_inherit( 'border-color', $atts['border_color'], $atts['custom_border_color'] );
		$link_hover_css .= Healsoul_Helper::get_shortcode_css_color_inherit( 'border-color', $atts['border_hover_color'], $atts['custom_border_hover_color'] );
		$link_css       .= Healsoul_Helper::get_shortcode_css_color_inherit( 'background-color', $atts['background_color'], $atts['custom_background_color'] );
		$link_hover_css .= Healsoul_Helper::get_shortcode_css_color_inherit( 'background-color', $atts['background_hover_color'], $atts['custom_background_hover_color'] );

		if ( $atts['align'] !== '' ) {
			$tmp .= "text-align: {$atts['align']};";
		}

		if ( $atts['md_align'] !== '' ) {
			$healsoul_shortcode_md_css .= "$selector { text-align: {$atts['md_align']} }";
		}

		if ( $atts['sm_align'] !== '' ) {
			$healsoul_shortcode_sm_css .= "$selector { text-align: {$atts['sm_align']} }";
		}

		if ( $atts['xs_align'] !== '' ) {
			$healsoul_shortcode_xs_css .= "$selector { text-align: {$atts['xs_align']} }";
		}

		if ( isset( $atts['icon_font_size'] ) ) {
			Healsoul_VC::get_responsive_css( array(
				'element' => "$selector .link-icon",
				'atts'    => array(
					'font-size' => array(
						'media_str' => $atts['icon_font_size'],
						'unit'      => 'px',
					),
				),
			) );
		}

		if ( isset( $atts['title_font_size'] ) ) {
			Healsoul_VC::get_responsive_css( array(
				'element' => "$selector .link-text",
				'atts'    => array(
					'font-size' => array(
						'media_str' => $atts['title_font_size'],
						'unit'      => 'px',
					),
				),
			) );
		}

		if ( $tmp !== '' ) {
			$healsoul_shortcode_lg_css .= "$selector { $tmp }";
		}

		if ( $icon_css !== '' ) {
			$healsoul_shortcode_lg_css .= "$selector .link-icon { $icon_css }";
		}

		if ( $icon_hover_css !== '' ) {
			$healsoul_shortcode_lg_css .= "$selector .item:hover .link-icon { $icon_hover_css }";
		}

		if ( $text_css !== '' ) {
			$healsoul_shortcode_lg_css .= "$selector .link-text { $text_css }";
		}

		if ( $text_hover_css !== '' ) {
			$healsoul_shortcode_lg_css .= "$selector .item:hover .link-text { $text_hover_css }";
		}

		if ( $link_css !== '' ) {
			$healsoul_shortcode_lg_css .= "$selector .link { $link_css }";
		}

		if ( $link_hover_css !== '' ) {
			$healsoul_shortcode_lg_css .= "$selector .item:hover .link { $link_hover_css }";
		}
	}
}

$color_tab   = esc_html__( 'Color', 'healsoul' );
$styling_tab = esc_html__( 'Styling', 'healsoul' );

vc_map( array(
	'name'                      => esc_html__( 'Social Networks', 'healsoul' ),
	'base'                      => 'tm_social_networks',
	'category'                  => HEALSOUL_VC_SHORTCODE_CATEGORY,
	'icon'                      => 'insight-i insight-i-social-networks',
	'allowed_container_element' => 'vc_row',
	'params'                    => array_merge( array(
		array(
			'heading'     => esc_html__( 'Style', 'healsoul' ),
			'type'        => 'dropdown',
			'param_name'  => 'style',
			'admin_label' => true,
			'value'       => array(
				esc_html__( 'Icons', 'healsoul' )                 => 'icons',
				esc_html__( 'Large Icons', 'healsoul' )           => 'large-icons',
				esc_html__( 'Solid Square Icon', 'healsoul' )     => 'solid-square-icon',
				esc_html__( 'Solid Rounded Icon', 'healsoul' )    => 'solid-rounded-icon',
				esc_html__( 'Solid Rounded Icon 02', 'healsoul' ) => 'solid-rounded-icon-02',
				esc_html__( 'Title', 'healsoul' )                 => 'title',
				esc_html__( 'Icon + Title', 'healsoul' )          => 'icon-title',
				esc_html__( 'Rounded Icon + Title', 'healsoul' )  => 'rounded-icon-title',
			),
			'std'         => 'icons',
		),
		array(
			'heading'     => esc_html__( 'Layout', 'healsoul' ),
			'type'        => 'dropdown',
			'param_name'  => 'layout',
			'admin_label' => true,
			'value'       => array(
				esc_html__( 'Inline', 'healsoul' )    => 'inline',
				esc_html__( 'List', 'healsoul' )      => 'list',
				esc_html__( '2 Columns', 'healsoul' ) => 'two-columns',
			),
			'std'         => 'inline',
		),

	), Healsoul_VC::get_alignment_fields(), array(
		array(
			'heading'    => esc_html__( 'Open link in a new tab', 'healsoul' ),
			'type'       => 'checkbox',
			'param_name' => 'target',
			'value'      => array(
				esc_html__( 'Yes', 'healsoul' ) => '1',
			),
			'std'        => '1',
		),
		array(
			'heading'    => esc_html__( 'Show tooltip as item title', 'healsoul' ),
			'type'       => 'checkbox',
			'param_name' => 'tooltip_enable',
			'value'      => array(
				esc_html__( 'Yes', 'healsoul' ) => '1',
			),
		),
		array(
			'heading'    => esc_html__( 'Tooltip position', 'healsoul' ),
			'type'       => 'dropdown',
			'param_name' => 'tooltip_position',
			'value'      => array(
				esc_html__( 'Top', 'healsoul' )    => 'top',
				esc_html__( 'Right', 'healsoul' )  => 'right',
				esc_html__( 'Bottom', 'healsoul' ) => 'bottom',
				esc_html__( 'Left', 'healsoul' )   => 'left',
			),
			'std'        => 'top',
			'dependency' => array(
				'element' => 'tooltip_enable',
				'value'   => '1',
			),
		),
		array(
			'heading'    => esc_html__( 'Tooltip skin', 'healsoul' ),
			'type'       => 'dropdown',
			'param_name' => 'tooltip_skin',
			'value'      => array(
				esc_html__( 'Default', 'healsoul' ) => '',
				esc_html__( 'Primary', 'healsoul' ) => 'primary',
			),
			'std'        => '',
			'dependency' => array(
				'element' => 'tooltip_enable',
				'value'   => '1',
			),
		),
		Healsoul_VC::extra_class_field(),
		array(
			'group'      => esc_html__( 'Items', 'healsoul' ),
			'heading'    => esc_html__( 'Items', 'healsoul' ),
			'type'       => 'param_group',
			'param_name' => 'items',
			'params'     => array_merge( array(
				array(
					'heading'     => esc_html__( 'Title', 'healsoul' ),
					'type'        => 'textfield',
					'param_name'  => 'title',
					'admin_label' => true,
				),
				array(
					'heading'    => esc_html__( 'Link', 'healsoul' ),
					'type'       => 'textfield',
					'param_name' => 'link',
				),
			), Healsoul_VC::icon_libraries_no_depend() ),

			'value' => rawurlencode( wp_json_encode( array(
				array(
					'title'     => esc_html__( 'Twitter', 'healsoul' ),
					'link'      => '#',
					'icon_type' => 'fontawesome5',
					'icon_ion'  => 'fab fa-twitter',
				),
				array(
					'title'     => esc_html__( 'Facebook', 'healsoul' ),
					'link'      => '#',
					'icon_type' => 'fontawesome5',
					'icon_ion'  => 'fab fa-facebook-f',
				),
				array(
					'title'     => esc_html__( 'Vimeo', 'healsoul' ),
					'link'      => '#',
					'icon_type' => 'fontawesome5',
					'icon_ion'  => 'fab fa-vimeo-v',
				),
				array(
					'title'     => esc_html__( 'Linkedin', 'healsoul' ),
					'link'      => '#',
					'icon_type' => 'fontawesome5',
					'icon_ion'  => 'fab fa-linkedin-in',
				),
				array(
					'title'     => esc_html__( 'Skype', 'healsoul' ),
					'link'      => '#',
					'icon_type' => 'fontawesome5',
					'icon_ion'  => 'fab fa-skype',
				),
			) ) ),

		),
		array(
			'group'       => $styling_tab,
			'heading'     => esc_html__( 'Icon Font Size', 'healsoul' ),
			'type'        => 'number_responsive',
			'param_name'  => 'icon_font_size',
			'min'         => 8,
			'suffix'      => 'px',
			'media_query' => array(
				'lg' => '',
				'md' => '',
				'sm' => '',
				'xs' => '',
			),
		),
		array(
			'group'       => $styling_tab,
			'heading'     => esc_html__( 'Title Font Size', 'healsoul' ),
			'type'        => 'number_responsive',
			'param_name'  => 'title_font_size',
			'min'         => 8,
			'suffix'      => 'px',
			'media_query' => array(
				'lg' => '',
				'md' => '',
				'sm' => '',
				'xs' => '',
			),
		),
		array(
			'group'            => $color_tab,
			'heading'          => esc_html__( 'Icon color', 'healsoul' ),
			'type'             => 'dropdown',
			'param_name'       => 'icon_color',
			'value'            => array(
				esc_html__( 'Default color', 'healsoul' )   => '',
				esc_html__( 'Primary color', 'healsoul' )   => 'primary',
				esc_html__( 'Secondary color', 'healsoul' ) => 'secondary',
				esc_html__( 'Third Color', 'healsoul' )     => 'third',
				esc_html__( 'Custom color', 'healsoul' )    => 'custom',
			),
			'std'              => '',
			'edit_field_class' => 'vc_col-sm-6 col-break',
		),
		array(
			'group'            => $color_tab,
			'heading'          => esc_html__( 'Custom icon color', 'healsoul' ),
			'type'             => 'colorpicker',
			'param_name'       => 'custom_icon_color',
			'dependency'       => array(
				'element' => 'icon_color',
				'value'   => 'custom',
			),
			'std'              => '#fff',
			'edit_field_class' => 'vc_col-sm-6',
		),
		array(
			'group'            => $color_tab,
			'heading'          => esc_html__( 'Icon hover color', 'healsoul' ),
			'type'             => 'dropdown',
			'param_name'       => 'icon_hover_color',
			'value'            => array(
				esc_html__( 'Default color', 'healsoul' )   => '',
				esc_html__( 'Primary color', 'healsoul' )   => 'primary',
				esc_html__( 'Secondary color', 'healsoul' ) => 'secondary',
				esc_html__( 'Third Color', 'healsoul' )     => 'third',
				esc_html__( 'Custom color', 'healsoul' )    => 'custom',
			),
			'std'              => '',
			'edit_field_class' => 'vc_col-sm-6 col-break',
		),
		array(
			'group'            => $color_tab,
			'heading'          => esc_html__( 'Custom icon hover color', 'healsoul' ),
			'type'             => 'colorpicker',
			'param_name'       => 'custom_icon_hover_color',
			'dependency'       => array(
				'element' => 'icon_hover_color',
				'value'   => 'custom',
			),
			'std'              => '#fff',
			'edit_field_class' => 'vc_col-sm-6',
		),
		array(
			'group'            => $color_tab,
			'heading'          => esc_html__( 'Text color', 'healsoul' ),
			'type'             => 'dropdown',
			'param_name'       => 'text_color',
			'value'            => array(
				esc_html__( 'Default color', 'healsoul' )   => '',
				esc_html__( 'Primary color', 'healsoul' )   => 'primary',
				esc_html__( 'Secondary color', 'healsoul' ) => 'secondary',
				esc_html__( 'Third Color', 'healsoul' )     => 'third',
				esc_html__( 'Custom color', 'healsoul' )    => 'custom',
			),
			'std'              => '',
			'edit_field_class' => 'vc_col-sm-6 col-break',
		),
		array(
			'group'            => $color_tab,
			'heading'          => esc_html__( 'Custom text color', 'healsoul' ),
			'type'             => 'colorpicker',
			'param_name'       => 'custom_text_color',
			'dependency'       => array(
				'element' => 'text_color',
				'value'   => array( 'custom' ),
			),
			'std'              => '#fff',
			'edit_field_class' => 'vc_col-sm-6',
		),
		array(
			'group'            => $color_tab,
			'heading'          => esc_html__( 'Text hover color', 'healsoul' ),
			'type'             => 'dropdown',
			'param_name'       => 'text_hover_color',
			'value'            => array(
				esc_html__( 'Default color', 'healsoul' )   => '',
				esc_html__( 'Primary color', 'healsoul' )   => 'primary',
				esc_html__( 'Secondary color', 'healsoul' ) => 'secondary',
				esc_html__( 'Third Color', 'healsoul' )     => 'third',
				esc_html__( 'Custom color', 'healsoul' )    => 'custom',
			),
			'std'              => '',
			'edit_field_class' => 'vc_col-sm-6 col-break',
		),
		array(
			'group'            => $color_tab,
			'heading'          => esc_html__( 'Custom text hover color', 'healsoul' ),
			'type'             => 'colorpicker',
			'param_name'       => 'custom_text_hover_color',
			'dependency'       => array(
				'element' => 'text_hover_color',
				'value'   => array( 'custom' ),
			),
			'std'              => '#fff',
			'edit_field_class' => 'vc_col-sm-6',
		),
		array(
			'group'            => $color_tab,
			'heading'          => esc_html__( 'Border color', 'healsoul' ),
			'type'             => 'dropdown',
			'param_name'       => 'border_color',
			'value'            => array(
				esc_html__( 'Default color', 'healsoul' )   => '',
				esc_html__( 'Primary color', 'healsoul' )   => 'primary',
				esc_html__( 'Secondary color', 'healsoul' ) => 'secondary',
				esc_html__( 'Third Color', 'healsoul' )     => 'third',
				esc_html__( 'Custom color', 'healsoul' )    => 'custom',
			),
			'std'              => '',
			'edit_field_class' => 'vc_col-sm-6 col-break',
		),
		array(
			'group'            => $color_tab,
			'heading'          => esc_html__( 'Custom border color', 'healsoul' ),
			'type'             => 'colorpicker',
			'param_name'       => 'custom_border_color',
			'dependency'       => array(
				'element' => 'border_color',
				'value'   => array( 'custom' ),
			),
			'std'              => '#fff',
			'edit_field_class' => 'vc_col-sm-6',
		),
		array(
			'group'            => $color_tab,
			'heading'          => esc_html__( 'Border hover color', 'healsoul' ),
			'type'             => 'dropdown',
			'param_name'       => 'border_hover_color',
			'value'            => array(
				esc_html__( 'Default color', 'healsoul' )   => '',
				esc_html__( 'Primary color', 'healsoul' )   => 'primary',
				esc_html__( 'Secondary color', 'healsoul' ) => 'secondary',
				esc_html__( 'Third Color', 'healsoul' )     => 'third',
				esc_html__( 'Custom color', 'healsoul' )    => 'custom',
			),
			'std'              => '',
			'edit_field_class' => 'vc_col-sm-6 col-break',
		),
		array(
			'group'            => $color_tab,
			'heading'          => esc_html__( 'Custom border hover color', 'healsoul' ),
			'type'             => 'colorpicker',
			'param_name'       => 'custom_border_hover_color',
			'dependency'       => array(
				'element' => 'border_hover_color',
				'value'   => array( 'custom' ),
			),
			'std'              => '#fff',
			'edit_field_class' => 'vc_col-sm-6',
		),
		array(
			'group'            => $color_tab,
			'heading'          => esc_html__( 'Background color', 'healsoul' ),
			'type'             => 'dropdown',
			'param_name'       => 'background_color',
			'value'            => array(
				esc_html__( 'Default color', 'healsoul' )   => '',
				esc_html__( 'Primary color', 'healsoul' )   => 'primary',
				esc_html__( 'Secondary color', 'healsoul' ) => 'secondary',
				esc_html__( 'Third color', 'healsoul' )     => 'third',
				esc_html__( 'Custom color', 'healsoul' )    => 'custom',
			),
			'std'              => '',
			'edit_field_class' => 'vc_col-sm-6 col-break',
		),
		array(
			'group'            => $color_tab,
			'heading'          => esc_html__( 'Custom background color', 'healsoul' ),
			'type'             => 'colorpicker',
			'param_name'       => 'custom_background_color',
			'dependency'       => array(
				'element' => 'background_color',
				'value'   => array( 'custom' ),
			),
			'std'              => '#fff',
			'edit_field_class' => 'vc_col-sm-6',
		),
		array(
			'group'            => $color_tab,
			'heading'          => esc_html__( 'Background hover color', 'healsoul' ),
			'type'             => 'dropdown',
			'param_name'       => 'background_hover_color',
			'value'            => array(
				esc_html__( 'Default color', 'healsoul' )   => '',
				esc_html__( 'Primary color', 'healsoul' )   => 'primary',
				esc_html__( 'Secondary color', 'healsoul' ) => 'secondary',
				esc_html__( 'Third Color', 'healsoul' )     => 'third',
				esc_html__( 'Custom color', 'healsoul' )    => 'custom',
			),
			'std'              => '',
			'edit_field_class' => 'vc_col-sm-6 col-break',
		),
		array(
			'group'            => $color_tab,
			'heading'          => esc_html__( 'Custom background hover color', 'healsoul' ),
			'type'             => 'colorpicker',
			'param_name'       => 'custom_background_hover_color',
			'dependency'       => array(
				'element' => 'background_hover_color',
				'value'   => array( 'custom' ),
			),
			'std'              => '#fff',
			'edit_field_class' => 'vc_col-sm-6',
		),
	) ),
) );
