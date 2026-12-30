<?php
namespace ITFreeGift\classes\admin;

defined('ABSPATH') || exit;

/** Admin-only previews. Nothing in this workspace registers storefront functionality. */
class Workspace
{
    public static function assets()
    {
        wp_enqueue_media();
        wp_enqueue_script('wgbl-interactive-preview', WGBL_JS_URL . 'admin-preview/free-preview.js', ['jquery'], WGBL_VERSION, true);
        wp_enqueue_style('wgbl-mobile-nav', WGBL_CSS_URL . 'common/mobile-navigation.css', ['wgb-main'], WGBL_VERSION);
        wp_enqueue_script('wgbl-mobile-nav', WGBL_JS_URL . 'admin-preview/mobile-navigation.js', [], WGBL_VERSION, true);
        wp_enqueue_style('wgb-admin-corners', WGBL_CSS_URL . 'common/admin-corners.css', ['wgb-main'], WGBL_VERSION);
        foreach (['appearance-workspace','cart-layout-themes','floating-widget','gift-notice-appearance','offer-templates','palette-cards','popup-layout-themes','popup-page-targeting','promotion-themes','promotion-themes-layout','shortcode-presets','shortcode-presets-adjustments','shortcode-generator'] as $name) {
            wp_enqueue_style('wgbl-preview-' . $name, WGBL_CSS_URL . 'admin-preview/' . $name . '.css', ['wgb-main'], WGBL_VERSION);
        }
        wp_enqueue_style('wgbl-workspace', WGBL_CSS_URL . 'admin-preview/free-workspace.css', ['wgb-responsive'], WGBL_VERSION . '.' . filemtime(WGBL_ASSETS_DIR . 'css/admin-preview/free-workspace.css'));
        if (isset($_GET['tab']) && $_GET['tab'] === 'settings') wp_enqueue_script('wgbl-preview-appearance-workspace', WGBL_JS_URL . 'admin-preview/appearance-workspace.js', ['jquery'], WGBL_VERSION, true);
        if (isset($_GET['sub-tab']) && $_GET['sub-tab'] === 'appearance') wp_enqueue_script('wgbl-classic-template', WGBL_JS_URL . 'admin-preview/free-classic.js', [], WGBL_VERSION, true);
        // These scripts operate on sample markup only. No Pro AJAX endpoints are registered.
        if (isset($_GET['tab'], $_GET['sub-tab']) && $_GET['tab'] === 'settings' && in_array($_GET['sub-tab'], ['appearance','floating_widget','popup','cart_page','checkout_page'], true)) {
            foreach (['widget-attention','palette-cards','appearance-workspace','cart-layout-themes','popup-layout-themes','popup-page-targeting','floating-widget','promotion-themes','gift-notice-appearance','offer-templates'] as $name) {
                wp_enqueue_script('wgbl-preview-' . $name, WGBL_JS_URL . 'admin-preview/' . $name . '.js', ['jquery'], in_array($name, ['popup-layout-themes', 'cart-layout-themes'], true) ? filemtime(WGBL_ASSETS_DIR . 'js/admin-preview/' . $name . '.js') : WGBL_VERSION, true);
            }
        }
    }

    public static function badge()
    {
        return '<span class="wgb-pro-badge">' . esc_html__('In Pro Version', 'ithemeland-free-gifts-for-woo') . '</span>';
    }

    /** Render interactive, non-submittable Pro samples. Persistence is excluded in PHP. */
    public static function locked($html)
    {
        $html = preg_replace('/\sname="([^"]*)"/', ' data-preview-name="$1"', $html);
        $html = preg_replace_callback('/<form\b[^>]*>/', static function ($match) {
            preg_match_all('/\s(?:id|class|data-preset-type)="[^"]*"/', $match[0], $attributes);
            return '<div' . implode('', $attributes[0]) . '>';
        }, $html);
        $html = str_replace('</form>', '</div>', $html);
        // Preview fields have no form names; actions that would persist data stay unavailable.
        $html = preg_replace_callback('/<(input|select|textarea|button)\b[^>]*>/i', static function ($m) {
            $tag = preg_replace('/\s(?:disabled|aria-disabled)(?:="[^"]*")?/', '', $m[0]);
            if ($m[1] === 'button' && (preg_match('/type="submit"|data-operation=|data-wgb-save|wgb-template-new/', $tag) || !preg_match('/type=/', $tag))) {
                return preg_replace('/^(<\w+)/', '$1 disabled aria-disabled="true"', $tag);
            }
            if ($m[1] !== 'button') $tag = preg_replace('/^(<\w+)/', '$1 form="wgbl-pro-preview-sandbox"', $tag);
            return $tag;
        }, $html);
        return '<section class="wgbl-pro-preview"><div class="wgbl-pro-preview-label">' . self::badge() . ' ' . esc_html__('Try all Pro settings in the live preview. Pro changes are not saved or applied to your store.', 'ithemeland-free-gifts-for-woo') . '</div>' . $html . '</section>';
    }

    public static function locked_themes($html)
    {
        $html = self::locked($html);
        $html = preg_replace('/^<section[^>]*><div class="wgbl-pro-preview-label">.*?<\/div>/s', '', $html);
        $html = preg_replace('/<\/section>$/', '', $html);
        return preg_replace('/<button disabled aria-disabled="true"(?=[^>]*class="wgb-cart-layout-card)/', '<button', $html);
    }

