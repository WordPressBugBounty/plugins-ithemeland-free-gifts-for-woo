<?php
if (!defined('ABSPATH')) exit;
$wgbl_page_id = wc_get_page_id($wgbl_settings_context);
$wgbl_page_content = $wgbl_page_id > 0 ? (string) get_post_field('post_content', $wgbl_page_id) : '';
if ($wgbl_page_id > 0 && has_block('woocommerce/' . $wgbl_settings_context, $wgbl_page_content)
    && \ITFreeGift\frontend\blocks\WGBL_Blocks::page_has_manual_gift(true, $wgbl_page_id)) :
    $wgbl_edit_url = get_edit_post_link($wgbl_page_id, 'raw');
    $wgbl_notice_settings = itfreegift_get_settings();
    $wgbl_notice_position = $wgbl_settings_context === 'checkout' ? 'checkout_position' : 'position';
    $wgbl_notice_disabled = ($wgbl_notice_settings[$wgbl_notice_position] ?? 'none') === 'none';
?>
<div class="wgb-manual-gift-notice" role="note">
    <span class="dashicons dashicons-info-outline" aria-hidden="true"></span>
    <div class="wgb-manual-gift-notice-content">
        <div class="wgb-manual-gift-notice-heading">
        <strong><?php if ($wgbl_notice_disabled) esc_html_e('Gift display is disabled on this page', 'ithemeland-free-gifts-for-woo'); else esc_html_e('Gift placement is managed in the page editor', 'ithemeland-free-gifts-for-woo'); ?></strong>
        <?php if ($wgbl_edit_url) : ?><a href="<?php echo esc_url($wgbl_edit_url); ?>"><?php esc_html_e('Edit page', 'ithemeland-free-gifts-for-woo'); ?></a><?php endif; ?>
        </div>
        <p><?php if ($wgbl_notice_disabled) : ?>
            <?php esc_html_e('A gift block or shortcode exists, but display is set to None. Choose another position to show gifts.', 'ithemeland-free-gifts-for-woo'); ?>
        <?php else : ?>
            <?php esc_html_e('The gift block or shortcode controls placement and layout. Other settings still apply; None hides gifts on this page.', 'ithemeland-free-gifts-for-woo'); ?>
        <?php endif; ?></p>

    </div>
</div>
<?php endif; ?>
