<?php
/*
Plugin Name: Gravity Forms – UTM Fields
Description: Adds UTM field functionality to Gravity Forms.
Version:     1.0
Author:      Digital Roo
Author URI:  https://digitalroo.co.uk/
Text Domain: gf-utm-fields
Developer:   Dennish Karki
License:     GPL-2.0+
License URI: http://www.gnu.org/licenses/gpl-2.0.txt
*/

add_action( 'gform_loaded', 'gf_utm_field_register', 5 );
function gf_utm_field_register() {
    if ( class_exists( 'GF_Fields' ) ) {
        require_once __DIR__ . '/class-gf-utm-fields.php';
        
        // Initialize the addon
        GF_UTM_Fields_AddOn::get_instance();
    }
}

// Enqueue scripts only when Gravity Forms are present and UTM fields are enabled
add_action( 'gform_enqueue_scripts', 'gf_utm_fields_enqueue_scripts', 10, 2 );
function gf_utm_fields_enqueue_scripts( $form, $is_ajax ) {
    // Check if UTM fields are enabled for this form
    if ( ! isset( $form['enable_utm_fields'] ) || empty( $form['enable_utm_fields'] ) ) {
        return;
    }
    
    // Enqueue script for forms that have UTM fields
    wp_enqueue_script(
        'gf-utm-fields',
        plugin_dir_url( __FILE__ ) . 'gf-utm-fields.js',
        array( 'jquery' ),
        '1.0',
        true // Load in footer
    );
    
    // Pass UTM parameter names to JavaScript
    wp_localize_script( 'gf-utm-fields', 'gfUtmFields', array(
        'utmParams' => array(
            'utm_source', 'utm_medium', 'utm_campaign', 'utm_content',
            'utm_term', 'utm_creative', 'utm_placement', 'gad_source',
            'gad_campaignid', 'gbraid', 'gclid', 'fbclid', 'msclid'
        ),
        'formId' => $form['id']
    ) );
}

// Also enqueue on admin for form editor
add_action( 'gform_editor_js', 'gf_utm_fields_admin_scripts' );
function gf_utm_fields_admin_scripts() {
    wp_enqueue_script(
        'gf-utm-fields-admin',
        plugin_dir_url( __FILE__ ) . 'gf-utm-fields.js',
        array( 'jquery' ),
        '1.0',
        true
    );
}

// Add admin CSS to hide UTM fields
add_action( 'admin_head', 'gf_utm_fields_admin_css' );
function gf_utm_fields_admin_css() {
    if ( ! GFForms::is_gravity_page() ) {
        return;
    }
    
    echo '<style>
        .gfield.gfield--type-utm_source,
        .gfield.gfield--type-utm_medium,
        .gfield.gfield--type-utm_campaign,
        .gfield.gfield--type-utm_content,
        .gfield.gfield--type-utm_term,
        .gfield.gfield--type-utm_creative,
        .gfield.gfield--type-utm_placement,
        .gfield.gfield--type-gad_source,
        .gfield.gfield--type-gad_campaignid,
        .gfield.gfield--type-gbraid,
        .gfield.gfield--type-gclid,
        .gfield.gfield--type-fbclid,
        .gfield.gfield--type-msclid {
            display: none !important;
        }
    </style>';
}