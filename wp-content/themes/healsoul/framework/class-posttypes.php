<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Content Block Class
 *
 * @package Core
 */
class Healsoul_Posttypes {

	/**
	 * The constructor.
	 */
	public function __construct() {
		add_action( 'init', array( $this, 'init' ), 9 );
	}

	public function init() {
		add_filter( 'insight_posttypes', array( $this, 'posttypes' ) );
		add_filter( 'insight_taxonomy', array( $this, 'taxonomies' ) );
	}

	public function posttypes() {

		if ( empty( $posttypes ) ) {
			$posttypes = array();
		}

		$posttypes['ic_caregiver'] = array(
			'labels'        => array(
				'name' => apply_filters( 'insight_caregiver_name', esc_html__( 'Caregiver', 'healsoul' ) ),
			),
			'public'        => true,
			'has_archive'   => true,
			'rewrite'       => array( 'slug' => apply_filters( 'insight_caregiver_slug', 'caregiver' ) ),
			'menu_position' => 4,
			'menu_icon'     => 'dashicons-clipboard',
			'show_ui'       => true,
			'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt' )
		);

		return $posttypes;
	}

	public function taxonomies() {

		if ( empty( $taxonomies ) ) {
			$taxonomies = array();
		}

		$taxonomies['ic_caregiver_location'] = array(
			array( 'ic_caregiver' ),
			array(
				'hierarchical' => true,
				'labels'       => array(
					'name' => apply_filters( 'insight_caregiver_location_name', esc_html__( 'Location', 'healsoul' ) ),
				),
				'show_ui'      => true,
				'query_var'    => true,
				'rewrite'      => array( 'slug' => apply_filters( 'insight_caregiver_location_slug', 'caregiver-location' ) ),
			)
		);

		$taxonomies['ic_caregiver_service'] = array(
			array( 'ic_caregiver' ),
			array(
				'hierarchical' => true,
				'labels'       => array(
					'name' => apply_filters( 'insight_caregiver_service_name', esc_html__( 'Service', 'healsoul' ) ),
				),
				'show_ui'      => true,
				'query_var'    => true,
				'rewrite'      => array( 'slug' => apply_filters( 'insight_caregiver_service_slug', 'caregiver-service' ) ),
			)
		);

		return $taxonomies;
	}

}

new Healsoul_Posttypes;
