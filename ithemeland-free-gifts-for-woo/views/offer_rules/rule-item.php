<?php

use ITFreeGift\classes\repositories\Product;

if (!defined('ABSPATH')) exit; // Exit if accessed directly 

$itfreegift_rule_id = (isset($itfreegift_rule_id)) ? $itfreegift_rule_id : 0;
$itfreegift_rule_item['type'] = (!empty($itfreegift_rule_item['type'])) ? $itfreegift_rule_item['type'] : 'offer_bar';
?>

<div class="wgb-offer-rule-item <?php echo (!empty($itfreegift_rule_item['status']) && $itfreegift_rule_item['status'] == 'disable') ? 'wgb-offer-rule-disable' : 'wgb-offer-rule-enable'; ?>" data-id="<?php echo esc_attr($itfreegift_rule_id); ?>">
    <input type="hidden" name="rule[<?php echo esc_attr($itfreegift_rule_id); ?>][uid]" value="<?php echo esc_attr($itfreegift_rule_item['uid']); ?>">
    <div class="wgb-offer-rule-header">
        <div class="wgb-float-left">
            <button type="button" class="wgb-offer-rule-sortable-btn wgb-button-tr" data-id="sort"><i class="dashicons dashicons-menu"></i></button>
            <h3 class="wgb-offer-rule-title"><?php echo esc_html($itfreegift_rule_item['rule_name']); ?></h3>
            <div class="wgb-offer-rule-header-details">
                <h4 class="wgb-offer-rule-type-name"><?php echo (!empty($rule_types) && !empty($rule_types[$itfreegift_rule_item['type']])) ? esc_html($rule_types[$itfreegift_rule_item['type']]) : 'Unknown Type'; ?></h4>
                <h4 class="wgb-offer-rule-id">ID: <?php echo esc_html($itfreegift_rule_item['uid']); ?> </h4>
            </div>
        </div>
        <div class="wgb-float-right"><select class="wgb-mr5 wgb-offer-rule-item-status" form="wgbl-pro-preview-sandbox" aria-label="Display Offer status"><option>Enable</option><option>Disable</option></select>
            <button type="button" class="wgb-offer-rule-duplicate wgb-button-tr" data-id="duplicate"><i class="dashicons dashicons-admin-page"></i></button>
            <button type="button" class="wgb-offer-rule-delete wgb-button-tr" data-id="delete"><i class="dashicons dashicons-no-alt"></i></button>
        </div>
    </div>
    <div class="wgb-offer-rule-body">
        <div class="wgb-col-6" style="display: none;">
            <div class="wgb-form-group">
                <label><?php esc_html_e('Type', 'ithemeland-free-gifts-for-woo'); ?></label>
                <select name="rule[<?php echo esc_attr($itfreegift_rule_id); ?>][type]" class="wgb-offer-rule-type">
                    <option value="offer_bar" <?php echo ($itfreegift_rule_item['type'] == 'offer_bar') ? 'selected' : ''; ?>><?php esc_html_e('Offer in single', 'ithemeland-free-gifts-for-woo'); ?></option>
                </select>
            </div>
        </div>
        <div class="type-dependencies"><section class="wgb-offer-appearance-card wgb-editor-details"><header class="wgb-offer-appearance-header"><h3><?php esc_html_e('Offer Details', 'ithemeland-free-gifts-for-woo'); ?></h3></header><div class="wgb-editor-details-grid"><div class="wgb-col-6" data-type="rule_name">
                <div class="wgb-form-group">
                    <label><?php esc_html_e('Offer name', 'ithemeland-free-gifts-for-woo'); ?></label>
                    <input type="text" name="rule[<?php echo esc_attr($itfreegift_rule_id); ?>][rule_name]" value="<?php echo esc_attr($itfreegift_rule_item['rule_name']); ?>" placeholder="Offer name ..." class="wgb-offer-rule-name" required>
                </div>
            </div><div class="wgb-col-3">
                <div class="wgb-form-group">
                    <label><?php esc_html_e('Choose where to show the notice offer', 'ithemeland-free-gifts-for-woo'); ?></label>
                    <select name="rule[<?php echo esc_attr($itfreegift_rule_id); ?>][offer_bar][position]" style="width: 100%;">
                        <option value="woo_before_add_to_cart_form" <?php echo (!empty($itfreegift_rule_item['offer_bar']['position']) && $itfreegift_rule_item['offer_bar']['position'] == 'woo_before_add_to_cart_form') ? 'selected' : ''; ?>><?php esc_html_e('Woocommerce Before Add To Cart Form', 'ithemeland-free-gifts-for-woo'); ?></option>
                        <option value="woo_after_add_to_cart_form" <?php echo (!empty($itfreegift_rule_item['offer_bar']['position']) && $itfreegift_rule_item['offer_bar']['position'] == 'woo_after_add_to_cart_form') ? 'selected' : ''; ?>><?php esc_html_e('Woocommerce After Add To Cart Form', 'ithemeland-free-gifts-for-woo'); ?></option>
                        <option value="woo_product_meta_end" <?php echo (!empty($itfreegift_rule_item['offer_bar']['position']) && $itfreegift_rule_item['offer_bar']['position'] == 'woo_product_meta_end') ? 'selected' : ''; ?>><?php esc_html_e('Woocommerce Product Meta End', 'ithemeland-free-gifts-for-woo'); ?></option>
                        <option value="woo_product_meta_start" <?php echo (!empty($itfreegift_rule_item['offer_bar']['position']) && $itfreegift_rule_item['offer_bar']['position'] == 'woo_product_meta_start') ? 'selected' : ''; ?>><?php esc_html_e('Woocommerce Product Meta Start', 'ithemeland-free-gifts-for-woo'); ?></option>
                        <option value="woo_after_single_product" <?php echo (!empty($itfreegift_rule_item['offer_bar']['position']) && $itfreegift_rule_item['offer_bar']['position'] == 'woo_after_single_product') ? 'selected' : ''; ?>><?php esc_html_e('Woocommerce After Single Product', 'ithemeland-free-gifts-for-woo'); ?></option>
                        <option value="woo_before_single_product" <?php echo (!empty($itfreegift_rule_item['offer_bar']['position']) && $itfreegift_rule_item['offer_bar']['position'] == 'woo_before_single_product') ? 'selected' : ''; ?>><?php esc_html_e('Woocommerce Before Single Product', 'ithemeland-free-gifts-for-woo'); ?></option>
                        <option value="woo_after_single_product_summary" <?php echo (!empty($itfreegift_rule_item['offer_bar']['position']) && $itfreegift_rule_item['offer_bar']['position'] == 'woo_after_single_product_summary') ? 'selected' : ''; ?>><?php esc_html_e('Woocommerce After Single Product Summary', 'ithemeland-free-gifts-for-woo'); ?></option>
                        <option value="woo_before_single_product_summary" <?php echo (!empty($itfreegift_rule_item['offer_bar']['position']) && $itfreegift_rule_item['offer_bar']['position'] == 'woo_before_single_product_summary') ? 'selected' : ''; ?>><?php esc_html_e('Woocommerce Before Single Product Summary', 'ithemeland-free-gifts-for-woo'); ?></option>
                    </select>
                </div>
            </div><div class="wgb-col-6 wgb-offer-template-field">
                <div class="wgb-form-group">
