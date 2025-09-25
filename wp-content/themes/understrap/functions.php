<?php
/**
 * UnderStrap functions and definitions
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

// UnderStrap's includes directory.
$understrap_inc_dir = 'inc';

// Array of files to include.
$understrap_includes = array(
	'/theme-settings.php',                  // Initialize theme default settings.
	'/setup.php',                           // Theme setup and custom theme supports.
	'/widgets.php',                         // Register widget area.
	'/enqueue.php',                         // Enqueue scripts and styles.
	'/template-tags.php',                   // Custom template tags for this theme.
	'/pagination.php',                      // Custom pagination for this theme.
	'/hooks.php',                           // Custom hooks.
	'/extras.php',                          // Custom functions that act independently of the theme templates.
	'/customizer.php',                      // Customizer additions.
	'/custom-comments.php',                 // Custom Comments file.
	'/class-wp-bootstrap-navwalker.php',    // Load custom WordPress nav walker. Trying to get deeper navigation? Check out: https://github.com/understrap/understrap/issues/567.
	'/editor.php',                          // Load Editor functions.
	'/block-editor.php',                    // Load Block Editor functions.
	'/deprecated.php',                      // Load deprecated functions.
);

// Load WooCommerce functions if WooCommerce is activated.
if ( class_exists( 'WooCommerce' ) ) {
	$understrap_includes[] = '/woocommerce.php';
}

// Load Jetpack compatibility file if Jetpack is activiated.
if ( class_exists( 'Jetpack' ) ) {
	$understrap_includes[] = '/jetpack.php';
}

// Include files.
foreach ( $understrap_includes as $file ) {
	require_once get_theme_file_path( $understrap_inc_dir . $file );
}
function create_book_post_type() {
    $labels = array(
        'name'               => 'Books',
        'singular_name'      => 'Book',
        'menu_name'          => 'Books',
        'name_admin_bar'     => 'Book',
        'add_new'            => 'Add New',
        'add_new_item'       => 'Add New Book',
        'new_item'           => 'New Book',
        'edit_item'          => 'Edit Book',
        'view_item'          => 'View Book',
        'all_items'          => 'All Books',
        'search_items'       => 'Search Books',
        'not_found'          => 'No books found.',
        'not_found_in_trash' => 'No books found in Trash.',
    );

    $args = array(
        'labels'             => $labels,
        'description'        => 'Books custom post type.',
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array('slug' => 'book'),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => null,
        'supports'           => array('title', 'editor', 'author', 'thumbnail', 'excerpt', 'comments'),
    );

    register_post_type('book', $args);
}
add_action('init', 'create_book_post_type');




function create_teams_post_type() {
    $labels = array(
        'name'               => 'Teams',
        'singular_name'      => 'Team',
        'menu_name'          => 'Teams',
        'name_admin_bar'     => 'Team',
        'add_new'            => 'Add New',
        'add_new_item'       => 'Add New Team Member',
        'new_item'           => 'New Team Member',
        'edit_item'          => 'Edit Team Member',
        'view_item'          => 'View Team Member',
        'all_items'          => 'All Team Members',
        'search_items'       => 'Search Teams',
        'not_found'          => 'No teams found.',
        'not_found_in_trash' => 'No teams found in Trash.',
    );

    $args = array(
        'labels'             => $labels,
        'description'        => 'Team Members with designation and location',
        'public'             => true,
        'menu_icon'          => 'dashicons-groups',
        'show_ui'            => true,
        'show_in_menu'       => true,
        'supports'           => array('title', 'editor', 'thumbnail'),
        'has_archive'        => true,
        'rewrite'            => array('slug' => 'teams'),
    );

    register_post_type('teams', $args);
}
add_action('init', 'create_teams_post_type');


function add_teams_custom_metaboxes() {
    add_meta_box(
        'team_meta_box',          // ID
        'Team Details',           // Title
        'team_meta_box_callback', // Callback
        'teams',                  // Post type
        'normal',
        'default'
    );
}
add_action('add_meta_boxes', 'add_teams_custom_metaboxes');

function team_meta_box_callback($post) {
    // Get current values
    $designation = get_post_meta($post->ID, '_team_designation', true);
    $location = get_post_meta($post->ID, '_team_location', true);
    $locations = ['New York', 'London', 'Tokyo', 'Delhi', 'Sydney'];
    ?>

    <p>
        <label for="team_designation">Designation:</label><br>
        <input type="text" id="team_designation" name="team_designation" value="<?php echo esc_attr($designation); ?>" style="width:100%;" />
    </p>

    <p>
        <label for="team_location">Location:</label><br>
        <select id="team_location" name="team_location" style="width:100%;">
            <option value="">-- Select Location --</option>
            <?php foreach ($locations as $loc) : ?>
                <option value="<?php echo esc_attr($loc); ?>" <?php selected($location, $loc); ?>>
                    <?php echo esc_html($loc); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </p>

    <?php
}

function save_teams_meta($post_id) {
    if (array_key_exists('team_designation', $_POST)) {
        update_post_meta($post_id, '_team_designation', sanitize_text_field($_POST['team_designation']));
    }

    if (array_key_exists('team_location', $_POST)) {
        update_post_meta($post_id, '_team_location', sanitize_text_field($_POST['team_location']));
    }
}
add_action('save_post', 'save_teams_meta');




function save_team_meta_fields($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

    if (isset($_POST['team_designation'])) {
        update_post_meta($post_id, '_team_designation', sanitize_text_field($_POST['team_designation']));
    }

    if (isset($_POST['team_location'])) {
        update_post_meta($post_id, '_team_location', sanitize_text_field($_POST['team_location']));
    }
}
add_action('save_post', 'save_team_meta_fields');
