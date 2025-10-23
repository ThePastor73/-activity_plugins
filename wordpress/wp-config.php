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
define( 'DB_NAME', 'wordpress' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'mysql' );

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
define( 'AUTH_KEY',         '^V>b^i52)h!M|U(F?&A2O.{vt:E>n(-;t-nZsJe (D~INc U;;Ak;6YY#^hIF0FB' );
define( 'SECURE_AUTH_KEY',  'a)/f{OG9ps]:8jPaxLf!{#}iP@-+50I2*T~Y|Y|d1._~V/d*$#L)[R7HtM>RhMr2' );
define( 'LOGGED_IN_KEY',    'nNeL~6jpqV`rhY@$T$;Oac@qTj)xduLJ[]68?YlGnz1PV*J}@y@wAFD0I0ta]=|G' );
define( 'NONCE_KEY',        'LW0nfdwWO$p(Cenkq@EbY.UXL3$k~P{gwAq~mwb]?Jfabj%*1_xV~4]-]up@#%/1' );
define( 'AUTH_SALT',        '.NoFdw}*P5VaBIHT{Emo1l8f:xtFz6CN/_rJBb?Xp.5J^Qi,iyH_~kL|{Mjl8T=|' );
define( 'SECURE_AUTH_SALT', '7m%2DTKutk.R+hRM#x(f;(V^cE[.d^jGbZsrbZ4@b#aapU&iAvg8ommQ@Z_p#. ~' );
define( 'LOGGED_IN_SALT',   'l3POIIhp3e;42wM#K~_&mK*)vnJke`TLa]Uy>Xe*!lQ?^N[kLM@m<pcNW[MAPCMb' );
define( 'NONCE_SALT',       'oJm:gfAl)M:EH4SK`%k2Q7fH5OCidM{t?KJ_1D{m&cUT/&ZJ9<y#8wQ,kJ3YY3B^' );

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
