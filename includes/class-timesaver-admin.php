<?php
/**
 * TimeSaver — settings page (Settings -> TimeSaver).
 *
 * @package TimeSaver
 */

if ( ! defined( 'ABSPATH' ) ) {
        exit; // Exit if accessed directly.
}

class TimeSaver_Admin {

        /** Bootstrap hooks. */
        public static function init() {
                add_action( 'admin_menu', array( __CLASS__, 'register_page' ) );
                add_action( 'admin_init', array( __CLASS__, 'register_settings' ) );
        }

        /**
         * Add the settings page under Settings.
         */
        public static function register_page() {
                add_options_page(
                        'TimeSaver — تنظیمات',
                        'TimeSaver',
                        'manage_options',
                        'timesaver',
                        array( __CLASS__, 'render_page' )
                );
        }

        /**
         * Register all plugin settings with sanitizers.
         */
        public static function register_settings() {
                register_setting( 'timesaver', 'timesaver_auto_spam', array( 'type' => 'string', 'sanitize_callback' => array( __CLASS__, 'sanitize_yesno' ), 'default' => 'yes' ) );
                register_setting( 'timesaver', 'timesaver_auto_trash', array( 'type' => 'string', 'sanitize_callback' => array( __CLASS__, 'sanitize_yesno' ), 'default' => 'yes' ) );
                register_setting( 'timesaver', 'timesaver_auto_transients', array( 'type' => 'string', 'sanitize_callback' => array( __CLASS__, 'sanitize_yesno' ), 'default' => 'no' ) );
                register_setting( 'timesaver', 'timesaver_auto_close_comments', array( 'type' => 'string', 'sanitize_callback' => array( __CLASS__, 'sanitize_yesno' ), 'default' => 'no' ) );
                register_setting( 'timesaver', 'timesaver_close_comments_days', array( 'type' => 'integer', 'sanitize_callback' => array( __CLASS__, 'sanitize_days' ), 'default' => 30 ) );
                register_setting( 'timesaver', 'timesaver_auto_revisions', array( 'type' => 'string', 'sanitize_callback' => array( __CLASS__, 'sanitize_yesno' ), 'default' => 'no' ) );
                register_setting( 'timesaver', 'timesaver_revision_days', array( 'type' => 'integer', 'sanitize_callback' => array( __CLASS__, 'sanitize_days' ), 'default' => 60 ) );
        }

        /**
         * Sanitize a yes/no setting.
         *
         * @param mixed $value Raw value.
         * @return string 'yes' or 'no'.
         */
        public static function sanitize_yesno( $value ) {
                return ( 'yes' === $value ) ? 'yes' : 'no';
        }

        /**
         * Sanitize a day threshold (1..3650).
         *
         * @param mixed $value Raw value.
         * @return int Clean value.
         */
        public static function sanitize_days( $value ) {
                return max( 1, min( 3650, (int) $value ) );
        }

        /**
         * Render the settings page.
         */
        public static function render_page() {
                if ( ! current_user_can( 'manage_options' ) ) {
                        return;
                }
                ?>
                <div class="wrap">
                        <h1>⚡ TimeSaver — تنظیمات</h1>
                        <p>تعیین کنید پاک‌سازی خودکار هفتگی چه مواردی را انجام دهد. مقادیر «روز» در عملیات یک‌کلیکی ویجت پیشخوان هم استفاده می‌شوند.</p>

                        <form method="post" action="options.php">
                                <?php settings_fields( 'timesaver' ); ?>

                                <h2 class="title">پاک‌سازی خودکار هفتگی</h2>

                                <table class="form-table" role="presentation">
                                        <tr>
                                                <th scope="row">حذف دیدگاه‌های اسپم</th>
                                                <td><?php self::radio_field( 'timesaver_auto_spam', 'yes' ); ?></td>
                                        </tr>
                                        <tr>
                                                <th scope="row">خالی‌کردن زباله‌دون دیدگاه‌ها</th>
                                                <td><?php self::radio_field( 'timesaver_auto_trash', 'yes' ); ?></td>
                                        </tr>
                                        <tr>
                                                <th scope="row">پاک‌سازی ترنزینت‌های منقضی‌شده</th>
                                                <td><?php self::radio_field( 'timesaver_auto_transients', 'no' ); ?></td>
                                        </tr>
                                        <tr>
                                                <th scope="row">بستن دیدگاه نوشته‌های قدیمی</th>
                                                <td>
                                                        <?php self::radio_field( 'timesaver_auto_close_comments', 'no' ); ?>
                                                        <span class="ts-inline-field">قدیمی‌تر از
                                                                <input type="number" name="timesaver_close_comments_days" min="1" max="3650" class="small-text" value="<?php echo esc_attr( get_option( 'timesaver_close_comments_days', 30 ) ); ?>" />
                                                                روز
                                                        </span>
                                                </td>
                                        </tr>
                                        <tr>
                                                <th scope="row">حذف پیش‌نویس‌های قدیمی</th>
                                                <td>
                                                        <?php self::radio_field( 'timesaver_auto_revisions', 'no' ); ?>
                                                        <span class="ts-inline-field">قدیمی‌تر از
                                                                <input type="number" name="timesaver_revision_days" min="1" max="3650" class="small-text" value="<?php echo esc_attr( get_option( 'timesaver_revision_days', 60 ) ); ?>" />
                                                                روز
                                                        </span>
                                                </td>
                                        </tr>
                                </table>

                                <?php submit_button( 'ذخیره تنظیمات' ); ?>
                        </form>

                        <p class="description">
                                💡 عملیات یک‌کلیکی را در ویجت «TimeSaver» پیشخوان پیدا می‌کنید. پاک‌سازی خودکار هر هفته اجرا می‌شود.
                        </p>
                </div>
                <?php
        }

        /**
         * Render an active/inactive radio pair for a yes/no setting.
         *
         * @param string $name    Option name.
         * @param string $default Default value when option is not set.
         */
        protected static function radio_field( $name, $default = 'no' ) {
                $value = get_option( $name, $default );
                ?>
                <label class="ts-radio">
                        <input type="radio" name="<?php echo esc_attr( $name ); ?>" value="yes" <?php checked( $value, 'yes' ); ?> />
                        فعال
                </label>
                <label class="ts-radio">
                        <input type="radio" name="<?php echo esc_attr( $name ); ?>" value="no" <?php checked( $value, 'no' ); ?> />
                        غیرفعال
                </label>
                <?php
        }
}
