<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'aurbindo' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'gVb*iI[5}vmMN2}#SD~ 9Up~p= t)9b{.-$*5D)Jy^CV#D#Uw6$Hqsx}r#Wu +[-' );
define( 'SECURE_AUTH_KEY',  'iebr8iC3Fs{LR>m8}00[fEm0WG0V{gH6+<M 75*(CsG~]}FIM*`SYDI|)8>fnf9n' );
define( 'LOGGED_IN_KEY',    '&OuhF/zFY!Gnyply69-`~=>*TBCbLhkF:wJB7s&PI1Xj1bgsM>H7uwk&F~/u+ i5' );
define( 'NONCE_KEY',        'fdbZe4[eW{].7VSF):Nv>qdcl=Gu)HJ-y{S[^b8c4-Dow/f$liR|;@?Ye:KDW[p]' );
define( 'AUTH_SALT',        '31i *VX.F[KTU!K</~ZdVcP#hQob>G8TSlLSkOGP;s`h.E?ZO>YvKKGxrIzGWH/<' );
define( 'SECURE_AUTH_SALT', 'yVx!KQ/o2`x5V,3_<.9Mm;e wkWt@zr3N7D``k?OPA/^><ve5=lg^ZJu=Od=J}<|' );
define( 'LOGGED_IN_SALT',   '/SNOG MwQlpk7VdwFb7$5|7(?~`Aw+`<Jvn37K[ZuDb$V>[^Uh.&/^ hIiZJzM{?' );
define( 'NONCE_SALT',       '7Us#g7A#@.Uj?x$=M?rIV3Y[$O>c@.0%5oK@-EMh1,/(([7IJRiEv9m(aP{6$!9 ' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
