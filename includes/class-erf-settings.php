<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class ERF_Settings {

    public function __construct() {
        add_filter( 'woocommerce_get_settings_advanced', [ $this, 'add_settings' ] );
    }

    public function add_settings( $settings ) {
        $roles = wp_roles()->get_names();
        $options = [];

        foreach ( $roles as $key => $name ) {
            $options[$key] = $name;
        }

        $new_settings = [
            [
                'title' => __( 'Exclude User Roles from Cart', 'exclude-roles-from-cart' ),
                'type'  => 'title',
                'desc'  => __( 'Select which user roles should be excluded from WooCommerce cart & abandoned cart tracking.', 'exclude-roles-from-cart' ),
                'id'    => 'exclude_roles_from_cart_title'
            ],
            [
                'title'    => __( 'Excluded Roles', 'exclude-roles-from-cart' ),
                'id'       => 'exclude_roles_from_cart_roles',
                'type'     => 'multiselect',
                'class'    => 'wc-enhanced-select',
                'css'      => 'min-width:300px;',
                'desc'     => __( 'Users with these roles will not be able to use cart or checkout.', 'exclude-roles-from-cart' ),
                'options'  => $options,
                'autoload' => false,
            ],
            [
                'type' => 'sectionend',
                'id'   => 'exclude_roles_from_cart_end'
            ],
        ];

        return array_merge( $settings, $new_settings );
    }
}

new ERF_Settings();
