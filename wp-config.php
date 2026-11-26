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
define( 'DB_NAME', 'buckzy_wp' );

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
define( 'AUTH_KEY',         'lUXOc#jY^shMb_h<_L>f0}3fd]>pm1AYZy^Os^7^--*CqLvT):Sv6gr2]LV(M(9s' );
define( 'SECURE_AUTH_KEY',  'BZ5sXdO3fD9Av]opuFR#hc*pjP%G1[3afCLW-Lr]5%mcmw+&[}.:ApHMG2S;[472' );
define( 'LOGGED_IN_KEY',    'm!NO,hE4^?/5a&nh7-MDgF=J{4CK/y4h9Um/eeYSUB[>;F1?Z0=[J.Omk~95tt6@' );
define( 'NONCE_KEY',        '[)Og;9^_nCvd!DQ2*L>E{c>GoJRi~*HV!4oB3@S8v@|%S9&AHa,QJCkx+P-1b7cl' );
define( 'AUTH_SALT',        '+Ilt|R0%0A+iwR%>(ddS?EO~G9Z9LGIDnq[1U&A8tj!SK1!aI9ynF-XF<2ko+6[P' );
define( 'SECURE_AUTH_SALT', ')<huWT!]MyO5ySHM_i4^d7[XCD?qK~Lqjd;x@lw&6CpmA:U&]%kmLSp&DyvC_Q52' );
define( 'LOGGED_IN_SALT',   '1;s<neQ;FC;lg8WY1f1O+1,*isH|DW)Mi<|+(BC>%fv0n<8Q?dOIvbB{JesE>3+u' );
define( 'NONCE_SALT',       '|FeC{/tvr|6y:U6B(]wpP_sNA;A&El/jFkkF+SSz+&a}qK/C2Lr+k;2dLU<NLn6G' );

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
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );
define( 'WP_ENVIRONMENT_TYPE', 'local' );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