    public static function render($itfreegift_settings, $settings_tabs_title)
    {
        if (!current_user_can('manage_woocommerce')) return;
        $settings = $itfreegift_settings;
        $subtab = sanitize_key($_GET['sub-tab'] ?? 'appearance');
        include WGBL_VIEWS_DIR . 'layout/header.php';
        ?>
        <div id="wgb-body"><div class="wgb-tabs wgb-tabs-main"><div class="wgb-tabs-navigation"><nav class="wgb-tabs-navbar"><?php include WGBL_VIEWS_DIR . 'layout/main-navigation.php'; ?></nav></div><div class="wgb-tabs-contents" id="wgb-main-tabs-contents"><div class="wgb-tab-content-item" data-content="settings"><div class="wgb-tab-middle-content"><div class="wgb-wrap">
        <?php
        include WGBL_VIEWS_DIR . 'settings/tabs.php';
        if ($subtab === 'appearance') {
            include WGBL_VIEWS_DIR . 'admin/templates.php';
        } else {
            // Sample enablement is local to rendering; saved settings remain untouched.
            $itfreegift_settings['floating_gift_widget'] = 'true';
            $itfreegift_settings['popup_auto_load'] = 'true';
            $itfreegift_settings['layout_popup'] = 'carousel_new_1';
            ob_start(); include WGBL_VIEWS_DIR . 'admin/' . $subtab . '.php';
            echo '<div class="wgbl-standalone-preview">' . self::locked(ob_get_clean()) . '</div>';
        }
        ?>
        </div></div></div></div></div></div>
        <?php
        include WGBL_VIEWS_DIR . 'layout/footer.php';
    }

    /** The only new write path edits existing Free layout keys, never Pro presets. */
    public static function classic_keys($context)
    {
        $keys = ['layout','number_per_page','desktop_columns','tablet_columns','mobile_columns','carousel'];
        if ($context === 'checkout') return array_merge(array_map(static function ($key) { return 'checkout_' . $key; }, $keys), ['checkout_show_stock_quantity']);
        return array_merge($keys, ['enabled-qty','show_stock_quantity']);
    }

    public static function filter_classic($posted, $context)
    {
        $posted = is_array($posted) ? $posted : [];
        $values = array_intersect_key($posted, array_flip(self::classic_keys($context)));
        $prefix = $context === 'checkout' ? 'checkout_' : '';
        if (isset($values[$prefix . 'layout']) && !in_array($values[$prefix . 'layout'], ['grid','carousel','datatable','dropdown'], true)) unset($values[$prefix . 'layout']);
        if (isset($values[$prefix . 'carousel'])) {
            $values[$prefix . 'carousel'] = is_array($values[$prefix . 'carousel']) ? array_intersect_key($values[$prefix . 'carousel'], array_flip(['loop','dots','nav','rtl','speed','mobile','tablet','desktop'])) : [];
        }
        foreach ($values as $key => $value) {
            if ($key === $prefix . 'carousel') {
                foreach ($value as $property => $entry) {
                    $valid = is_scalar($entry) && (in_array($property, ['loop','dots','nav','rtl'], true) ? in_array($entry, ['true','false'], true) : ctype_digit((string) $entry));
                    if (!$valid) unset($values[$key][$property]);
                }
            } elseif (!is_scalar($value)) {
                unset($values[$key]);
            } elseif (strpos($key, 'columns') !== false && !preg_match('/^wgb-col-(?:(?:md|sm)-)?(?:1|2|3|4|6|12)$/', (string) $value)) {
                unset($values[$key]);
            } elseif (strpos($key, 'number_per_page') !== false && (!ctype_digit((string) $value) || (int) $value < 1)) {
                unset($values[$key]);
            } elseif (in_array($key, ['enabled-qty','show_stock_quantity','checkout_show_stock_quantity'], true) && !in_array($value, ['true','false'], true)) {
                unset($values[$key]);
            }
        }
        return \ITFreeGift\classes\helpers\Sanitizer::array($values);
    }

    public static function save_classic()
    {
        if (!current_user_can('manage_woocommerce')) wp_die('403 Forbidden', '', ['response' => 403]);
        check_admin_referer('wgbl_classic_template');
        $context = isset($_POST['context']) && $_POST['context'] === 'checkout' ? 'checkout' : 'cart';
        $posted = isset($_POST['settings']) ? wp_unslash($_POST['settings']) : [];
        $values = self::filter_classic($posted, $context);
        $repository = \ITFreeGift\classes\repositories\Setting::get_instance();
        // Preserve unposted carousel properties too, including values from older releases.
        $old = $repository->get();
        $key = $context === 'checkout' ? 'checkout_carousel' : 'carousel';
        if (isset($values[$key])) $values[$key] = array_merge((array) ($old[$key] ?? []), $values[$key]);
        $repository->update_general_settings($values);
        wp_safe_redirect(add_query_arg(['tab'=>'settings','sub-tab'=>'appearance','context'=>$context,'saved'=>'1'], WGBL_MAIN_PAGE));
        exit;
    }
}
