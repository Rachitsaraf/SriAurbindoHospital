<?php

class WPBakeryShortCode_TM_Contact_Form_7 extends WPBakeryShortCode {

}

/**
 * Add Shortcode To Visual Composer
 */
$cf7 = get_posts( 'post_type="wpcf7_contact_form"&numberposts=-1' );

$contact_forms = array();
if ( $cf7 ) {
	foreach ( $cf7 as $cform ) {
		$contact_forms[ $cform->post_title ] = $cform->ID;
	}
} else {
	$contact_forms[ esc_html__( 'No contact forms found', 'healsoul' ) ] = 0;
}

vc_map( array(
	'name'                      => esc_html__( 'Contact Form 7', 'healsoul' ),
	'base'                      => 'tm_contact_form_7',
	'category'                  => HEALSOUL_VC_SHORTCODE_CATEGORY,
	'icon'                      => 'insight-i insight-i-contact-form-7',
	'allowed_container_element' => 'vc_row',
	'params'                    => array_merge( array(
		array(
			'type'        => 'dropdown',
			'heading'     => esc_html__( 'Form', 'healsoul' ),
			'param_name'  => 'id',
			'value'       => $contact_forms,
			'save_always' => true,
			'admin_label' => true,
			'description' => esc_html__( 'Choose previously created contact form from the drop down list.', 'healsoul' ),
		),
		array(
			'heading'     => esc_html__( 'Style', 'healsoul' ),
			'type'        => 'dropdown',
			'param_name'  => 'style',
			'admin_label' => true,
			'value'       => array(
				esc_html__( '01', 'healsoul' ) => '01',
				esc_html__( '02', 'healsoul' ) => '02',
				esc_html__( '03', 'healsoul' ) => '03',
				esc_html__( '04', 'healsoul' ) => '04',
				esc_html__( '05', 'healsoul' ) => '05',
			),
			'std'         => '01',
		),
		array(
			'heading'     => esc_html__( 'Form Box Style', 'healsoul' ),
			'type'        => 'dropdown',
			'param_name'  => 'wrap_style',
			'admin_label' => true,
			'value'       => array(
				esc_html__( 'None', 'healsoul' ) => '',
				esc_html__( '01', 'healsoul' )   => '01',
				esc_html__( '02', 'healsoul' )   => '02',
			),
			'std'         => '',
		),
		array(
			'heading'     => esc_html__( 'Gutter', 'healsoul' ),
			'type'        => 'dropdown',
			'param_name'  => 'gutter',
			'admin_label' => true,
			'value'       => array(
				esc_html__( 'Default 30px', 'healsoul' ) => '30',
				esc_html__( '20px', 'healsoul' ) => '20',
				esc_html__( '40px', 'healsoul' ) => '40',
			),
			'std'         => '30',
		),
		Healsoul_VC::extra_class_field(),
	), Healsoul_VC::get_custom_style_tab() ),
) );
