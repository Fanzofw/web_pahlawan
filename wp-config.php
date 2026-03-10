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
define( 'DB_NAME', 'web_benny' );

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
define( 'AUTH_KEY',         'jVYVu$]P$7%PQZ7U>[x_gc<wjnngS,5_.PF>(;9g#_gA6!i};[JLEzyHgz6_(qc-' );
define( 'SECURE_AUTH_KEY',  '1CD#*C//Y5@.buwsLww)66/G7|!#r~^~JbJB8r)y8/9>u{TGe,E;+laga~F,>2#Y' );
define( 'LOGGED_IN_KEY',    ']]<dp/^!C/-96;`;W! ?RYR=|Vo5*Sm*b_K5s|q#%KceG#~4<~bE4 dZ`~*bQq}[' );
define( 'NONCE_KEY',        '=MC{$bQ3j1FhRcv3(Mz7-EX}+#T;_3Jl>-EbA#m=Hm<&{w<NcKa%.;?z6X{;v-W0' );
define( 'AUTH_SALT',        'WN,:Yi0x4;;L!X1X.#*&-FuM_Co3E]&n3}qgu(Od=12)1!]|h<>,1iQi ]qsRZ+`' );
define( 'SECURE_AUTH_SALT', '<cE&_MS&M5:UEs>02x932fr4Vf&Ug(*Jf;ejB3059RWDQ_/;?u((GD-uIyQKbb46' );
define( 'LOGGED_IN_SALT',   '`#wJsGMRmyGA@0x*kk7ddk=c`(=j&?HQ3ThlzZ%}fWDo4ULU44BoFj[xtKzjKJ]r' );
define( 'NONCE_SALT',       '%Jlqu0!#O$&&ec}B6%/tgiTL(pFy..TEiZ[ZI&;}iA`RKF#oKpgMAgh~q#3UdB><' );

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
