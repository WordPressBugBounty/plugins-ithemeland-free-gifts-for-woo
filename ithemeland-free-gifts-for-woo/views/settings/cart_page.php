<?php
if (!defined('ABSPATH')) exit; // Exit if accessed directly 
?>

<?php include WGBL_VIEWS_DIR . "layout/header.php"; ?>
<div id="wgb-body">
    <div class="wgb-tabs wgb-tabs-main">
        <div class="wgb-tabs-navigation">
            <nav class="wgb-tabs-navbar">
                <?php include WGBL_VIEWS_DIR . 'layout/main-navigation.php'; ?>
            </nav>
        </div>
        <div class="wgb-tabs-contents" id="wgb-main-tabs-contents">
            <div class="wgb-tab-content-item" data-content="settings">
                <div class="wgb-tab-middle-content">
                    <div class="wgb-wrap">
                        <?php
                        if (!empty($flush_message) && is_array($flush_message)) {
                            include WGBL_VIEWS_DIR . "alerts/flush_message.php";
                        }

                        include_once WGBL_VIEWS_DIR . "settings/tabs.php";
                        ?>
                        <?php $wgbl_settings_context = 'cart'; include WGBL_VIEWS_DIR . 'settings/manual_gift_notice.php'; ?>
                        <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="POST">
                            <?php wp_nonce_field('wgb_post_nonce'); ?>
                            <input type="hidden" name="action" value="wgb_save_settings_cart_page">
                            <div id="wgb-settings" class="wgb-col-12"><div class="wgb-form-group"><label>Gift Template</label><select disabled><option>Classic — current Free settings</option></select><a class="wgb-button wgb-button-white" href="<?php echo esc_url(WGBL_MAIN_PAGE . '&tab=settings&sub-tab=appearance&context=cart'); ?>">Manage Gift Templates</a><p class="wgb-description">Edit the existing layout in Templates. <span class="wgb-pro-badge">New gift templates: In Pro Version</span></p></div>
                                <div class="wgb-form-group">
                                    <label for="wgb-settings-position-in-cart"><?php esc_html_e("Free Gifts display position", 'ithemeland-free-gifts-for-woo'); ?></label>
                                    <select name="settings[position]" id="wgb-settings-position-in-cart">
                                        <option value="none" <?php echo (!empty($itfreegift_settings['position']) && $itfreegift_settings['position'] == 'none') ? 'selected' : '' ?>>
                                            <?php esc_html_e('None', 'ithemeland-free-gifts-for-woo'); ?>
                                        </option>
                                        <option value="beside_coupon" <?php echo (!empty($itfreegift_settings['position']) && $itfreegift_settings['position'] == 'beside_coupon') ? 'selected' : '' ?>>
                                            <?php esc_html_e('Beside of Coupon Button', 'ithemeland-free-gifts-for-woo'); ?>
                                        </option>
                                        <option value="bottom_cart" <?php echo (!empty($itfreegift_settings['position']) && $itfreegift_settings['position'] == 'bottom_cart') ? 'selected' : '' ?>>
                                            <?php esc_html_e('After The Cart', 'ithemeland-free-gifts-for-woo'); ?>
                                        </option>
                                        <!--<option value="above_cart" <?php echo (!empty($itfreegift_settings['position']) && $itfreegift_settings['position'] == 'above_cart') ? 'selected' : '' ?>>
                                            <?php esc_html_e('Before The Cart', 'ithemeland-free-gifts-for-woo'); ?>
                                        </option>-->
                                        <!--
                                        <option value="popup" <?php echo (!empty($itfreegift_settings['position']) && $itfreegift_settings['position'] == 'popup') ? 'selected' : '' ?>>
                                            <?php esc_html_e('Popup in The Cart/Checkout Page ', 'ithemeland-free-gifts-for-woo'); ?>
                                        </option>
                                        -->
                                    </select>
                                    <p class="wgb-description"><?php esc_html_e("Where do you want to display available gift in cart page?", 'ithemeland-free-gifts-for-woo'); ?></p>
                                </div>
                                
                                                                

                                
                                

                                <hr style="width: 100%; float: left; margin: 18px 0;">

                                <div class="wgb-form-group">
                                    <label for="wgb-settings-show-notice-cart"><?php esc_html_e('Display Free Gifts Notice', 'ithemeland-free-gifts-for-woo'); ?> - <span style="color: #e32626;">In Pro Version</span></label>
                                    <input type="hidden" name="settings[show_notice_cart]" value="false">
                                    <input type="checkbox" name="settings[show_notice_cart]" id="wgb-settings-show-notice-cart" value="true" <?php echo (!empty($itfreegift_settings['show_notice_cart']) && $itfreegift_settings['show_notice_cart'] == 'true') ? 'checked="checked"' : '' ?>>
                                    <p class="wgb-description"><?php esc_html_e('Display Free Gifts If were Available', 'ithemeland-free-gifts-for-woo'); ?></p>
                                </div>
                                <div id="wgb-settings-notification-show-notice-cart-dependencies" style="display: <?php echo (!empty($itfreegift_settings['show_notice_cart']) && $itfreegift_settings['show_notice_cart'] == 'true') ? 'block' : 'none'; ?>;">
                                    <div class="wgb-form-group">
                                        <label><?php esc_html_e('Free Gift Notice', 'ithemeland-free-gifts-for-woo'); ?> - <span style="color: #e32626;">In Pro Version</span></label>
                                        <input type="text" placeholder="<?php esc_html_e('Based on your Current Cart Contents, you are eligible for Free Gift(s). Choose your gift', 'ithemeland-free-gifts-for-woo'); ?> [popup_link]" name="localization[notice_cart_message]" value="<?php echo (isset($localization['itg_localization_notice_cart_message'])) ? esc_attr($localization['itg_localization_notice_cart_message']) : 'Based on your Current Cart Contents, you are eligible for Free Gift(s). Choose your gift' . ' ' . '[popup_link]' ?>">
                                        <p class="wgb-description-under-value">[popup_link] : Popup in notice <br /> [cart_link] : link for Redirect to the cart page</p>
                                    </div>
                                    <div class="wgb-form-group">
                                        <label><?php esc_html_e('[popup_link]|[cart_link] Shortcode Label ', 'ithemeland-free-gifts-for-woo'); ?> - <span style="color: #e32626;">In Pro Version</span></label>
                                        <input type="text" placeholder="<?php esc_html_e('Here', 'ithemeland-free-gifts-for-woo'); ?> [popup_link]" name="localization[notice_cart_message_link_here]" value="<?php echo (isset($localization['itg_localization_notice_cart_message_link_here'])) ? esc_attr($localization['itg_localization_notice_cart_message_link_here']) : 'Here' ?>">
                                    </div>
                        <?php
$wgb_notice_context = 'cart';
$wgb_notice_demo_settings = $itfreegift_settings;
$itfreegift_settings['gift_notice_appearance']['cart']['enabled'] = 'true';
ob_start(); include WGBL_VIEWS_DIR . 'admin/settings/partials/gift_notice_appearance.php';
echo \ITFreeGift\classes\admin\Workspace::locked_themes(ob_get_clean());
$itfreegift_settings = $wgb_notice_demo_settings;
?>
                                </div>
                            </div>
<div class="wgb-col-12"><div class="wgb-settings-save-anchor"><button data-wgb-save data-wgb-settings-save type="submit" class="wgb-button wgb-button-blue wgb-float-left wgb-mt10"><?php esc_html_e("Save Changes", 'ithemeland-free-gifts-for-woo'); ?></button></div><div class="wgb-settings-save-bar" hidden></div></div></form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include_once  WGBL_VIEWS_DIR . "layout/footer.php"; ?>