<label><?php esc_html_e('Appearance Template', 'ithemeland-free-gifts-for-woo'); ?></label>
<div class="wgb-offer-template-controls"><select form="wgbl-pro-preview-sandbox" aria-label="Appearance Template"><option>Display Offer Design</option></select><a class="wgb-button wgb-button-white" href="<?php echo esc_url(WGBL_MAIN_PAGE . '&tab=settings&sub-tab=appearance&template-type=offer'); ?>">Manage Templates</a></div>

                </div>
            </div><div class="wgb-col-12">
                <div class="wgb-form-group">
                    <label><?php esc_html_e('Message', 'ithemeland-free-gifts-for-woo'); ?></label>
                    <textarea name="rule[<?php echo esc_attr($itfreegift_rule_id); ?>][offer_bar][message]" class="wgb-input" <?php echo ($itfreegift_rule_item['type'] != 'offer_bar') ? 'disabled' : ''; ?> style="width: 100%; height: 100px;" placeholder="<?php esc_attr_e('Message ...', 'ithemeland-free-gifts-for-woo'); ?>"><?php echo !empty($itfreegift_rule_item['offer_bar']['message']) ? esc_textarea($itfreegift_rule_item['offer_bar']['message']) : ''; ?></textarea>
                    <p class="description"><?php esc_html_e('e.g. Buy $100 and Get this product as Free Gift', 'ithemeland-free-gifts-for-woo'); ?></p>
                </div>
            </div></div></section><div class="wgb-col-12" data-type="get">
                <section class="wgb-offer-rule-section wgb-offer-appearance-card wgb-offer-structured-section">
                    <header class="wgb-offer-appearance-header">
                        <h3><?php esc_html_e('Display For', 'ithemeland-free-gifts-for-woo'); ?></h3>
                    </header>
                    <div class="wgb-offer-rule-section-content wgb-offer-appearance-content">
                        <div class="wgb-col-12">
                            <div class="wgb-form-group">
                                <label><?php esc_html_e('Products', 'ithemeland-free-gifts-for-woo'); ?></label>
                                <select name="rule[<?php echo esc_attr($itfreegift_rule_id); ?>][include_products][]" class="wgb-select2-products-variations wgb-select2-option-values" data-option-name="products" data-type="select2" multiple data-placeholder="<?php esc_html_e('Select ...', 'ithemeland-free-gifts-for-woo'); ?>">
                                    <?php
                                    if (!empty($itfreegift_rule_item['include_products']) && is_array($itfreegift_rule_item['include_products'])) :
                                        foreach ($itfreegift_rule_item['include_products'] as $itfreegift_product_id) :
                                            $itfreegift_product_title = Product::get_product_label_for_rule_fields(intval($itfreegift_product_id));
                                            if (!empty($itfreegift_product_title)) :
                                    ?>
                                                <option value="<?php echo esc_attr($itfreegift_product_id); ?>" selected><?php echo esc_html($itfreegift_product_title) ?></option>
                                    <?php
                                            endif;
                                        endforeach;
                                    endif;
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="wgb-col-12">
                            <div class="wgb-form-group">
                                <label><?php esc_html_e('Category/Tag/Taxonomy', 'ithemeland-free-gifts-for-woo'); ?></label>
                                <select name="rule[<?php echo esc_attr($itfreegift_rule_id); ?>][include_taxonomy][]" class="wgb-select2-taxonomies wgb-select2-option-values" data-option-name="taxonomies" multiple data-type="select2" data-placeholder="<?php esc_html_e('Select ...', 'ithemeland-free-gifts-for-woo'); ?>">
                                    <?php
                                    if (!empty($itfreegift_rule_item['include_taxonomy']) && is_array($itfreegift_rule_item['include_taxonomy'])) :
                                        foreach ($itfreegift_rule_item['include_taxonomy'] as $itfreegift_taxonomy_id) :
                                            if (!empty($option_values['taxonomies'][$itfreegift_taxonomy_id])) :
                                    ?>
                                                <option value="<?php echo esc_attr($itfreegift_taxonomy_id); ?>" selected><?php echo esc_html($option_values['taxonomies'][$itfreegift_taxonomy_id]) ?></option>
                                    <?php
                                            endif;
                                        endforeach;
                                    endif;
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </section>
            </div><div class="wgb-col-12" data-type="conditions">
                <section class="wgb-offer-rule-section wgb-offer-appearance-card wgb-offer-structured-section">
                    <header class="wgb-offer-appearance-header">
                        <h3><?php esc_html_e('Conditions', 'ithemeland-free-gifts-for-woo'); ?></h3>
                    <button type="button" class="wgb-float-right wgb-button wgb-button-white-green wgb-add-condition"><?php esc_html_e('Add Condition', 'ithemeland-free-gifts-for-woo'); ?></button></header>
                    <div class="wgb-offer-rule-section-content wgb-offer-appearance-content">
                        <div class="wgb-condition-items">
                            <?php
                            if (!empty($itfreegift_rule_item['condition'])) :
                                $itfreegift_condition_id = 0;
                                foreach ($itfreegift_rule_item['condition'] as $itfreegift_condition_item) :
                                    include WGBL_VIEWS_DIR . 'offer_rules/conditions/row.php';
                                    $itfreegift_condition_id++;
                                endforeach;
                            endif;
                            ?>
                        </div><div class="wgb-editor-empty"><?php esc_html_e('No additional conditions. The offer will use the selected products and taxonomies.', 'ithemeland-free-gifts-for-woo'); ?></div>
                        
                    </div>
                </section>
            </div><?php ob_start(); include WGBL_VIEWS_DIR . 'offer_rules/badge-editor.php'; echo \ITFreeGift\classes\admin\Workspace::locked_themes(ob_get_clean()); ?>
<?php foreach (['bg_color'=>'#e2e2e2','text_color'=>'#000000','text_align'=>'left'] as $wgbl_legacy_key=>$wgbl_legacy_default): ?>
<input type="hidden" name="rule[<?php echo esc_attr($itfreegift_rule_id); ?>][offer_bar][<?php echo esc_attr($wgbl_legacy_key); ?>]" value="<?php echo esc_attr($itfreegift_rule_item['offer_bar'][$wgbl_legacy_key] ?? $wgbl_legacy_default); ?>">
<?php endforeach; ?>
        </div>
    </div>
</div>
