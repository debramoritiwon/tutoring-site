<?php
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
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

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
define( 'AUTH_KEY',          '}Q&sH-))?ew>KI;P~&gEFnaCouY%^xS<jW&If67bRBK.:/tAoe#tM^|SyeS9TGrj' );
define( 'SECURE_AUTH_KEY',   'C-m$2E3XRw<26j0WN<=U`:m|xa[jS|z_Fin:t_=5+xc$3{cV5d5ZBn,ZNZSZ{h1a' );
define( 'LOGGED_IN_KEY',     'rC+ARd,wgq2a3@N[XzWP{|a}z4YFr{OQbE@ RB#RoO0Y$2<a;!`=}#2FS]}8*t1h' );
define( 'NONCE_KEY',         '>X.MMo3kPYQ4-2A,q1I]ZB-TB}]KrOo89X6b2UD$`oAbo~{k|JOZY($&!eV-0j;^' );
define( 'AUTH_SALT',         '<$!d?a4*3*>oYYNVA/6~4z2Wk`r-D6S$l7llu,l!]W>3 Bm.p%U^7u$=)WYA(JT.' );
define( 'SECURE_AUTH_SALT',  'pE]Y(X2Oq`DaQedP.=f-:p*dh3>sqa6DF+47`J}0X/Q-UFmAJL%[+|ezp[&V)/VV' );
define( 'LOGGED_IN_SALT',    ',,I[l{; -D{;M5*7zf@_9gCW+e@_+-eyh6s)+dCu^/#y:PwP,S&@>l&ma*|%4WIY' );
define( 'NONCE_SALT',        'DloiP|3P06cC$@VCr/Bm($v3O{5We{92)Bcqlbklbgm+#E@EW!* ]epTZLX{Af!4' );
define( 'WP_CACHE_KEY_SALT', 'i4qlCkBKm Q`2=enN1]4P*scqETrlW0CNj/:|k-^N&v}baFqKR1{X|B+I!-)xAmX' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
