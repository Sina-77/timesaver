<?php
/**
 * Plugin Name:       TimeSaver
 * Plugin URI:        https://github.com/Sina-77/timesaver
 * Description:       ابزار صرفه‌جویی در زمان وردپرس: پاک‌سازی اسپم و زباله‌دون، بستن دیدگاه‌های قدیمی، حذف پیش‌نویس‌ها و بهینه‌سازی پایگاه‌داده — با یک کلیک یا خودکارِ هفتگی.
 * Version:           1.0.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Sina-77
 * Author URI:        https://github.com/Sina-77
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 */

// Abort if this file is called directly.
if ( ! defined( 'ABSPATH' ) ) {
        exit;
}

define( 'TIMESAVER_VERSION', '1.0.0' );
define( 'TIMESAVER_FILE', __FILE__ );

// Load plugin classes.
require_once plugin_dir_path( __FILE__ ) . 'includes/class-timesaver-actions.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/class-timesaver-widget.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/class-timesaver-admin.php';

/**
 * Boot the plugin.
 */
function timesaver_init() {
        TimeSaver_Actions::init();
        TimeSaver_Widget::init();
        TimeSaver_Admin::init();
}
add_action( 'plugins_loaded', 'timesaver_init' );

/**
 * On activation: schedule the weekly auto-cleanup task.
 */
function timesaver_activate() {
        if ( ! wp_next_scheduled( 'timesaver_weekly_cleanup' ) ) {
                wp_schedule_event( time() + HOUR_IN_SECONDS, 'weekly', 'timesaver_weekly_cleanup' );
        }
}
register_activation_hook( __FILE__, 'timesaver_activate' );

/**
 * On deactivation: remove the scheduled task.
 */
function timesaver_deactivate() {
        wp_clear_scheduled_hook( 'timesaver_weekly_cleanup' );
}
register_deactivation_hook( __FILE__, 'timesaver_deactivate' );
