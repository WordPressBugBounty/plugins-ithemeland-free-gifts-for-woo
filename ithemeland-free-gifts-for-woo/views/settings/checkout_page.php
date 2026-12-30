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
                        <?php $wgbl_settings_context = 'checkout'; include WGBL_VIEWS_DIR . 'settings/manual_gift_notice.php'; ?>
                        <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="POST">
                            <?php wp_nonce_field('wgb_post_nonce'); ?>
                            <input type="hidden" name="action" value="wgb_save_settings_checkout_page">
                            <div id="wgb-settings" class="wgb-col-12"><div class="wgb-form-group"><label>Gift Template</label><select disabled><option>Classic — current Free settings</option></select><a class="wgb-button wgb-button-white" href="<?php echo esc_url(WGBL_MAIN_PAGE . '&tab=settings&sub-tab=appearance&context=checkout'); ?>">Manage Gift Templates</a><p class="wgb-description">Edit the existing layout in Templates. <span class="wgb-pro-badge">New gift templates: In Pro Version</span></p></div>
                                <div class="wgb-form-group">
                                    <label for="wgb-settings-position-in-checkout"><?php esc_html_e("Free Gifts display position", 'ithemeland-free-gifts-for-woo'); ?></label>
                                    <select name="settings[checkout_position]" id="wgb-settings-position-in-checkout">
                                        <option value="none" <?php echo (!empty($itfreegift_settings['checkout_position']) && $itfreegift_settings['checkout_position'] == 'none') ? 'selected' : '' ?>>
                                            <?php esc_html_e('None', 'ithemeland-free-gifts-for-woo'); ?>
                                        </option>
                                        <option value="before_checkout_form" <?php echo (!empty($itfreegift_settings['checkout_position']) && $itfreegift_settings['checkout_position'] == 'before_checkout_form') ? 'selected' : '' ?>>
                                            <?php esc_html_e('Before Checkout Form', 'ithemeland-free-gifts-for-woo'); ?>
                                        </option>
                                        <option value="after_checkout_billing_form" <?php echo (!empty($itfreegift_settings['checkout_position']) && $itfreegift_settings['checkout_position'] == 'after_checkout_billing_form') ? 'selected' : '' ?>>
                                            <?php esc_html_e('After Checkout Billing Form', 'ithemeland-free-gifts-for-woo'); ?>
                                        </option>
                                    </select>
                                    <p class="wgb-description"><?php esc_html_e("Where do you want to display available gift in cart page?", 'ithemeland-free-gifts-for-woo'); ?></p>
                                </div>

                                

                                <div class="wgb-form-group">
                                    <label for="wgb-settings-show-notice-checkout"><?php esc_html_e('Display Free Gifts Notice', 'ithemeland-free-gifts-for-woo'); ?> - <span style="color: #e32626;">In Pro Version</span></label>
                                    <input type="hidden" name="settings[show_notice_checkout]" value="false">
                                    <input type="checkbox" name="settings[show_notice_checkout]" id="wgb-settings-show-notice-checkout" value="true" <?php echo (!empty($itfreegift_settings['show_notice_checkout']) && $itfreegift_settings['show_notice_checkout'] == 'true') ? 'checked="checked"' : '' ?>>
                                    <p class="wgb-description"><?php esc_html_e('Display Free Gifts If were Available', 'ithemeland-free-gifts-for-woo'); ?></p>
                                </div>
                                <div id="wgb-settings-notification-show-notice-checkout-dependencies" style="display: <?php echo (!empty($itfreegift_settings['show_notice_checkout']) && $itfreegift_settings['show_notice_checkout'] == 'true') ? 'block' : 'none'; ?>;">
                                    <div class="wgb-form-group">
                                        <label><?php esc_html_e('Free Gift Notice', 'ithemeland-free-gifts-for-woo'); ?> - <span style="color: #e32626;">In Pro Version</span></label>
                                        <input type="text" placeholder="<?php esc_html_e('Based on your Current Cart Contents, you are eligible for Free Gift(s). Choose your gift', 'ithemeland-free-gifts-for-woo'); ?> [popup_link]" name="localization[notice_checkout_message]" value="<?php echo (isset($localization['itg_localization_notice_checkout_message'])) ? esc_attr($localization['itg_localization_notice_checkout_message']) : 'Based on your Current Cart Contents, you are eligible for Free Gift(s). Choose your gift' . ' ' . '[popup_link]' ?>">
                                        <p class="wgb-description-under-value">[popup_link] : Popup in notice <br /> [cart_link] : link for Redirect to the cart page</p>
                                    </div>
                                    <div class="wgb-form-group">
                                        <label><?php esc_html_e('[popup_link]|[cart_link] Shortcode Label ', 'ithemeland-free-gifts-for-woo'); ?> - <span style="color: #e32626;">In Pro Version</span></label>
                                        <input type="text" placeholder="<?php esc_html_e('Here', 'ithemeland-free-gifts-for-woo'); ?> [popup_link]" name="localization[notice_checkout_message_link_here]" value="<?php echo (isset($localization['itg_localization_notice_checkout_message_link_here'])) ? esc_attr($localization['itg_localization_notice_checkout_message_link_here']) : 'Here' ?>">
                                    </div>
                        <?php
$wgb_notice_context = 'checkout';
$wgb_notice_demo_settings = $itfreegift_settings;
$itfreegift_settings['gift_notice_appearance']['checkout']['enabled'] = 'true';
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
