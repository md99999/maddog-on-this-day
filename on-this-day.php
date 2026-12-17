<?php
/**
 * Plugin Name: On This Day
 * Description: Displays historical events that happened on today's date via a [on_this_day] shortcode and matching widget, sourced from Wikipedia's "On this day" API.
 * Version: 1.6.3
 * Requires at least: 4.7
 * Requires PHP: 7.0
 * Author: Bill Mantz
 * License: GPL-2.0-or-later
 * Text Domain: maddog-on-this-day
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ONTHISDAY_VERSION', '1.6.3' );
define( 'ONTHISDAY_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'ONTHISDAY_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once ONTHISDAY_PLUGIN_DIR . 'includes/class-onthisday-http.php';
require_once ONTHISDAY_PLUGIN_DIR . 'includes/class-onthisday-events-api.php';
require_once ONTHISDAY_PLUGIN_DIR . 'includes/class-onthisday-church.php';
require_once ONTHISDAY_PLUGIN_DIR . 'includes/class-onthisday-shortcode.php';
require_once ONTHISDAY_PLUGIN_DIR . 'includes/class-onthisday-widget.php';
require_once ONTHISDAY_PLUGIN_DIR . 'includes/class-onthisday-admin.php';
require_once ONTHISDAY_PLUGIN_DIR . 'includes/class-onthisday-health.php';

add_action(
	'plugins_loaded',
	function () {
		OnThisDay_Shortcode::init();
		OnThisDay_Admin::init();
	}
);

add_action(
	'widgets_init',
	function () {
		register_widget( 'OnThisDay_Widget' );
	}
);
