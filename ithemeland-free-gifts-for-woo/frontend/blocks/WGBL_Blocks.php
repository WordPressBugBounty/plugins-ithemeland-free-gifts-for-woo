<?php

namespace ITFreeGift\frontend\blocks;

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

use ITFreeGift\frontend\blocks\carousel\WGBL_Block_Carousel;
use ITFreeGift\frontend\blocks\datatable\WGBL_Block_Datatable;
use ITFreeGift\frontend\blocks\grid\WGBL_Block_Grid;
use ITFreeGift\frontend\blocks\notice\WGBL_Block_Notice;

class WGBL_Blocks
{
    private static $instance;

    public static function init()
    {
        if (is_null(self::$instance)) {
            self::$instance = new self();
        }
    }

    private function __construct()
    {
        // Register validation filters immediately. The Store API callback is
        // retried on woocommerce_blocks_loaded when its registration function
        // becomes available.
        WGBL_Blocks_Store_API::init();
        add_action('woocommerce_blocks_loaded', [$this, 'register'], 10);
        add_action('init', [$this, 'register_block_styles'], 5);
        add_action('enqueue_block_editor_assets', [$this, 'enqueue_script']);
        $this->register_blocks();
        // Hook to enqueue_block_editor_assets which only runs in the editor
        add_action('enqueue_block_editor_assets', [$this, 'append_blocks_to_cart']);


        add_action('wp_enqueue_scripts', [$this, 'enqueue_cart_scripts']);
        add_filter('render_block_woocommerce/cart', [$this, 'render_automatic_gifts'], 20, 2);
        add_filter('render_block_woocommerce/checkout', [$this, 'render_automatic_gifts'], 20, 2);

        add_action('wp_ajax_update_block_cart_content', [$this, 'update_block_cart_content']);
        add_action('wp_ajax_nopriv_update_block_cart_content', [$this, 'update_block_cart_content']);
    }

    public function register()
    {
        WGBL_Blocks_Store_API::init();
    }

    private function register_blocks()
    {
        // WGBL_Block_Notice::register();
        WGBL_Block_Carousel::register();
        WGBL_Block_Grid::register();
        WGBL_Block_Datatable::register();

        // Register the gift grid block with render callback
        $this->register_inlineblock();
    }
    public function enqueue_script()
    {
        // Enqueue common block editor styles
        wp_enqueue_style('wgb-blocks-common-style', WGBL_FRONTEND_URL . 'blocks/assets/css/common-style.css', [], WGBL_VERSION);
    }

    /**
     * Register shared styles before the individual gift blocks are registered.
     *
     * Declaring these handles as block dependencies makes WordPress load them
     * inside the iframe-based editor as well as on the frontend.
     */
    public function register_block_styles()
    {
        wp_register_style('wgb-blocks-common-style', WGBL_FRONTEND_URL . 'blocks/assets/css/common-style.css', [], WGBL_VERSION);
        wp_register_style('it-gift-style', plugin_dir_url_wc_advanced_gift . 'assets/css/style/style.css', [], WGBL_VERSION);
        wp_register_style('it-gift-owl-carousel-style', plugin_dir_url_wc_advanced_gift . 'assets/css/owl-carousel/owl.carousel.min.css', ['it-gift-style'], WGBL_VERSION);
        wp_register_style('it-gift-datatables-style', plugin_dir_url_wc_advanced_gift . 'assets/css/datatables/jquery.dataTables.min.css', ['it-gift-style'], WGBL_VERSION);
    }

    /** Manual page content owns placement; automatic gifts stay outside React roots. */
    public function render_automatic_gifts($content, $block)
    {
        if (is_admin() || is_feed()) return $content;
        $context = ($block['blockName'] ?? '') === 'woocommerce/checkout' ? 'checkout' : 'cart';
        if (($context === 'cart' && !is_cart()) || ($context === 'checkout' && !is_checkout())) return $content;
        if (self::page_has_manual_gift() || self::contains_gift($block, true)
            || strpos($content, 'itg-shortoces-products') !== false
            || strpos($content, 'wp-block-wgb-wc-gift') !== false) return $content;
        $settings = itfreegift_get_settings();
        $position = $settings[$context === 'checkout' ? 'checkout_position' : 'position'] ?? 'none';
        if ($position === 'none' || $position === 'custom_hook') return $content;
        $layout = $settings[$context === 'checkout' ? 'checkout_layout' : 'layout'] ?? 'carousel';
        if ($context === 'cart' && $position === 'beside_coupon') $layout = 'dropdown';
        if (!in_array($layout, ['carousel', 'grid', 'datatable', 'dropdown'], true)) $layout = 'carousel';
        $html = '<div class="wp-block-wgb-wc-gift" data-wgbl-auto-context="' . esc_attr($context) . '">'
            . do_shortcode('[itg_gift_products type="' . $layout . '" context="' . $context . '"]') . '</div>';
        $before = $context === 'cart' ? $position === 'above_cart' : $position !== 'after_checkout_billing_form';
        return $before ? $html . $content : $content . $html;
    }

