<?php
/**
 * Plugin Name: Corefy WordPress Plugin
 * Description: WooCommerce Corefy payment plugin.
 * Version: 1.0
 * Author: Biaxol
 * Text Domain: corefy
 */

use Corefy\WordPress\Gateway;

if (!defined('ABSPATH')) {
    exit;
}

add_action(
    'plugins_loaded',
    function () {
        require_once plugin_dir_path(__FILE__) . 'autoload.php';
        Gateway::getInstance();
    }
);

add_filter(
    'woocommerce_payment_gateways',
    function ($methods) {
        $methods[] = Gateway::class;

        return $methods;
    }
);

add_action('init', function () {
    add_rewrite_endpoint('order-status-check', EP_ROOT);
});

add_action('template_redirect', function () {
    if (get_query_var('order-status-check', false) !== false) {
        $order_id = (int) ($_GET['order_id'] ?? 0);
        if ($order_id) {
            $order = wc_get_order($order_id);
            if ($order) {
                $status = $order->get_status();
                if ($status === 'failed' || $status === 'pending') {
                    wp_safe_redirect(wc_get_checkout_url() . '?status=' . $status);
                    exit;
                }
            }
        }
        wp_safe_redirect(home_url());
        exit;
    }
});
