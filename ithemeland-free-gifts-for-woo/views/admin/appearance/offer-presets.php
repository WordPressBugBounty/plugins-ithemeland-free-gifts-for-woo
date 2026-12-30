<?php defined('ABSPATH') || exit;
$wgb_preset = $wgb_selected_preset ?: ['name'=>__('New Display Offer Template','ithemeland-free-gifts-for-woo'),'slug'=>'','offer_bar'=>\ITFreeGift\classes\admin\catalog\ShortcodePreset::offer_defaults()];
$itfreegift_rule_id = 'template';
$itfreegift_rule_item = ['type'=>'offer_bar','offer_bar'=>$wgb_preset['offer_bar']];
?>
<div class="wgb-preset-workspace">
<?php include (WGBL_VIEWS_DIR . 'admin/') . 'appearance/preset-sidebar.php'; ?>
<?php ob_start(); ?><form id="wgb-template-editor-offer" class="wgb-preset-editor" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" data-preset-type="offer">
<input type="hidden" name="action" value="wgb_save_shortcode_preset"><input type="hidden" name="preset_type" value="offer"><input type="hidden" name="preset_operation" value="save"><input type="hidden" name="original_id" value="<?php echo esc_attr($wgb_preset['id'] ?? ''); ?>"><?php wp_nonce_field('wgb_post_nonce'); ?>
<header class="wgb-preset-editor__header"><div><h2><?php esc_html_e('Display Offer Template','ithemeland-free-gifts-for-woo'); ?></h2><p><?php esc_html_e('Reusable appearance for Display Offer rules.','ithemeland-free-gifts-for-woo'); ?></p></div></header>
<?php $wgb_meta_type='offer'; include (WGBL_VIEWS_DIR . 'admin/') . 'appearance/template-meta.php'; ?>


<div class="wgb-design-workspace wgb-design-workspace--headed wgb-offer-template-editor wgb-form-group"><?php
$wgb_editor_description = __('These settings apply only to the selected Display Offer template.', 'ithemeland-free-gifts-for-woo');
$wgb_editor_defaults = \ITFreeGift\classes\admin\catalog\ShortcodePreset::offer_defaults();
$wgb_editor_field_prefix = 'preset[offer_bar]';
include (WGBL_VIEWS_DIR . 'admin/') . 'appearance/editor-heading.php';
?><?php include (WGBL_VIEWS_DIR . 'admin/') . 'appearance/workspace-toolbar.php'; ?><div class="wgb-design-controls" tabindex="0" role="region" aria-label="Appearance settings">

<?php include (WGBL_VIEWS_DIR . 'admin/') . 'appearance/offer-fields.php'; ?>
</div><section class="wgb-design-preview wgb-preset-card wgb-offer-live-preview"><div class="wgb-preview-title-group"><h3><?php esc_html_e('Live Preview','ithemeland-free-gifts-for-woo'); ?></h3><span class="wgb-preview-scale-note"><?php esc_html_e('Scaled to fit', 'ithemeland-free-gifts-for-woo'); ?></span><div class="wgb-popup-preview-actions"><div class="wgb-design-canvas-tools" role="group" aria-label="<?php esc_attr_e('Preview device', 'ithemeland-free-gifts-for-woo'); ?>"><button type="button" data-canvas-device="desktop" aria-pressed="true"><?php esc_html_e('Desktop', 'ithemeland-free-gifts-for-woo'); ?></button><button type="button" data-canvas-device="tablet" aria-pressed="false"><?php esc_html_e('Tablet', 'ithemeland-free-gifts-for-woo'); ?></button><button type="button" data-canvas-device="mobile" aria-pressed="false"><?php esc_html_e('Mobile', 'ithemeland-free-gifts-for-woo'); ?></button></div></div></div>
<?php ob_start(); ?><div data-preview-message="<?php esc_attr_e('Buy $100 and Get this product as Free Gift','ithemeland-free-gifts-for-woo'); ?>" class="wgb-offer-preview-stage" data-icons-url="<?php echo esc_url(WGBL_IMAGES_URL . 'gift_icons/'); ?>"><div class="wgb-offer-preview-bar"><div class="wgb-offer-preview-content"><img alt=""><span></span></div></div></div><?php $wgb_scene_stage = ob_get_clean(); $wgb_scene_kind = 'offer'; $wgb_scene_checkout = false; include (WGBL_VIEWS_DIR . 'admin/') . 'appearance/preview-scene.php'; ?></section></div>
</form><?php echo self::locked(ob_get_clean()); ?></div>