    /** Shared by storefront placement and the corresponding Settings notice. */
    public static function page_has_manual_gift($include_inline = true, $page_id = 0)
    {
        if (!$page_id) $page_id = get_queried_object_id();
        if (!$page_id) return false;
        return self::contains_gift(['innerBlocks' => parse_blocks((string) get_post_field('post_content', $page_id))], $include_inline);
    }

    private static function contains_gift($block, $include_inline, $visited = [])
    {
        $name = $block['blockName'] ?? '';
        if ($name === 'wgb/wc-gift') return $include_inline;
        if (in_array($name, ['wgb/gift-carousel', 'wgb/gift-grid', 'wgb/gift-datatable'], true)) return true;
        if ($name === 'core/block' && !empty($block['attrs']['ref'])) {
            $ref = (int) $block['attrs']['ref'];
            if (empty($visited[$ref])) {
                $visited[$ref] = true;
                if (self::contains_gift(['innerBlocks' => parse_blocks((string) get_post_field('post_content', $ref))], $include_inline, $visited)) return true;
            }
        }
        // Ignore literal examples and escaped shortcodes, which do not render gifts.
        if (!in_array($name, ['core/code', 'core/preformatted'], true)) {
            $html = $block['innerHTML'] ?? '';
            if (strpos($html, '[itg_gift_products') !== false
                && preg_match_all('/' . get_shortcode_regex(['itg_gift_products']) . '/s', $html, $matches, PREG_SET_ORDER)) {
                foreach ($matches as $match) {
                    if (!(($match[1] ?? '') === '[' && ($match[6] ?? '') === ']')) return true;
                }
            }
        }
        foreach ((array) ($block['innerBlocks'] ?? []) as $child) {
            if (self::contains_gift($child, $include_inline, $visited)) return true;
        }
        return false;
    }

    public function enqueue_cart_scripts()
    {
        if ((!is_cart() && !is_checkout()) || (!itfreegift_is_block_cart() && !itfreegift_is_block_checkout())) return;
        $context = is_checkout() ? 'checkout' : 'cart';
        $settings = itfreegift_get_settings();
        $layout = $settings[$context === 'checkout' ? 'checkout_layout' : 'layout'] ?? 'carousel';
        if (\iThemeland_enqueue_css_js::has_candidate_gift_context()) {
            \iThemeland_enqueue_css_js::enqueue_layout($layout);
        }
        wp_enqueue_script('wgb-cart-updates', WGBL_FRONTEND_URL . 'blocks/assets/js/cart-updates.js', ['jquery'], filemtime(WGBL_FRONTEND_DIR . 'blocks/assets/js/cart-updates.js'), true);
        wp_localize_script('wgb-cart-updates', 'wgb_vars', [
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('update_block_cart_content'),
            'context' => $context,
        ]);
    }

    public function append_blocks_to_cart()
    {
        // Ensure this code only runs in the block editor
        if (!is_admin() || !function_exists('get_current_screen') || !get_current_screen() || !get_current_screen()->is_block_editor()) {
            return;
        }

        list($block_name, $layout) = self::get_layout_from_setting('', '');

        if (!$block_name || !$layout) {
            return;
        }

        // Enqueue our script that will handle block appending
        wp_enqueue_script('wgb-append-blocks', WGBL_FRONTEND_URL . 'blocks/assets/js/append-blocks.js', ['wp-blocks', 'wp-dom-ready', 'wp-edit-post', 'wp-element', 'wp-components', 'wp-data', 'wp-hooks', 'wp-i18n', 'wp-block-editor'], filemtime(WGBL_FRONTEND_DIR . 'blocks/assets/js/append-blocks.js'), true);

        $block_html = $this->get_free_gifts_preview_html();

        // Pass the layout setting and preview HTML to our script for use in the editor
        wp_localize_script('wgb-append-blocks', 'WGBL_APPEND_DATA', [
            'layout'  => $layout,
            'blockName' => $block_name,
            'blockHtmlLayout' => $block_html
        ]);
    }

    private static function get_layout_from_setting($register_block_name, $register_layout)
    {
        // Saved manual blocks remain renderable even when automatic placement is None.
        $settings = get_option('wgb_settings', []);
        $layout = $settings['layout'] ?? 'carousel';
        if (!in_array($layout, ['carousel', 'grid', 'datatable'], true)) $layout = 'carousel';
        return ['wgb/wc-gift', $layout];
    }

