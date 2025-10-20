<?php 
/**
 * Plugin Name: Innermedia Newsletters
 * Plugin URI: https://www.innermedia.co.uk
 * Description: Innermedia Newlsetter Block
 * Version: 1.0
 */
// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

// Plugin Folder Path.
if ( ! defined( 'IM_NEWSLETTER_PLUGIN_DIR' ) ) {
	define( 'IM_NEWSLETTER_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
}

// Plugin Folder URL.
if ( ! defined( 'IM_NEWSLETTER_PLUGIN_URL' ) ) {
	define( 'IM_NEWSLETTER_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
}

// Plugin Root File.
if ( ! defined( 'IM_NEWSLETTER_PLUGIN_FILE' ) ) {
	define( 'IM_NEWSLETTER_PLUGIN_FILE', __FILE__ );
}

include_once('inc/newsletter_inc.php');
include_once('fields/newsletter-fields.php');
include_once('template-parts/template_layouts.php');
?>