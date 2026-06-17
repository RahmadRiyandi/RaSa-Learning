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
define( 'DB_NAME', 'db_yandi' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '1' );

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
define( 'AUTH_KEY',         '4m^9UE8$L*9&?M46k%;|QGT,kLMt0w|0#OzJ|Xx|@4%m=WoXG`^)Ihd*?|HQTB{.' );
define( 'SECURE_AUTH_KEY',  'iFq^.sr|0V[tbe.<jbFB-@N8~B;an0@;Sv`4wFt$w0LS#E*}*9*{Pd7t:KU!.7)v' );
define( 'LOGGED_IN_KEY',    '6$]FKMRGA,|7&YvFQH7.2-/dMOYn4Bh/a|_$WlkoF{13JtSm}H4&`un6@e(B q.[' );
define( 'NONCE_KEY',        'BkGzL=sc YMC:d3~6<YSCFQuBnXyj>WlLo{p~$vgKhw0Y_&wf}+59=$Q{L^ktJnw' );
define( 'AUTH_SALT',        '>=YYigFy**__UB*gt1T1(`.^KQkI#r,y@Qw{F*w<D&jAsbMnjj4S& ,F5q*tSrcW' );
define( 'SECURE_AUTH_SALT', '+eq&F^8/wQY9/923c:$9@3iQe-ZNh R)[KKZ1+*iS<@EE[>jWb@>16Mwu52(Ws!o' );
define( 'LOGGED_IN_SALT',   'lkj !Bw>Nd|O8a0.eAk`,9^Wa!D|/`[f*s_fu;&U:!^ynbnChzC)VB#CEC;4l&OG' );
define( 'NONCE_SALT',       'gq@|/(GDEVaMzy>CE{=ggdPtM7>d{Jh:Kz}r.%~N;:4nYst.LxrDo[2at7wV|7M<' );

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
