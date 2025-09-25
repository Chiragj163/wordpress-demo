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
define( 'DB_NAME', 'data' );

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
define( 'AUTH_KEY',         '$okEElwT]UAj?xzyxi(+J}[`^u%GM>XfC>N|42_$BD4nN.?>$C-~a!{9b]N(zwg>' );
define( 'SECURE_AUTH_KEY',  'n,G;Har^Y`@qfW{<kR<6xb#7-.5?&Q]yiHY31KOSa/D!q!!)a.2;=80U$2YWW[dm' );
define( 'LOGGED_IN_KEY',    'w8li(0izH| +|b.~zg~s7*%7Erlv,eo&2J! c9yy~ec;K9gtf%fpkuY8M)IS+-h*' );
define( 'NONCE_KEY',        'Bm)^MTz33D0B-L07#31HWeZkNy((Ss7[hLs(1/~<AFLi);YT`WL|`2WzDBv4^<#V' );
define( 'AUTH_SALT',        'wpA|JSb{)Lt&,fx56-DK27>cA~C]yN E V6X=Ao0,0n$HGQfE}q)n{}N=`>jOCSd' );
define( 'SECURE_AUTH_SALT', 'u*JmmQx9q?N-R]U%4C]3mx(D?8 s[]EBo`5d>zuq8R,n^52:7SNo@l:2o-WDh!gG' );
define( 'LOGGED_IN_SALT',   '0}a]<OB>LR:s_aOqgk|.ioEJ^&qS@Lq&;kcqc+jV$bC!&)ap_Y,X~>/p/TU?mO8K' );
define( 'NONCE_SALT',       'rD&h3.rH%):}shN?nyEB<S/RW[ICKc/Kz7^cbDI(~dXAUWi|Z(g@PmPEt&=xLX2F' );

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
define('FS_METHOD', 'direct');
