<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register a custom post type called "MKGD".
 *
 * @see get_post_type_labels() for label keys.
 */
function mkgd_register_post_type()
{
    $labels = array(
        'name' => _x('MK-GD', 'Post type general name', 'mkgd'),
        'singular_name' => _x('MK-GD', 'Post type singular name', 'mkgd'),
        'menu_name' => _x('MK-GD', 'Admin Menu text', 'mkgd'),
        'name_admin_bar' => _x('MK-GD', 'Add New on Toolbar', 'mkgd'),
        'add_new' => __('Add New', 'mkgd'),
        'add_new_item' => __('Add MK-GD', 'mkgd'),
        'new_item' => __('New MK-GD', 'mkgd'),
        'edit_item' => __('Edit MK-GD', 'mkgd'),
        'view_item' => __('View MK-GD', 'mkgd'),
        'all_items' => __('All MK-GD', 'mkgd'),
        'search_items' => __('Search MK-GD', 'mkgd'),
        'parent_item_colon' => __('Parent MK-GD:', 'mkgd'),
        'not_found' => __('No MK-GD found.', 'mkgd'),
        'not_found_in_trash' => __('No MK-GD found in Trash.', 'mkgd'),
        'featured_image' => _x('MK-GD Cover Image', 'Overrides the “Featured Image” phrase for this post type. Added in 4.3', 'mkgd'),
        'set_featured_image' => _x('Set cover image', 'Overrides the “Set featured image” phrase for this post type. Added in 4.3', 'mkgd'),
        'remove_featured_image' => _x('Remove cover image', 'Overrides the “Remove featured image” phrase for this post type. Added in 4.3', 'mkgd'),
        'use_featured_image' => _x('Use as cover image', 'Overrides the “Use as featured image” phrase for this post type. Added in 4.3', 'mkgd'),
        'archives' => _x('MK-GD archives', 'The post type archive label used in nav menus. Default “Post Archives”. Added in 4.4', 'mkgd'),
        'insert_into_item' => _x('Insert into MK-GD', 'Overrides the “Insert into post”/”Insert into page” phrase (used when inserting media into a post). Added in 4.4', 'mkgd'),
        'uploaded_to_this_item' => _x('Uploaded to this MK-GD', 'Overrides the “Uploaded to this post”/”Uploaded to this page” phrase (used when viewing media attached to a post). Added in 4.4', 'mkgd'),
        'filter_items_list' => _x('Filter MK-GD list', 'Screen reader text for the filter links heading on the post type listing screen. Default “Filter posts list”/”Filter pages list”. Added in 4.4', 'mkgd'),
        'items_list_navigation' => _x('MK-GD list navigation', 'Screen reader text for the pagination heading on the post type listing screen. Default “Posts list navigation”/”Pages list navigation”. Added in 4.4', 'mkgd'),
        'items_list' => _x('MK-GD list', 'Screen reader text for the items list heading on the post type listing screen. Default “Posts list”/”Pages list”. Added in 4.4', 'mkgd'),
    );

    $args = array(
        'labels' => $labels,
        'public' => true,
        'show_in_rest' => true,
        'publicly_queryable' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'mkgd'),
        'capability_type' => 'post',
        'has_archive' => true,
        'hierarchical' => false,
        'menu_position' => null,
        'supports' => array('title'),
        'menu_icon' => 'dashicons-location-alt',
    );

    register_post_type('mkgd', $args);
}

add_action('init', 'mkgd_register_post_type');


add_action('cmb2_admin_init', 'mkgd_register_metabox');
/**
 * Hook in and add a demo metabox. Can only happen on the 'cmb2_admin_init' or 'cmb2_init' hook.
 */
