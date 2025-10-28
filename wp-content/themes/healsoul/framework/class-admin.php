<?php
// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Do nothing if not an admin page
if ( ! is_admin() ) {
	return;
}

/**
 * Hook & filter that run only on admin pages.
 */
if ( ! class_exists( 'Healsoul_Admin' ) ) {
	class Healsoul_Admin {
		protected static $instance = null;

		public function __construct() {
			add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
		}

		public static function instance() {
			if ( null === self::$instance ) {
				self::$instance = new self();
			}

			return self::$instance;
		}

		/**
		 * Enqueue scrips & styles.
		 *
		 * @access public
		 */
		public function enqueue_scripts() {
			wp_enqueue_style( 'healsoul-admin', HEALSOUL_THEME_URI . '/assets/admin/css/style.css' );
			wp_enqueue_script( 'healsoul-admin', HEALSOUL_THEME_URI . '/assets/admin/js/admin.js', array( 'jquery' ), null, true );
		}
	}

	new Healsoul_Admin();
}
