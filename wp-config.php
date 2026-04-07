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
define( 'DB_NAME', 'phones' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

define('FS_METHOD', 'direct');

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
define( 'AUTH_KEY',         'v%b]z;Q*9K,Eu|SN1,=hf_=(16Gg11Qx$t0I#9Hk7:o;~E p]x_ZJH*/)@z<)}d_' );
define( 'SECURE_AUTH_KEY',  'UQEeJGl=/a}:e,t1x]:).;S<6XImBAL*lb49])G{]$!X7~gz/EQImUz#y-o22+.0' );
define( 'LOGGED_IN_KEY',    'n`Fmv{ |mwK=K`e@4H1DJ9aroJ@U)9h4/BV{#QY9@!2;&cyAUQ.AB;S9p:qSMz#+' );
define( 'NONCE_KEY',        'puM=&O~bUF+.vM:mp$/9ixQwfFXc(rr!;ly [wL9t|1PiFm>gfgaR~}X}<Kvq#kf' );
define( 'AUTH_SALT',        'jlX.E;a?[njlQl{+1bATxQ>ElCgw}wz?ezTjZPU 6KM0+EG28(ZCsnPo~6<aKPuz' );
define( 'SECURE_AUTH_SALT', '?U+>sT%{to({c?Q!TwK.XwMnKQbc#UjJmL*2zz1Og(`OUqE?6aPt=/}sq:NoWkAz' );
define( 'LOGGED_IN_SALT',   'w%j$n?i:=Q(IGwO-zvE!`u1}QnIdaX>zKN}_(]udwZJP_:@OX`]CBMIh}yIKco4Z' );
define( 'NONCE_SALT',       '*hCXbxObR&DwnIi9FGJ<Dfu!w7r+yRayf`oi EP~}F1CziF[,Xnw:>`(0HujMlO<' );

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


define('FEATURED_PRODUCTS_POST_ID', 404);
define('SOCIAL_MEDIA_AND_CONTACTS', 402);
define('PHONEWALA_STORE', 414);