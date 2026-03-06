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
define( 'AUTH_KEY',          '6=,Kwp=_7>:x,wUQ$Eq{p-(=ew?^7Bw@WE(TrNiS9,Q]`N~3bTR=kr)L8r`W<<K=' );
define( 'SECURE_AUTH_KEY',   '(],Gk!3qd;Pg7)$U;x6u`z:]6#R%f+9s>N5_`&*Uq%7^6<$={nR7Gdb1pvPJ&Btx' );
define( 'LOGGED_IN_KEY',     '}t$l){aYgp9y{H%gKl^ PZkNq)/3^`A%cV2GuZ#)5)D~b9[zQ7J?:t-nA:HGKbh.' );
define( 'NONCE_KEY',         'w_dW@uI1R;N1yfi_&C?z+3pQ~u>rujT,ZnpJ[@)`=Sk1nm&VjL}QnWFS:GcS`YpT' );
define( 'AUTH_SALT',         'k{x <%A)mOQ`N]WzDlR[$&!eNh]N2+aOKa`-pxM62%Wvh^+snm/136)8/uz#v;xc' );
define( 'SECURE_AUTH_SALT',  ' D]}u[]::f;LbL0v]4ZbuL,#vK@ 66l5d|X:zq*:*!wuVsKahP$e4SOL4HEMy{cS' );
define( 'LOGGED_IN_SALT',    '1hT>5+tY9{U+H+Rj}hp?tZditsgl08[6t9t.F{1a*8}JtE^q1*jIfB0wA[a]^QK!' );
define( 'NONCE_SALT',        'PsYa6|fgZA)-i1.?0P5{dPfpYmoT:8^<0u:@[TT]X<aFE~5Lz,r!mK Z7J!;/>_3' );
define( 'WP_CACHE_KEY_SALT', '<GX19[r=LX5s+lioDB,R !yWUIfG~:m;@/{>2.7TSzJ`[% G<Pwd[K5x,[hY%c[8' );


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
