<?php
/**
 * Plugin Name: Exclude Roles from Cart
 * Plugin URI: https://github.com/YOUR_USERNAME/exclude-roles-from-cart
 * Description: Excludes selected user roles from WooCommerce cart and abandoned cart tracking.
 * Version: 1.0.0
 * Author: Aatir Azeem
 * Author URI: https://yourwebsite.com
 * License: GPL2
 * Text Domain: exclude-roles-from-cart
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Define constants
define( 'ERF_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'ERF_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

// Include settings file
require_once ERF_PLUGIN_PATH . 'includes/class-erf-settings.php';

/**
 * Check if user should be excluded
 */
function erf_should_exclude_user() {
    if ( ! is_user_logged_in() ) return false;

    $excluded_roles = get_option( 'exclude_roles_from_cart_roles', [] );
    if ( empty( $excluded_roles ) ) return false;

    $user = wp_get_current_user();
    foreach ( $user->roles as $role ) {
        if ( in_array( $role, (array) $excluded_roles, true ) ) {
            return true;
        }
    }

    return false;
}

/**
 * Clear cart and redirect excluded users
 */
add_action( 'template_redirect', function() {
    if ( erf_should_exclude_user() ) {

        if ( WC()->cart ) {
            WC()->cart->empty_cart();
        }

        if ( is_cart() || is_checkout() ) {
            wp_redirect( home_url() );
            exit;
        }
    }
});

/**
 * Prevent abandoned cart tracking for excluded users
 */
add_action( 'init', function() {
    if ( erf_should_exclude_user() ) {
        remove_all_actions( 'woocommerce_cart_updated' );
        remove_all_actions( 'woocommerce_checkout_update_order_meta' );
        remove_all_actions( 'wp_ajax_nopriv_ac_save_cart' );
        remove_all_actions( 'wp_ajax_ac_save_cart' );
    }
});