function mkgd_register_metabox()
{
    $prefix = "mkgd_";
    /**
     * Sample metabox to demonstrate each field type included
     */
    $mkgd_fields = new_cmb2_box(array(
        'id' => $prefix . 'metabox',
        'title' => esc_html__('Google Maps Settings', 'mkgd'),
        'object_types' => array('mkgd'), // Post type
    ));


    $mkgd_fields->add_field(array(
        'name' => esc_html__('Origin', 'mkgd'),
        'desc' => esc_html__('Default origin for Google map', 'mkgd'),
        'id' => $prefix . 'origin',
        'type' => 'text_medium',
        'options' => array(
            "onFocus" => "geolocate()",
        ),
    ));

    $mkgd_fields->add_field(array(
        'name' => esc_html__('Destination', 'mkgd'),
        'desc' => esc_html__('Default destination for Google map', 'mkgd'),
        'id' => $prefix . 'destination',
        'type' => 'text_medium',
    ));


    $mkgd_fields->add_field(array(
        'name' => esc_html__('Unit System', 'mkgd'),
        'desc' => esc_html__('Default unit system for Google map', 'mkgd'),
        'id' => $prefix . 'unit_system',
        'type' => 'select',
        'default' => 'metric',
        'options' => array(
            'metric' => __('Metric', 'mkgd'),
            'imperial' => __('Imperial', 'mkgd'),
        ),
    ));

    $mkgd_fields->add_field(array(
        'name' => esc_html__('Map width', 'mkgd'),
        'desc' => esc_html__('Default width for Google map', 'mkgd'),
        'id' => $prefix . 'width',
        'type' => 'text_medium',
    ));

    $mkgd_fields->add_field(array(
        'name' => esc_html__('Map Height', 'mkgd'),
        'desc' => esc_html__('Default height for Google map', 'mkgd'),
        'id' => $prefix . 'height',
        'type' => 'text_medium',
    ));

    $mkgd_fields->add_field(array(
        'name' => esc_html__('Hide Origin', 'mkgd'),
        'desc' => esc_html__('Hide origin on Google map', 'mkgd'),
        'id' => $prefix . 'hide_origin',
        'type' => 'checkbox',
    ));

    $mkgd_fields->add_field(array(
        'name' => esc_html__('Hide Destination', 'mkgd'),
        'desc' => esc_html__('Hide destination on Google map', 'mkgd'),
        'id' => $prefix . 'hide_destination',
        'type' => 'checkbox',
    ));
    

}

/*
 * Create Side Meta Box
 */
add_action('cmb2_admin_init', 'mkgd_side_metabox');
/**
 * Hook in and add a demo metabox. Can only happen on the 'cmb2_admin_init' or 'cmb2_init' hook.
 */
function mkgd_side_metabox()
{
    $prefix = "mkgd_";

    $post_id = 0;

    // Get the current ID
    if ( isset( $_GET['post'] ) && !is_array( $_GET['post'] ) ) {
        $post_id = absint( $_GET['post'] );
    } elseif ( isset( $_POST['post_ID'])  ) {
        $post_id = absint( $_POST['post_ID'] );
    }

    /**
     * Sample metabox to demonstrate each field type included
     */
    $mkgd_side_meta_fields = new_cmb2_box(array(
        'id' => $prefix . 'side-metabox',
        'title' => esc_html__('MKGD Shortcode', 'mkgd'),
        'context' => 'side',
        'priority' => 'low',
        'object_types' => array('mkgd'), // Post type
    ));

    $mkgd_side_meta_fields->add_field(array(
        'name' => esc_html__('[MKGD id="'.$post_id.'"]', 'mkgd'),
        'desc' => esc_html__('Use this shortcode in posts/pages', 'mkgd'),
        'id' => $prefix . 'sc',
        'type' => 'title',
    ));
}


/*
 * Create Donation Meta Box
 */
