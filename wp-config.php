<?php
define( 'WP_CACHE', true );
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'u197809344_tapirDB' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define( 'AUTH_KEY',          'PJZM859Ol. jJ4(5~+Mr^3)i]baK$$H+hVl=HLQ~qD]/U4_RL/o4=Z9x,<iIchqR' );
define( 'SECURE_AUTH_KEY',   'A(XJdu5si8a~c:amr?}^l7w7w7 -m|Lngs`vNcV<g,o]$$pvY}oO@7A7}$]mueA4' );
define( 'LOGGED_IN_KEY',     '<Y/KFpDwx_Vc-1E+~@%DKq:%[[4y@3Ja[]:`Y=v#S+6izEK8-c M^X5#1xa}Icj)' );
define( 'NONCE_KEY',         'n+}]]Q.i}DzH1Y*4mz`SzHE+}Bkr357N@9(1h`_MaC1JTlA|(Kar*g8zB0#Yb~1 ' );
define( 'AUTH_SALT',         'X2wCAtS21W`5wyr8ZLcrX_&0@3?B?J1KB%UFwBBn8xO,4_u(Z^6Bgs&-1?KY?|pu' );
define( 'SECURE_AUTH_SALT',  'y}hox6ep%Eo+[}2{[.hiw*Djayoe$F[?]YN6ATZ7b&AQ_qlUm8BIuu3WEj4$:@QQ' );
define( 'LOGGED_IN_SALT',    ')&%0W5ATanj5^_DT8,k4lzH-6}&Ng>x8Q%e1O@WnM L)S[i)=$qBH[!:aPwO$>2p' );
define( 'NONCE_SALT',        'xov%Yo_j_d^vp/p]g>=zZGn)_+Sd;d)-tD6x1hv}1kEvcrK=TVxFrw0rGKh5Xw5@' );
define( 'WP_CACHE_KEY_SALT', '{HU+_bZlt@vk_i>= G/&_|:V[bcBEUTuteO6vY$VsP6L`[MRN}#rh}v0N:.:7wT9' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */


define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);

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
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'FS_METHOD', 'direct' );
define( 'COOKIEHASH', 'a802aa2d7de8ac31fa93b237a94adec3' );
define( 'WP_AUTO_UPDATE_CORE', false );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
