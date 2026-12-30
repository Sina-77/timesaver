<?php
/**
 * TimeSaver — dashboard widget with one-click quick actions.
 *
 * @package TimeSaver
 */

if ( ! defined( 'ABSPATH' ) ) {
        exit; // Exit if accessed directly.
}

class TimeSaver_Widget {

        /** Bootstrap hooks. */
        public static function init() {
                add_action( 'wp_dashboard_setup', array( __CLASS__, 'register' ) );
                add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_assets' ) );
                add_action( 'admin_notices', array( __CLASS__, 'maybe_show_result_notice' ) );
        }

        /**
         * Register the dashboard widget (admins only).
         */
        public static function register() {
                if ( ! current_user_can( 'manage_options' ) ) {
                        return;
                }
                wp_add_dashboard_widget(
                        'timesaver_widget',
                        '⚡ TimeSaver — پاک‌سازی سریع با یک کلیک',
                        array( __CLASS__, 'render' )
                );
        }

        /**
         * Load widget styles/scripts on the dashboard only.
         *
         * @param string $hook Current admin page hook.
         */
        public static function enqueue_assets( $hook ) {
                if ( 'index.php' !== $hook || ! current_user_can( 'manage_options' ) ) {
                        return;
                }
                wp_enqueue_style( 'timesaver-admin', plugin_dir_url( TIMESAVER_FILE ) . 'assets/css/admin.css', array(), TIMESAVER_VERSION );
                wp_enqueue_script( 'timesaver-admin', plugin_dir_url( TIMESAVER_FILE ) . 'assets/js/admin.js', array(), TIMESAVER_VERSION, true );
        }

        /**
         * Build a nonce-protected URL for a quick action.
         *
         * @param string $action Action slug.
         * @return string URL.
         */
        protected static function action_url( $action ) {
                return wp_nonce_url(
                        admin_url( 'admin-post.php?action=timesaver_action&ts_action=' . rawurlencode( $action ) ),
                        'timesaver_action',
                        'timesaver_nonce'
                );
        }

        /**
         * Render the widget.
         */
        public static function render() {
                global $wpdb;

                $spam     = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->comments} WHERE comment_approved = 'spam'" );
                $trash    = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->comments} WHERE comment_approved = 'trash'" );
                $revision = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = 'revision'" );
                ?>
                <div class="ts-widget">
                        <div class="ts-stats">
                                <div class="ts-stat"><span class="ts-num"><?php echo esc_html( TimeSaver_Actions::fa_num( $spam ) ); ?></span><span class="ts-label">اسپم</span></div>
                                <div class="ts-stat"><span class="ts-num"><?php echo esc_html( TimeSaver_Actions::fa_num( $trash ) ); ?></span><span class="ts-label">زباله‌دون</span></div>
                                <div class="ts-stat"><span class="ts-num"><?php echo esc_html( TimeSaver_Actions::fa_num( $revision ) ); ?></span><span class="ts-label">پیش‌نویس</span></div>
                        </div>

                        <div class="ts-actions">
                                <a class="button button-primary ts-btn ts-confirm" href="<?php echo esc_url( self::action_url( 'delete_spam_comments' ) ); ?>">🗑️ حذف دیدگاه‌های اسپم</a>
                                <a class="button ts-btn ts-confirm" href="<?php echo esc_url( self::action_url( 'delete_trash_comments' ) ); ?>">♻️ خالی‌کردن زباله‌دون</a>
                                <a class="button ts-btn ts-confirm" href="<?php echo esc_url( self::action_url( 'close_old_comments' ) ); ?>">💬 بستن دیدگاه نوشته‌های قدیمی</a>
                                <a class="button ts-btn ts-confirm" href="<?php echo esc_url( self::action_url( 'delete_old_revisions' ) ); ?>">📄 حذف پیش‌نویس‌های قدیمی</a>
                                <a class="button ts-btn ts-confirm" href="<?php echo esc_url( self::action_url( 'clean_expired_transients' ) ); ?>">🧹 پاک‌سازی ترنزینت‌ها</a>
                                <a class="button button-secondary ts-btn ts-confirm" href="<?php echo esc_url( self::action_url( 'optimize_database' ) ); ?>">🚀 بهینه‌سازی پایگاه‌داده</a>
                        </div>

                        <p class="ts-footer">
                                پاک‌سازی خودکار هفتگی: <a href="<?php echo esc_url( admin_url( 'options-general.php?page=timesaver' ) ); ?>">تنظیمات TimeSaver</a>
                        </p>
                </div>
                <?php
        }

        /**
         * Show the result of the last quick action as an admin notice.
         */
        public static function maybe_show_result_notice() {
                if ( ! current_user_can( 'manage_options' ) ) {
                        return;
                }

                $result = get_transient( 'timesaver_last_result' );
                if ( ! is_array( $result ) || ! isset( $result['ok'], $result['message'] ) ) {
                        return;
                }
                delete_transient( 'timesaver_last_result' );

                printf(
                        '<div class="notice %s is-dismissible"><p><strong>TimeSaver:</strong> %s</p></div>',
                        ! empty( $result['ok'] ) ? 'notice-success' : 'notice-error', // phpcs:ignore WordPress.Security.EscapeOutput
                        esc_html( $result['message'] )
                );
        }
}
