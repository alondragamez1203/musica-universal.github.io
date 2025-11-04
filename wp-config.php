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
define( 'DB_NAME', 'ATI' );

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
define( 'AUTH_KEY',         'nf0o `m}lfB9=wL6-x,w1._j [x+`tm?8:4_pk]L$FwJe`k-v>nkN7%z;+O<&JC{' );
define( 'SECURE_AUTH_KEY',  '^FXH$Fu3J9<A9ltEE30!<S3r-&57Sf}v!<~ZRqum`z=%prT-g(sO`DB(7<apaL,6' );
define( 'LOGGED_IN_KEY',    'tKH!m iJdo:*S(2K~:Ou@6l%B]vKX#R*eQ{Xbzi0kJA9M9&<L,LwtzVkp:>plPO@' );
define( 'NONCE_KEY',        'Jt3(BE.k{q+0QyD:|M}57iK|T@J)Sy>XT*qpJOBRXRln0p5:h`4bs,~`mZ;ejU~K' );
define( 'AUTH_SALT',        'kWP}Zc1Q=xm~R!So}2Y$YWeWyDy;w{~3&j~rd<c!M0t0}jhTI.Vlqy%A(4i[&vk ' );
define( 'SECURE_AUTH_SALT', '_p.?;42K&#*SZn46@G4p#wI&zactG!:=^MAw3.<~2{f~cM`3PKzq4+gvyi||*dBQ' );
define( 'LOGGED_IN_SALT',   'd8aG}i?S/O6>^=$_:eU(3CT1(#qmK5K7xex8]lfI^Gq#K8^Qjuv ;W$4uD[;CmaE' );
define( 'NONCE_SALT',       'GE3)<6aHYpyDUe6&W~n3P}C$[6h)h.v8hcVMZ[2!ALdf!s_[Nfm{!!X<[>k-$dq[' );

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
