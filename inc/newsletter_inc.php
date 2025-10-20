<?php 
 function newsletter_required_scripts(){
	 wp_enqueue_style( 'newsletter-styles', IM_NEWSLETTER_PLUGIN_URL . '/css/newsletter-style.css', '', '1.0.0' );
	 wp_enqueue_script( 'newsletter-script', IM_NEWSLETTER_PLUGIN_URL . '/js/newsletter-script.js', array('jquery','owl'), '', true );
 }
add_action( 'wp_enqueue_scripts', 'newsletter_required_scripts' ); 

function latest_newsletter_only( $wp_query ) {
	if ( $wp_query->is_main_query() && is_post_type_archive( 'im-newsletter' ) && !is_admin() ) {
		$wp_query->set( 'posts_per_page', 1 );
		$wp_query->set( 'tax_query', array('relation'=>'AND',array('taxonomy'=>'im-newsletter-type','field'=>'slug','terms'=>'parent-newsletter')) );
	}
	if ( $wp_query->is_main_query() && is_tax( 'im-newsletter-type' ) && !is_admin() ) {
		$wp_query->set( 'posts_per_page', 1 );
	}
}
add_action('pre_get_posts', 'latest_newsletter_only');

function newsletter_template($template) {
  if (is_post_type_archive('im-newsletter') && !is_paged()) {
    $template = get_stylesheet_directory().'/single-im-newsletter.php';
  }
  if (is_tax( 'im-newsletter-type' ) && !is_paged()) {
    $template = get_stylesheet_directory().'/single-im-newsletter.php';
  }
  return $template;
}
add_filter('template_include','newsletter_template');


add_action( 'init', function() {
	register_post_type( 'im-newsletter', array(
	'labels' => array(
		'name' => 'Newsletters',
		'singular_name' => 'Newsletter',
		'menu_name' => 'Newsletters',
		'all_items' => 'All Newsletters',
		'edit_item' => 'Edit Newsletter',
		'view_item' => 'View Newsletter',
		'view_items' => 'View Newsletters',
		'add_new_item' => 'Add New Newsletter',
		'new_item' => 'New Newsletter',
		'parent_item_colon' => 'Parent Newsletter:',
		'search_items' => 'Search Newsletters',
		'not_found' => 'No newsletters found',
		'not_found_in_trash' => 'No newsletters found in the bin',
		'archives' => 'Newsletter Archives',
		'attributes' => 'Newsletter Attributes',
		'insert_into_item' => 'Insert into newsletter',
		'uploaded_to_this_item' => 'Uploaded to this newsletter',
		'filter_items_list' => 'Filter newsletters list',
		'filter_by_date' => 'Filter newsletters by date',
		'items_list_navigation' => 'Newsletters list navigation',
		'items_list' => 'Newsletters list',
		'item_published' => 'Newsletter published.',
		'item_published_privately' => 'Newsletter published privately.',
		'item_reverted_to_draft' => 'Newsletter reverted to draft.',
		'item_scheduled' => 'Newsletter scheduled.',
		'item_updated' => 'Newsletter updated.',
		'item_link' => 'Newsletter Link',
		'item_link_description' => 'A link to a newsletter.',
	),
	'public' => true,
	'show_in_rest' => true,
	'supports' => array(
		0 => 'title',
		1 => 'editor',
		2 => 'thumbnail',
	),
	'taxonomies' => array(
		0 => 'im-newsletter-type',
	),
	'has_archive' => true,
	'rewrite' => array(
		'slug' => 'newsletters',
		'feeds' => false,
	),
	'delete_with_user' => false,
) );

} );

add_action( 'init', function() {
	register_taxonomy( 'im-newsletter-type', array(
	0 => 'im-newsletter',
), array(
	'labels' => array(
		'name' => 'Newsletter Types',
		'singular_name' => 'Newsletter Type',
		'menu_name' => 'Newsletter Type',
		'all_items' => 'All Newsletter Type',
		'edit_item' => 'Edit Newsletter Type',
		'view_item' => 'View Newsletter Type',
		'update_item' => 'Update Newsletter Type',
		'add_new_item' => 'Add New Newsletter Type',
		'new_item_name' => 'New Newsletter Type Name',
		'parent_item' => 'Parent Newsletter Type',
		'parent_item_colon' => 'Parent Newsletter Type:',
		'search_items' => 'Search Newsletter Type',
		'not_found' => 'No newsletter type found',
		'no_terms' => 'No newsletter type',
		'filter_by_item' => 'Filter by newsletter type',
		'items_list_navigation' => 'Newsletter Type list navigation',
		'items_list' => 'Newsletter Type list',
		'back_to_items' => '← Go to newsletter type',
		'item_link' => 'Newsletter Type Link',
		'item_link_description' => 'A link to a newsletter type',
	),
	'public' => true,
	'hierarchical' => true,
	'show_in_menu' => true,
	'show_in_rest' => true,
) );
} );


?>