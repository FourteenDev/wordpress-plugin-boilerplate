<?php
// If uninstall not called from WordPress, exit
if (!defined('WP_UNINSTALL_PLUGIN')) exit;

// Delete options
delete_option('fdwpbp_options');
delete_option('fdwpbp_db_version');

// Delete user meta data
// global $wpdb;
// $wpdb->query("DELETE FROM `{$wpdb->usermeta}` WHERE `meta_key` LIKE '_fdwpbp_%';");

// Delete transients
// $wpdb->query("DELETE FROM `{$wpdb->options}` WHERE `option_name` LIKE '_transient_fdwpbp_%';");

// Delete tables
// $wpdb->query("DROP TABLE IF EXISTS `{$wpdb->prefix}fdwpbp_example`;");

// Clear scheduled events
// wp_clear_scheduled_hook('fdwpbp_cleanup');