add_action('cmb2_admin_init', 'mkgd_donation_metabox');
function mkgd_donation_metabox()
{
    $prefix = "mkgd_";

    $mkgd_side_meta_fields = new_cmb2_box(array(
        'id' => $prefix . 'donation-metabox',
        'title' => esc_html__('DONATE', 'mkgd'),
        'context' => 'side',
        'priority' => 'low',
        'object_types' => array('mkgd'), // Post type
    ));

    $mkgd_side_meta_fields->add_field(array(
        'name' => esc_html__('If you like the plugin, you can buy me a beer !!!', 'mkgd'),
        'desc' => '<a href="https://www.paypal.com/cgi-bin/webscr?cmd=_s-xclick&hosted_button_id=7N283YV4KLEQ2" title="Donate" target="_blank"><img src="https://www.paypalobjects.com/en_GB/i/btn/btn_donateCC_LG.gif" alt="Donate" title="Donate" /></a>',        
        'id' => $prefix . 'donate',
        'type' => 'title',
    ));
}

/*
 *
 * Creat Settings Page
 *
 */

add_action('cmb2_admin_init', 'mkgd_settings_page');
/**
 * Hook in and register a metabox to handle a theme options page and adds a menu item.
 */
function mkgd_settings_page()
{
    $prefix = "mkgd_";

    /**
     * Registers options page menu item and form.
     */
    $mkgd_settings = new_cmb2_box(array(
        'id' => $prefix . 'settings_page',
        'title' => esc_html__('MKGD Settings', 'mkgd'),
        'object_types' => array('options-page'),
        'menu_title' => esc_html__('Settings', 'mkgd'),
        'parent_slug' => 'edit.php?post_type=mkgd',
        'option_key' => $prefix . 'settings', // The option key and admin menu page slug.
        'save_button'     => esc_html__( 'Save', 'cmb2' ),

    ));

    $mkgd_settings->add_field(array(
        'name' => esc_html__('Google Maps API Key', 'mkgd'),
        'desc' => esc_html__('Add your Google Maps API key', 'mkgd'),
        'id' => $prefix . 'gmaps_api_key',
        'type' => 'text',
    ));

    $mkgd_settings->add_field(array(
        'name' => esc_html__('Google Map ID', 'mkgd'),
        'desc' => esc_html__('Optional. Create one in Google Cloud under Map Management. Google\'s DEMO_MAP_ID is used when empty; set your own for live sites.', 'mkgd'),
        'id' => $prefix . 'map_id',
        'type' => 'text',
    ));

    $mkgd_settings->add_field(array(
        'name' => esc_html__('Language', 'mkgd'),
        'desc' => esc_html__('Default language for Google map', 'mkgd'),
        'id' => $prefix . 'language',
        'type' => 'select',
        'default' => 'en',
        'options' => array(
            'af' => __('Afrikaans', 'mkgd'),
            'sq' => __('Albanian', 'mkgd'),
            'am' => __('Amharic', 'mkgd'),
            'ar' => __('Arabic', 'mkgd'),
            'hy' => __('Armenian', 'mkgd'),
            'az' => __('Azerbaijani', 'mkgd'),
            'eu' => __('Basque', 'mkgd'),
            'be' => __('Belarusian', 'mkgd'),
            'bn' => __('Bengali', 'mkgd'),
            'bs' => __('Bosnian', 'mkgd'),
            'bg' => __('Bulgarian', 'mkgd'),
            'my' => __('Burmese', 'mkgd'),
            'ca' => __('Catalan', 'mkgd'),
            'zh' => __('Chinese', 'mkgd'),
            'zh-CN' => __('Chinese (Simplified)', 'mkgd'),
            'zh-HK' => __('Chinese (Hong Kong)', 'mkgd'),
            'zh-TW' => __('Chinese (Traditional)', 'mkgd'),
            'hr' => __('Croatian', 'mkgd'),
            'cs' => __('Czech', 'mkgd'),
            'da' => __('Danish', 'mkgd'),
            'nl' => __('Dutch', 'mkgd'),
            'en' => __('English', 'mkgd'),
            'en-AU' => __('English (Australian)', 'mkgd'),
            'en-GB' => __('English (Great Britain)', 'mkgd'),
            'et' => __('Estonian', 'mkgd'),
            'fa' => __('Farsi', 'mkgd'),
            'fi' => __('Finnish', 'mkgd'),
            'fil' => __('Filipino', 'mkgd'),
            'fr' => __('French', 'mkgd'),
            'fr-CA' => __('French (Canada)', 'mkgd'),
            'gl' => __('Galician', 'mkgd'),
            'ka' => __('Georgian', 'mkgd'),
            'de' => __('German', 'mkgd'),
            'el' => __('Greek', 'mkgd'),
            'gu' => __('Gujarati', 'mkgd'),
            'iw' => __('Hebrew', 'mkgd'),
            'hi' => __('Hindi', 'mkgd'),
            'hu' => __('Hungarian', 'mkgd'),
            'is' => __('Icelandic', 'mkgd'),
            'id' => __('Indonesian', 'mkgd'),
            'it' => __('Italian', 'mkgd'),
            'ja' => __('Japanese', 'mkgd'),
            'kn' => __('Kannada', 'mkgd'),
            'kk' => __('Kazakh', 'mkgd'),
            'km' => __('Khmer', 'mkgd'),
            'ko' => __('Korean', 'mkgd'),
            'ky' => __('Kyrgyz', 'mkgd'),
            'lo' => __('Lao', 'mkgd'),
            'lv' => __('Latvian', 'mkgd'),
            'lt' => __('Lithuanian', 'mkgd'),
            'mk' => __('Macedonian', 'mkgd'),
            'ms' => __('Malay', 'mkgd'),
            'ml' => __('Malayalam', 'mkgd'),
            'mr' => __('Marathi', 'mkgd'),
            'mn' => __('Mongolian', 'mkgd'),
            'ne' => __('Nepali', 'mkgd'),
            'no' => __('Norwegian', 'mkgd'),
            'pl' => __('Polish', 'mkgd'),
            'pt' => __('Portuguese', 'mkgd'),
            'pt-BR' => __('Portuguese (Brazil)', 'mkgd'),
            'pt-PT' => __('Portuguese (Portugal)', 'mkgd'),
            'pa' => __('Punjabi', 'mkgd'),
            'ro' => __('Romanian', 'mkgd'),
            'ru' => __('Russian', 'mkgd'),
            'sr' => __('Serbian', 'mkgd'),
            'si' => __('Sinhalese', 'mkgd'),
            'sk' => __('Slovak', 'mkgd'),
            'sl' => __('Slovenian', 'mkgd'),
            'es' => __('Spanish', 'mkgd'),
            'es-419' => __('Spanish (Latin America)', 'mkgd'),
            'sw' => __('Swahili', 'mkgd'),
            'sv' => __('Swedish', 'mkgd'),
            'ta' => __('Tamil', 'mkgd'),
            'te' => __('Telugu', 'mkgd'),
            'th' => __('Thai', 'mkgd'),
            'tr' => __('Turkish', 'mkgd'),
            'uk' => __('Ukrainian', 'mkgd'),
            'ur' => __('Urdu', 'mkgd'),
            'uz' => __('Uzbek', 'mkgd'),
            'vi' => __('Vietnamese', 'mkgd'),
            'zu' => __('Zulu', 'mkgd'),
        ),
    ));
    /*$mkgd_settings->add_field(array(
        'name' => '',//esc_html__('If you like the plugin, you can buy me a beer', 'mkgd'),
        'desc' => '<a href="https://www.paypal.com/cgi-bin/webscr?cmd=_s-xclick&hosted_button_id=7N283YV4KLEQ2" title="Donate" target="_blank"><img src="https://www.paypalobjects.com/en_GB/i/btn/btn_donateCC_LG.gif" alt="Donate" title="Donate" /></a>',
        'id' => $prefix . 's',
        'type' => 'title',
    ));*/
}



