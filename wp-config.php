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
define( 'DB_NAME', 'practicalportfolio' );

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
define( 'AUTH_KEY',         ':?9_.2:puW~pmsIj3eB21,lkVA-Y:O,Wc)WiKz.caOm:GOoF#lY-Bt]KOGzps |$' );
define( 'SECURE_AUTH_KEY',  'e_)qS_?INc`43}3xAn}9cQnf~kzE,BZKcTN6A5_mN:N0vwZ!6Je6FM5AfAp}xt[e' );
define( 'LOGGED_IN_KEY',    'd9(x<@/hX4[;Zqn2r(FS%`~W|%q?UC!7plz?Uiy7g9Z9[VbQ{jO%Lyh1y!ARq=jS' );
define( 'NONCE_KEY',        'k6L0Fd.B#>>ed3*$KQD&jR6yMWL7A}lOhZ&?}CxLXZOD+ouv<SJKJ;{|zdlbFn!G' );
define( 'AUTH_SALT',        't:c&CV+zj-&J$y m.1kMY~3@K07bkL2 QFb(=Pp18lJ8J8YU[40+uTGT<G#iG<XI' );
define( 'SECURE_AUTH_SALT', 'GAOu_9bPu^y/s0dmt ^By)xh2DXF~u ;&=JG;i[1BA+V7;d70fd-O-7@P_a=uiCG' );
define( 'LOGGED_IN_SALT',   'je^ ?|-oY+z%R=[_t[!Z{%XZ4sO707.KObYn/qOwA(nJJ!]g*j>1TNVXpteQ+. C' );
define( 'NONCE_SALT',       '0im0*7*PuIL?qK].E4jL2E$RI8`V@mzA;h}MP:?XWf=<Yw#dJSU *04%sK6@KFi!' );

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
