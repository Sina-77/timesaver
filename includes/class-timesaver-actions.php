<?php
/**
 * TimeSaver — cleanup routines, quick actions and weekly cron job.
 *
 * @package TimeSaver
 */

if ( ! defined( 'ABSPATH' ) ) {
        exit; // Exit if accessed directly.
}

class TimeSaver_Actions {

        /** Bootstrap hooks. */
        public static function init() {
                add_action( 'admin_post_timesaver_action', array( __CLASS__, 'handle_admin_action' ) );
                add_action( 'timesaver_weekly_cleanup', array( __CLASS__, 'run_weekly_cleanup' ) );
        }

        /* -----------------------------------------------------------------
         * Quick actions (dashboard widget -> admin-post.php)
         * --------------------------------------------------------------- */

        /**
         * Handle a quick-action request coming from the dashboard widget.
         */
        public static function handle_admin_action() {
                if ( ! current_user_can( 'manage_options' ) ) {
                        wp_die( 'دسترسی مجاز نیست.' );
                }

                check_admin_referer( 'timesaver_action', 'timesaver_nonce' );

                $action = isset( $_GET['ts_action'] ) ? sanitize_key( wp_unslash( $_GET['ts_action'] ) ) : '';
                $result = self::run_action( $action );

                set_transient( 'timesaver_last_result', $result, MINUTE_IN_SECONDS );
                wp_safe_redirect( admin_url( 'index.php#timesaver_widget' ) );
                exit;
        }

        /**
         * Run a named cleanup action.
         *
         * @param string $action Action slug.
         * @return array { ok: bool, message: string }
         */
        public static function run_action( $action ) {
                switch ( $action ) {

                        case 'delete_spam_comments':
                                $n = self::delete_spam_comments();
                                return array(
                                        'ok'      => true,
                                        'message' => sprintf( 'پاک‌سازی انجام شد: %s دیدگاه اسپم حذف شد.', self::fa_num( $n ) ),
                                );

                        case 'delete_trash_comments':
                                $n = self::delete_trash_comments();
                                return array(
                                        'ok'      => true,
                                        'message' => sprintf( 'پاک‌سازی انجام شد: %s دیدگاه از زباله‌دون حذف شد.', self::fa_num( $n ) ),
                                );

                        case 'close_old_comments':
                                $days = (int) get_option( 'timesaver_close_comments_days', 30 );
                                $n    = self::close_old_post_comments( $days );
                                return array(
                                        'ok'      => true,
                                        'message' => sprintf( 'دیدگاه %s نوشته قدیمی‌تر از %s روز بسته شد.', self::fa_num( $n ), self::fa_num( $days ) ),
                                );

                        case 'delete_old_revisions':
                                $days = (int) get_option( 'timesaver_revision_days', 60 );
                                $n    = self::delete_old_revisions( $days );
                                return array(
                                        'ok'      => true,
                                        'message' => sprintf( '%s پیش‌نویس قدیمی‌تر از %s روز حذف شد.', self::fa_num( $n ), self::fa_num( $days ) ),
                                );

                        case 'clean_expired_transients':
                                $n = self::delete_expired_transients();
                                return array(
                                        'ok'      => true,
                                        'message' => sprintf( '%s ترنزینت منقضی‌شده حذف شد.', self::fa_num( $n ) ),
                                );

                        case 'optimize_database':
                                $n = self::optimize_tables();
                                return array(
                                        'ok'      => true,
                                        'message' => sprintf( '%s جدول پایگاه‌داده بهینه‌سازی شد.', self::fa_num( $n ) ),
                                );

                        default:
                                return array(
                                        'ok'      => false,
                                        'message' => 'عملیات ناشناخته.',
                                );
                }
        }

        /* -----------------------------------------------------------------
         * Cleanup routines
         * --------------------------------------------------------------- */

