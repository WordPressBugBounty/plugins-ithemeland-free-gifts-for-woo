<?php
namespace ITFreeGift\classes\admin\catalog;

defined('ABSPATH') || exit;

/** Popup locations displayed in the admin-only sample picker. */
class PopupPageTargets
{
    public static function groups()
    {
        $wp = [
            'system_front_page' => __('Front page', 'ithemeland-free-gifts-for-woo'),
            'system_home' => __('Blog / Posts page', 'ithemeland-free-gifts-for-woo'),
            'system_pages' => __('All WordPress pages', 'ithemeland-free-gifts-for-woo'),
            'system_posts' => __('All blog posts', 'ithemeland-free-gifts-for-woo'),
            'system_singular' => __('All singular content', 'ithemeland-free-gifts-for-woo'),
            'system_attachment' => __('Attachment pages', 'ithemeland-free-gifts-for-woo'),
            'system_archive' => __('All archives', 'ithemeland-free-gifts-for-woo'),
            'system_category' => __('Post category archives', 'ithemeland-free-gifts-for-woo'),
            'system_tag' => __('Post tag archives', 'ithemeland-free-gifts-for-woo'),
            'system_author' => __('Author archives', 'ithemeland-free-gifts-for-woo'),
            'system_date' => __('Date archives', 'ithemeland-free-gifts-for-woo'),
            'system_year' => __('Yearly archives', 'ithemeland-free-gifts-for-woo'),
            'system_month' => __('Monthly archives', 'ithemeland-free-gifts-for-woo'),
            'system_day' => __('Daily archives', 'ithemeland-free-gifts-for-woo'),
            'system_search' => __('Search results', 'ithemeland-free-gifts-for-woo'),
            'system_404' => __('404 / Not found', 'ithemeland-free-gifts-for-woo'),
            'system_privacy' => __('Privacy policy', 'ithemeland-free-gifts-for-woo'),
        ];
        $woo = [
            'system_product_taxonomy' => __('All product taxonomy archives', 'ithemeland-free-gifts-for-woo'),
            'system_account' => __('My account (all sections)', 'ithemeland-free-gifts-for-woo'),
            'system_account_dashboard' => __('My account dashboard', 'ithemeland-free-gifts-for-woo'),
        ];
        foreach (get_post_types(['public' => true], 'objects') as $type) {
            if (!in_array($type->name, ['page', 'post', 'attachment', 'product'], true)) {
                $wp['system_single_' . $type->name] = sprintf(__('Single: %s', 'ithemeland-free-gifts-for-woo'), $type->labels->singular_name);
            }
            if (!empty($type->has_archive) && $type->name !== 'product') {
                $wp['system_archive_' . $type->name] = sprintf(__('Archive: %s', 'ithemeland-free-gifts-for-woo'), $type->labels->name);
            }
        }
        foreach (get_taxonomies(['public' => true], 'objects') as $taxonomy) {
            if (in_array($taxonomy->name, ['category', 'post_tag'], true)) continue;
            $key = 'system_tax_' . $taxonomy->name;
            $label = sprintf(__('Taxonomy archive: %s', 'ithemeland-free-gifts-for-woo'), $taxonomy->labels->name);
            if (in_array('product', $taxonomy->object_type, true)) $woo[$key] = $label;
            else $wp[$key] = $label;
        }
        $labels = [
            'order-pay' => __('Order payment', 'ithemeland-free-gifts-for-woo'),
            'order-received' => __('Order received / Thank you', 'ithemeland-free-gifts-for-woo'),
            'orders' => __('My account: Orders', 'ithemeland-free-gifts-for-woo'),
            'view-order' => __('My account: View order', 'ithemeland-free-gifts-for-woo'),
            'downloads' => __('My account: Downloads', 'ithemeland-free-gifts-for-woo'),
            'edit-account' => __('My account: Account details', 'ithemeland-free-gifts-for-woo'),
            'edit-address' => __('My account: Addresses', 'ithemeland-free-gifts-for-woo'),
            'payment-methods' => __('My account: Payment methods', 'ithemeland-free-gifts-for-woo'),
            'add-payment-method' => __('My account: Add payment method', 'ithemeland-free-gifts-for-woo'),
            'delete-payment-method' => __('My account: Delete payment method', 'ithemeland-free-gifts-for-woo'),
            'set-default-payment-method' => __('My account: Set default payment method', 'ithemeland-free-gifts-for-woo'),
            'lost-password' => __('My account: Lost password', 'ithemeland-free-gifts-for-woo'),
            'customer-logout' => __('My account: Logout', 'ithemeland-free-gifts-for-woo'),
        ];
        if (function_exists('WC') && WC()->query) {
            foreach (WC()->query->get_query_vars() as $endpoint => $slug) {
                if (!$slug) continue;
                $woo['system_endpoint_' . $endpoint] = $labels[$endpoint] ?? sprintf(__('WooCommerce endpoint: %s', 'ithemeland-free-gifts-for-woo'), $endpoint);
            }
        }
        return [__('WordPress system pages', 'ithemeland-free-gifts-for-woo') => $wp, __('WooCommerce system pages', 'ithemeland-free-gifts-for-woo') => $woo];
    }

}
