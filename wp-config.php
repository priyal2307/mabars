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
 * @link https://wordpress.org/documentation/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'mabars' );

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
define( 'AUTH_KEY',         'S~0Hud`~}A]M4?.FVv>YfH2:Ioe!8E`?:E[cF)Xefe:gZ|*nLkwcT)9%VeyRjF w' );
define( 'SECURE_AUTH_KEY',  'N+LycHNHG4i1XW2x~8p[eO4?<dUQ!JV6 NNKnAUQ`<Pq(vQJ_hAx7GE-3`h=O<f6' );
define( 'LOGGED_IN_KEY',    '!9}b]LE/_r5*h8Aamu4Oxs%N?Np^dmS7p^Z[DKE|U<qz{4L2|-!PaCItS)UCn<D7' );
define( 'NONCE_KEY',        '0M68Bh[aP]vpZ;;CV@[F<YQ5pniZ1*!gM4;+geL6i6vD|QPJF}U_Hu$?x:A8w~s8' );
define( 'AUTH_SALT',        '74~vS:5%R|.ig;=V&y<%yDI{JfUro~3M?2q8OA1bUz<-~F1!J=xN{2efnv3$v~Ks' );
define( 'SECURE_AUTH_SALT', '^,an,X*hU]ml3i`nGm1e6#sO#ry)]2i?[e=Uyvy&r]#(43tD>3gN!y*~&=f#dPT1' );
define( 'LOGGED_IN_SALT',   '2!ZWd6zF4dWYHqu]4`K_-0_Xa~#hbF&Y{^{.c(qz/vv}p?|SFbwASeoX:nk==}uy' );
define( 'NONCE_SALT',       'aWmWV00R,kBl]=4:`lXFLwxN9HmAN&P1!KUm7H8Jy_XbZ3:gWQio#n/O*0s}*plR' );

/**#@-*/

/**
 * WordPress database table prefix.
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
 * @link https://wordpress.org/documentation/article/debugging-in-wordpress/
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