        /**
         * Delete all spam comments. Returns the number of deleted comments.
         */
        public static function delete_spam_comments() {
                global $wpdb;
                $count = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->comments} WHERE comment_approved = 'spam'" );
                if ( $count > 0 ) {
                        $wpdb->query( "DELETE FROM {$wpdb->comments} WHERE comment_approved = 'spam'" ); // phpcs:ignore WordPress.DB
                        self::prune_orphan_commentmeta();
                        self::flush_comment_count_cache();
                }
                return $count;
        }

        /**
         * Delete all comments sitting in trash. Returns the deleted count.
         */
        public static function delete_trash_comments() {
                global $wpdb;
                $count = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->comments} WHERE comment_approved = 'trash'" );
                if ( $count > 0 ) {
                        $wpdb->query( "DELETE FROM {$wpdb->comments} WHERE comment_approved = 'trash'" ); // phpcs:ignore WordPress.DB
                        self::prune_orphan_commentmeta();
                        self::flush_comment_count_cache();
                }
                return $count;
        }

        /**
         * Close comments/trackbacks on published posts older than N days.
         *
         * @param int $days Age threshold in days.
         * @return int Number of posts updated.
         */
        public static function close_old_post_comments( $days = 30 ) {
                $days   = max( 1, (int) $days );
                $cutoff = gmdate( 'Y-m-d H:i:s', time() - ( $days * DAY_IN_SECONDS ) );

                $query = new WP_Query(
                        array(
                                'post_type'              => 'post',
                                'post_status'            => 'publish',
                                'posts_per_page'         => 500,
                                'no_found_rows'          => true,
                                'update_post_meta_cache' => false,
                                'update_post_term_cache' => false,
                                'fields'                 => 'ids',
                                'date_query'             => array(
                                        array(
                                                'column' => 'post_date_gmt',
                                                'before' => $cutoff,
                                        ),
                                ),
                        )
                );

                $updated = 0;
                foreach ( $query->posts as $post_id ) {
                        $result = wp_update_post(
                                array(
                                        'ID'             => (int) $post_id,
                                        'comment_status' => 'closed',
                                ),
                                true
                        );
                        if ( ! is_wp_error( $result ) ) {
                                $updated++;
                        }
                }
                return $updated;
        }

        /**
         * Delete post revisions older than N days.
         *
         * @param int $days Age threshold in days.
         * @return int Number of deleted revisions.
         */
        public static function delete_old_revisions( $days = 60 ) {
                global $wpdb;
                $days   = max( 1, (int) $days );
                $cutoff = gmdate( 'Y-m-d H:i:s', time() - ( $days * DAY_IN_SECONDS ) );

                $ids = $wpdb->get_col(
                        $wpdb->prepare(
                                "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'revision' AND post_date_gmt < %s", // phpcs:ignore WordPress.DB
                                $cutoff
                        )
                );

                $deleted = 0;
                foreach ( $ids as $id ) {
                        if ( wp_delete_post_revision( (int) $id ) ) {
                                $deleted++;
                        }
                }
                return $deleted;
        }

        /**
         * Delete expired transients (same logic as WordPress core).
         *
         * @return int Number of deleted transient rows.
         */
        public static function delete_expired_transients() {
                global $wpdb;
                $now = time();

                $expired = (int) $wpdb->query(
                        "DELETE a, b FROM {$wpdb->options} a INNER JOIN {$wpdb->options} b
                         ON b.option_name = CONCAT( '_transient_timeout_', SUBSTRING( a.option_name, 12 ) )
                         WHERE a.option_name LIKE '\\_transient\\_%' AND b.option_value < {$now}" // phpcs:ignore WordPress.DB
                );

                $expired_site = (int) $wpdb->query(
                        "DELETE a, b FROM {$wpdb->options} a INNER JOIN {$wpdb->options} b
                         ON b.option_name = CONCAT( '_site_transient_timeout_', SUBSTRING( a.option_name, 17 ) )
                         WHERE a.option_name LIKE '\\_site\\_transient\\_%' AND b.option_value < {$now}" // phpcs:ignore WordPress.DB
                );

                return $expired + $expired_site;
        }

        /**
         * Run OPTIMIZE TABLE on every table of the current database.
         *
         * @return int Number of optimized tables.
         */
        public static function optimize_tables() {
                global $wpdb;
                $tables = $wpdb->get_col( 'SHOW TABLES' );
                $done   = 0;

                foreach ( $tables as $table ) {
                        if ( preg_match( '/^[A-Za-z0-9_]+$/', (string) $table ) ) {
                                $wpdb->query( "OPTIMIZE TABLE `{$table}`" ); // phpcs:ignore WordPress.DB -- table name validated above.
                                $done++;
                        }
                }
                return $done;
        }

        /* -----------------------------------------------------------------
         * Weekly auto-cleanup (WP-Cron)
         * --------------------------------------------------------------- */

        /**
         * Weekly scheduled cleanup, controlled by the settings page.
         */
        public static function run_weekly_cleanup() {
                if ( 'yes' === get_option( 'timesaver_auto_spam', 'yes' ) ) {
                        self::delete_spam_comments();
                }
                if ( 'yes' === get_option( 'timesaver_auto_trash', 'yes' ) ) {
                        self::delete_trash_comments();
                }
                if ( 'yes' === get_option( 'timesaver_auto_transients', 'no' ) ) {
                        self::delete_expired_transients();
                }
                if ( 'yes' === get_option( 'timesaver_auto_close_comments', 'no' ) ) {
                        self::close_old_post_comments( (int) get_option( 'timesaver_close_comments_days', 30 ) );
                }
                if ( 'yes' === get_option( 'timesaver_auto_revisions', 'no' ) ) {
                        self::delete_old_revisions( (int) get_option( 'timesaver_revision_days', 60 ) );
                }
        }

        /* -----------------------------------------------------------------
         * Helpers
         * --------------------------------------------------------------- */

        /**
         * Remove commentmeta rows whose comment no longer exists.
         */
        protected static function prune_orphan_commentmeta() {
                global $wpdb;
                $wpdb->query(
                        "DELETE FROM {$wpdb->commentmeta} WHERE comment_id NOT IN ( SELECT comment_ID FROM {$wpdb->comments} )" // phpcs:ignore WordPress.DB
                );
        }

        /**
         * Keep wp_count_comments() accurate after bulk deletion.
         */
        protected static function flush_comment_count_cache() {
                if ( function_exists( 'wp_cache_flush_group' ) ) {
                        wp_cache_flush_group( 'counts' );
                } else {
                        wp_cache_delete( 'comments-0', 'counts' );
                }
        }

        /**
         * Convert Latin digits to Persian digits for the admin UI.
         *
         * @param int $number Number to convert.
         * @return string Persian-digit string.
         */
        public static function fa_num( $number ) {
                return strtr(
                        (string) (int) $number,
                        array(
                                '0' => '۰',
                                '1' => '۱',
                                '2' => '۲',
                                '3' => '۳',
                                '4' => '۴',
                                '5' => '۵',
                                '6' => '۶',
                                '7' => '۷',
                                '8' => '۸',
                                '9' => '۹',
                        )
                );
        }
}
