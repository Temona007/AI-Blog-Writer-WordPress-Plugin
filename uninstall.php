<?php
/**
 * Uninstall script for AI Blog Writer Plugin
 * 
 * This file is executed when the plugin is deleted from WordPress admin.
 * It removes all plugin data and settings from the database.
 */

// If uninstall not called from WordPress, exit
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// Remove plugin options
delete_option('ai_blog_writer_openai_key');
delete_option('ai_blog_writer_default_tone');
delete_option('ai_blog_writer_default_length');
delete_option('ai_blog_writer_debug_mode');

// Remove any transients created by the plugin
delete_transient('ai_blog_writer_cache');

// Clean up any scheduled events
wp_clear_scheduled_hook('ai_blog_writer_cleanup');

// Remove any custom database tables if they exist
global $wpdb;

// Example: Remove custom table if it exists
// $table_name = $wpdb->prefix . 'ai_blog_writer_logs';
// $wpdb->query("DROP TABLE IF EXISTS $table_name");

// Clear any cached data
wp_cache_flush();

// Log the uninstallation (optional)
if (function_exists('error_log')) {
    error_log('AI Blog Writer Plugin uninstalled successfully');
}