    /**
     * Register automatic block in inlineblock of cart block.
     * 
     * @since 11.0.0
     * @return RegisterBlock 
     */
    public function register_inlineblock()
    {
        list($block_name, $layout) = self::get_layout_from_setting('', '');


        if (!$block_name || !$layout) {
            return;
        }
        register_block_type($block_name, [
            'attributes' => [
                'content' => [
                    'type' => 'string',
                    'default' => "[itg_gift_products type=\"$layout\"]"
                ]
            ],
            'render_callback' => function ($attributes, $content) use ($layout) {
                $settings = itfreegift_get_settings();
                $position_key = itfreegift_is_checkout_page() ? 'checkout_position' : 'position';
                if (($settings[$position_key] ?? 'none') === 'none') return '';
                // Every saved manual block retains its own placement; only automatic output is skipped.
                // Execute the shortcode to render the block in the frontend
                $shortcode = isset($attributes['content']) ? $attributes['content'] : "[itg_gift_products type=\"$layout\"]";

                // Only execute shortcode on the frontend, not in admin, AJAX, cron, etc.
                if (!is_admin() && (!function_exists('wp_doing_ajax') || !wp_doing_ajax()) && (!function_exists('wp_doing_cron') || !wp_doing_cron()) && !is_feed()) {
                    return "<div class='wp-block-wgb-wc-gift'>" . do_shortcode($shortcode) . '</div>';
                }

                // In the editor or other contexts, return nothing or a placeholder handled by JS
                return '';
            }
        ]);
    }


    /**
     * Get the free gifts preview HTML.
     * 
     * @since 11.0.0
     * @return HTML
     */
    private function get_free_gifts_preview_html()
    {

        list($block_name, $layout) = self::get_layout_from_setting('', '');

        if (!$block_name || !$layout) {
            return '';
        }

        // Ensure this code only runs in the block editor
        if (!is_admin() || !function_exists('get_current_screen') || !get_current_screen() || !get_current_screen()->is_block_editor()) {
            return '';
        }

        // Start output buffering
        ob_start();

        // Include the grid layout template
        $template_path = WGBL_FRONTEND_DIR . "blocks/" . $layout . "/" . $layout . "-template.php";

        if (file_exists($template_path)) {
            include_once $template_path;
        } else {
            // Fallback or error handling if template not found
            echo '<p>Error: Block preview template not found.</p>';
        }

        $contents = ob_get_contents();
        ob_end_clean(); // Clean the output buffer

        return $contents;
    }


    public function update_block_cart_content()
    {
        check_ajax_referer('update_block_cart_content', 'security');

        $settings = itfreegift_get_settings();
        $layout = isset($_REQUEST['type']) && is_string($_REQUEST['type'])
            ? sanitize_key(wp_unslash($_REQUEST['type']))
            : ($settings['layout'] ?? 'grid');
        if (!in_array($layout, ['carousel', 'grid', 'datatable', 'dropdown'], true)) {
            $layout = 'grid';
        }

        $context = isset($_REQUEST['context']) && $_REQUEST['context'] === 'checkout' ? 'checkout' : 'cart';
        $position_key = $context === 'checkout' ? 'checkout_position' : 'position';
        if (($settings[$position_key] ?? 'none') === 'none') {
            wp_send_json_success(['html' => '', 'disabled' => true]);
            return;
        }
        $shortcode = '[itg_gift_products type="' . $layout . '" context="' . $context . '"]';
        $html = do_shortcode($shortcode);

        wp_send_json_success(['html' => $html]);
    }

    /**
     * Update block content dynamically based on current settings
     */
    public function update_block_content($block_content, $block)
    {
        // Check if block and blockName exist and if this is our gift block
        if (isset($block['blockName']) && is_string($block['blockName']) && strpos($block['blockName'], 'wgb/wc-gift-') === 0) {
            // Get current settings
            $settings = get_option('wgb_settings', []);
            $current_layout = isset($settings['layout']) ? $settings['layout'] : '';

            if (!empty($current_layout)) {

                if (!is_admin() && (!function_exists('wp_doing_ajax') || !wp_doing_ajax()) && (!function_exists('wp_doing_cron') || !wp_doing_cron()) && !is_feed()) {
                    // Generate new content based on current layout
                    $shortcode = "[itg_gift_products type=\"$current_layout\"]";
                    $new_content = "<div class='wp-block-wgb-wc-gift'>" . do_shortcode($shortcode) . '</div>';
                    // Only update content on frontend
                    return $new_content;
                }
            }
        }

        return $block_content;
    }

    public static function get_active_rules()
    {
        $rules_data = get_option('wgb_rules', array());

        if (empty($rules_data) || !isset($rules_data['items'])) {
            return array();
        }

        // Filter only enabled rules from the items array
        return array_filter($rules_data['items'], function ($rule) {
            return isset($rule['status']) && $rule['status'] === 'enable';
        });
    }
}
