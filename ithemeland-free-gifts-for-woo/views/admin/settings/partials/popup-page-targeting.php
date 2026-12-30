<?php
if (!defined('ABSPATH')) exit;
$chosen = isset($itfreegift_settings['popup_pages']) && is_array($itfreegift_settings['popup_pages']) ? $itfreegift_settings['popup_pages'] : [];
$common = ['cart'=>[__('Cart','ithemeland-free-gifts-for-woo'),'cart'], 'checkout'=>[__('Checkout','ithemeland-free-gifts-for-woo'),'money-alt'], 'shop'=>[__('Shop','ithemeland-free-gifts-for-woo'),'store'], 'product'=>[__('All products','ithemeland-free-gifts-for-woo'),'products']];
// Static outline artwork shared by selected and unselected page cards.
$wgb_page_icons = [
    'cart' => '<path d="M2 3h3l3 12h11l3-9H6M9 19h.01M18 19h.01"/><circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/>',
    'checkout' => '<rect x="3" y="5" width="18" height="14" rx="3"/><path d="M3 10h18M7 15h3"/>',
    'shop' => '<path d="M5 7h14l2 14H3L5 7Z M8 7V5a4 4 0 0 1 8 0v2"/>',
    'product' => '<path d="m12 2 9 5v10l-9 5-9-5V7l9-5Z M3 7l9 5 9-5M12 12v10M7.5 4.5l9 5"/>',
];
$pages = get_posts(['post_type'=>'page','post_status'=>'publish','posts_per_page'=>-1,'orderby'=>'title','order'=>'ASC','no_found_rows'=>true]);
$dedicated = [wc_get_page_id('cart'),wc_get_page_id('checkout'),wc_get_page_id('shop')];
?>
<section class="wgb-page-targeting" aria-labelledby="wgb-popup-pages-title">
<h3 id="wgb-popup-pages-title"><?php esc_html_e('Show popup on','ithemeland-free-gifts-for-woo'); ?></h3>
<p><?php esc_html_e('Select at least one page.','ithemeland-free-gifts-for-woo'); ?></p>
<select hidden multiple id="wgb-settings-popup-pages" name="settings[popup_pages][]" aria-describedby="wgb-popup-pages-error" data-required-message="<?php esc_attr_e('Choose at least one page to show the popup.','ithemeland-free-gifts-for-woo'); ?>">
<?php foreach ($common as $key=>$item) : ?><option value="<?php echo esc_attr($key); ?>" <?php selected(in_array($key,$chosen,true)); ?>><?php echo esc_html($item[0]); ?></option><?php endforeach; ?>
<?php foreach ($pages as $page) : if (in_array((int)$page->ID,$dedicated,true)) continue; $key='page_'.$page->ID; ?><option data-group="<?php esc_attr_e('WordPress pages','ithemeland-free-gifts-for-woo'); ?>" value="<?php echo esc_attr($key); ?>" <?php selected(in_array($key,$chosen,true)); ?>><?php echo esc_html($page->post_title ?: __('(Untitled)','ithemeland-free-gifts-for-woo')); ?></option><?php endforeach; ?>
<?php foreach (\ITFreeGift\classes\admin\catalog\PopupPageTargets::groups() as $group => $targets) : foreach ($targets as $key => $title) : ?>
<option data-group="<?php echo esc_attr($group); ?>" value="<?php echo esc_attr($key); ?>" <?php selected(in_array($key,$chosen,true)); ?>><?php echo esc_html($title); ?></option>
<?php endforeach; endforeach; ?>
</select>
<div class="wgb-page-cards"><?php foreach ($common as $key=>$item) : ?>
<label class="wgb-page-card"><input type="checkbox" data-popup-page="<?php echo esc_attr($key); ?>" <?php checked(in_array($key,$chosen,true)); ?>><svg class="wgb-page-card-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><?php echo $wgb_page_icons[$key]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG paths above. ?></svg><span><?php echo esc_html($item[0]); ?></span></label>
<?php endforeach; ?></div>
<div class="wgb-other-pages"><h4><?php esc_html_e('Other pages','ithemeland-free-gifts-for-woo'); ?></h4><div class="wgb-page-chips" data-remove-label="<?php esc_attr_e('Remove page','ithemeland-free-gifts-for-woo'); ?>"></div><button type="button" class="wgb-add-pages" aria-expanded="false" aria-controls="wgb-page-picker">+ <?php esc_html_e('Add pages','ithemeland-free-gifts-for-woo'); ?></button></div>
<div id="wgb-page-picker" class="wgb-page-picker" hidden>
<div class="wgb-page-picker-heading"><strong><?php esc_html_e('Add pages','ithemeland-free-gifts-for-woo'); ?></strong><button type="button" class="wgb-page-picker-close" aria-label="<?php esc_attr_e('Close','ithemeland-free-gifts-for-woo'); ?>">×</button></div>
<input type="search" class="wgb-page-search" aria-label="<?php esc_attr_e('Search pages and locations','ithemeland-free-gifts-for-woo'); ?>" placeholder="<?php esc_attr_e('Search pages and locations…','ithemeland-free-gifts-for-woo'); ?>">
<div class="wgb-page-results"></div><p class="wgb-page-empty" hidden><?php esc_html_e('No pages found.','ithemeland-free-gifts-for-woo'); ?></p><button type="button" class="wgb-page-apply"><?php esc_html_e('Add selected pages','ithemeland-free-gifts-for-woo'); ?></button>
</div><p id="wgb-popup-pages-error" role="alert" hidden></p>
</section>
