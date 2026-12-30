<?php
/**
 * TimeSaver — uninstall cleanup: remove every option the plugin stores.
 *
 * @package TimeSaver
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
        exit;
}

$timesaver_options = array(
        'timesaver_auto_spam',
        'timesaver_auto_trash',
        'timesaver_auto_transients',
        'timesaver_auto_close_comments',
        'timesaver_close_comments_days',
        'timesaver_auto_revisions',
        'timesaver_revision_days',
);

foreach ( $timesaver_options as $timesaver_option ) {
        delete_option( $timesaver_option );
}

delete_transient( 'timesaver_last_result' );
