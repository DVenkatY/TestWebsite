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
define( 'DB_NAME', 'wpdb' );

/** Database username */
define( 'DB_USER', 'durga' );

/** Database password */
define( 'DB_PASSWORD', 'hegyl@123' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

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
define( 'AUTH_KEY',         'a^]m`sQ5YkUz6YSSK;(>@0dP@70Jub5SSmR5;0m3Z4{2[6meU$a^M,jj&WTGU5Ga' );
define( 'SECURE_AUTH_KEY',  'g-@a=[03D,APb._(+.V_#N@1R`NIwCKJ:WRX{vS]-hTVNYeSiqXri]diM!Q pn8M' );
define( 'LOGGED_IN_KEY',    ' #&B@ND@aqvg*:CU[&dG(]~kYZy#kw?h5nBQ>u<i@4:34wHJBEttQ1Tw&HT[)N+2' );
define( 'NONCE_KEY',        'ENX@xJ9g{qFvAZWdC #t!vb~c*(sl+pSeSW bwy=g,Lo!9c^N6|%uzViPHI<att3' );
define( 'AUTH_SALT',        'vkrDa)8rooNE^}[GNl^<v&P-3|$~U(sk}guZE ae&-cnWS.1mwU] Q,:chI}j/pN' );
define( 'SECURE_AUTH_SALT', 'J)<eIH/b4.*ESWzZEjK/a_r6phF1n#B/&Y[Q:j;^1n%u{cSr&9a0O=n|Oh?C!A`A' );
define( 'LOGGED_IN_SALT',   'EIK)NYFcclcrcS7|};tAr[${Pz)vzeT)eGRllNR1IdXOa3zu;-lbMea_RgRwmxpS' );
define( 'NONCE_SALT',       'a)pLGMaW3)tpd6i-U}/AisMh;{{dZdb4KOQHw-FL*]/9^p3I{lOd[N`JU<@~g37N' );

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
