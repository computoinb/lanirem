<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the
 * installation. You don't have to use the web site, you can
 * copy this file to "wp-config.php" and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * MySQL settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** MySQL settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'lanirem' );

/** MySQL database username */
define( 'DB_USER', 'wp_user' );

/** MySQL database password */
define( 'DB_PASSWORD', 'W0rdpreZZ#' );

/** MySQL hostname */
define( 'DB_HOST', 'localhost' );

/** Database Charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The Database Collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/** RMO FTP **/
define('FTP_USER', 'wp_user');
define('FTP_PASS', 'W0rdpreZZ#');
define('FTP_HOST', 'localhost');
define('FTP_SSL', false);

/**#@+
 * Authentication Unique Keys and Salts.
 *
 * Change these to different unique phrases!
 * You can generate these using the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}
 * You can change these at any point in time to invalidate all existing cookies. This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'H%@IWKk+=N2-s5g$)zo><iL7{p&>ap]hZ/crXkmX{mH6s5Hk1uMAqYK@MjsgWg;c' );
define( 'SECURE_AUTH_KEY',  'm&1 ]PWXkL_Z$Al> [ov5x8b~t{(!1f>Qi?B1W9$fvvp+ H[>TQ9Ui~X$`MG$J48' );
define( 'LOGGED_IN_KEY',    '6%5.Ijb% m}o?_$s0rK?Wf5sSoyR/r4fT&[VW{>K^*jrJ0k|q>Gy>SyV&&VTM9tt' );
define( 'NONCE_KEY',        ',n,$|t0b=Y{H{P%T:*%=F`:i2@7JB_6sh{SX1!VAgvtp)eW8,L0PPR,,b.j1v~L>' );
define( 'AUTH_SALT',        '2,TRQhZ&#~xOlafZ=%7%mJpL0R3Xu.]AQoPl]R[1Klg(S;I3;akR,DJR(n/cfQ(Z' );
define( 'SECURE_AUTH_SALT', '1)heJusOg,uJ,-/:TLJK}4q?Sh7?[/]5hGK]6%pny6SO;JD^5ytq/`G?t*PCr)|U' );
define( 'LOGGED_IN_SALT',   'lRr AGma}Ttk2!=j?b0n R&_=HhDC0GH9q7--`C{vte_9Q85FaoBV6Z}1z/el?s|' );
define( 'NONCE_SALT',       '9sW~<,5}-v=@,;X~$byJ>cHV8A7l45ihP&LzVAQJIh52RkZI9u{+J-uD_Pbz!%PT' );

/**#@-*/

/**
 * WordPress Database Table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
define( 'WP_DEBUG', false );

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
