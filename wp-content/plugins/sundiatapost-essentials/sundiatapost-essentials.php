<?php
/**
 * Plugin Name:       Sundiata Post Essentials
 * Description:       Site features for Sundiata Post that belong outside the theme: subscriber-only PDF downloads of essays, the [sp_email] contact shortcode, and the /pricing redirect.
 * Version:           1.0.0
 * Requires at least: 6.4
 * Requires PHP:      7.4
 * Author:            Auxano Support Ltd
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       sundiatapost-essentials
 *
 * @package sundiatapost-essentials
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SPE_VERSION', '1.0.0' );
define( 'SPE_DIR', plugin_dir_path( __FILE__ ) );

require_once SPE_DIR . 'includes/helpers.php';
require_once SPE_DIR . 'includes/pdf.php';
require_once SPE_DIR . 'includes/shortcodes.php';
require_once SPE_DIR . 'includes/redirects.php';

add_action( 'init', function () {
	load_plugin_textdomain( 'sundiatapost-essentials', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
} );
