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
define( 'DB_NAME', 'techsphere_db' );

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
define( 'AUTH_KEY',         'N6`1Qz*AhyZaOf4QKd&+gOyvsO4.^rTN}CHVIQrGuExfynzc6MBm/Tse%BtytH;$' );
define( 'SECURE_AUTH_KEY',  '%HyCR2AgHB;JQfOBX=nB-~2wb@ /$Ai+ `r0]V|+I)h9;{)4*;Z1O46}(@:qsq*L' );
define( 'LOGGED_IN_KEY',    '.<5kHL~If3~z`5<4>Z^v/XZ*F~/06Jm2K1]u^c1ag!02cru93]HVR%..([)az*JA' );
define( 'NONCE_KEY',        '&;a&?ztLM>-]Izz+jo9)bEy-Ev0FyL;h)PACTeQu0q83>~ds[RZ2=N~+*%xs:<=X' );
define( 'AUTH_SALT',        '%Y.@3H/L5Yv7IHU{I=4MrT32MY+ .kV?jq:V1726EM>F{kOY*1UoBHeuk,=Xq_mM' );
define( 'SECURE_AUTH_SALT', 'h74d%F4~sn_LrCurJ.4&plOF7CaxOg=&_MfpC^QSzC<zv`51SpaK?(KXHnc(sBw7' );
define( 'LOGGED_IN_SALT',   ';8--,)]t]GcUY2GprltF,ez3~?Qr~)({X*a_+_^0r3iVR~T7GT`12})kn0u@g6[O' );
define( 'NONCE_SALT',       'B-0z)HL@LvVB5[LTT3; *E/}B1lfhp=6<(/`xW,_{{Y}+b_9xdL@V4Wv_G1ZiS+c' );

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
