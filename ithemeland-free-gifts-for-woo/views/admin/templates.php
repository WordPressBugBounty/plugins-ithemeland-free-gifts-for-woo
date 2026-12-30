<?php defined('ABSPATH') || exit;
$type = sanitize_key($_GET['template-type'] ?? 'gift');
if (!in_array($type, ['gift','promotion','offer'], true)) $type = 'gift';
$context = ($_GET['context'] ?? 'cart') === 'checkout' ? 'checkout' : 'cart';
$url = WGBL_MAIN_PAGE . '&tab=settings&sub-tab=appearance';
$wgbl_prefix = $context === 'checkout' ? 'checkout_' : '';
$mode = sanitize_key($_GET['preview'] ?? ($itfreegift_settings[$wgbl_prefix.'layout'] ?? 'carousel'));
if ($mode === 'classic') $mode = $itfreegift_settings[$wgbl_prefix.'layout'] ?? 'carousel';
$layouts = \ITFreeGift\classes\admin\catalog\Gift_Layout_Registry::all();
if (!isset($layouts[$mode]) && $mode !== 'dropdown') $mode = 'carousel';
$wgbl_offer_dropdown = ($itfreegift_settings['position'] ?? '') === 'beside_coupon' || $mode === 'dropdown';
$wgbl_classic_editable = $type === 'gift';
$wgb_shortcode_subtab = $type;
$wgb_is_new_preset = false;
$defaults = ['enabled-qty'=>'false','show_stock_quantity'=>'false','number_per_page'=>4,'desktop_columns'=>'wgb-col-md-3','tablet_columns'=>'wgb-col-sm-6','mobile_columns'=>'wgb-col-12','carousel'=>['loop'=>'false','dots'=>'false','nav'=>'true','rtl'=>'false','speed'=>5000,'mobile'=>1,'tablet'=>3,'desktop'=>5]];
foreach ($defaults as $key=>$value) $defaults[$key] = $itfreegift_settings[$wgbl_prefix.$key] ?? $value;
$defaults['carousel'] = array_merge(['loop'=>'false','dots'=>'false','nav'=>'true','rtl'=>'false','speed'=>5000,'mobile'=>1,'tablet'=>3,'desktop'=>5],$defaults['carousel']);
$defaults['button_colors'] = \ITFreeGift\classes\admin\catalog\ShortcodePreset::button_color_defaults();
foreach ($defaults['button_colors'] as $key=>$value) $defaults['button_colors'][$key] = $itfreegift_settings['add_gift_'.$key] ?? $value;
$wgb_shortcode_presets = $type === 'gift' ? ['cart'=>['id'=>'classic-cart','slug'=>'classic-cart','name'=>'Cart Gift','usage'=>['Cart Page']], 'checkout'=>['id'=>'classic-checkout','slug'=>'classic-checkout','name'=>'Checkout Gift','usage'=>['Checkout Page']]] : ['cart'=>['id'=>'preview-'.$type,'slug'=>'preview-'.$type,'name'=>$type === 'promotion' ? 'Promotion Design' : 'Display Offer Design','usage'=>[]]];
$wgb_selected_preset_slug = $type === 'gift' ? $context : 'cart';
$wgb_selected_preset = $wgb_shortcode_presets[$wgb_selected_preset_slug];
$wgb_selected_preset['settings'] = $defaults;
$wgb_selected_preset['layout'] = $mode;
if ($type === 'promotion') {
 $display = sanitize_key($_GET['display'] ?? 'notice');
 $types = \ITFreeGift\classes\admin\catalog\Promotion_Theme_Registry::display_types();
 if (!isset($types[$display])) $display = 'notice';
 $themes = \ITFreeGift\classes\admin\catalog\Promotion_Theme_Registry::customizable_slugs_for_type($display);
 $theme = sanitize_key($_GET['theme'] ?? ($themes[0] ?? 'minimal'));
 if ($theme !== 'classic' && !in_array($theme,$themes,true)) $theme = $themes[0];
 $wgb_selected_preset['promotion'] = ['promotion_layout'=>$display,'themes'=>[$display=>$theme]];
}
if ($type === 'offer') $wgb_selected_preset['offer_bar'] = \ITFreeGift\classes\admin\catalog\ShortcodePreset::offer_defaults();
?>
<div class="wgb-shortcode-presets-page wgbl-templates-page" data-promotion-display="<?php echo esc_attr($display ?? 'notice'); ?>" data-template-url="<?php echo esc_url($url.'&context='.$context); ?>">
<div class="wgb-setting-page-titles wgb-mobile-template-nav"><ul>
<?php foreach (['gift'=>'Gift','promotion'=>'Promotion','offer'=>'Display Offer'] as $key=>$label): ?><li><a class="<?php echo $type === $key ? 'active' : ''; ?>" href="<?php echo esc_url($url.'&template-type='.$key); ?>"><?php echo esc_html($label); ?></a></li><?php endforeach; ?>
</ul></div>
<?php if (!empty($_GET['saved'])): ?><div class="notice notice-success inline"><p><?php esc_html_e('Your changes have been successfully saved.', 'ithemeland-free-gifts-for-woo'); ?></p></div><?php endif; ?>
<?php include WGBL_VIEWS_DIR . 'admin/appearance/' . ($type === 'gift' ? 'gift-presets.php' : ($type === 'promotion' ? 'promotion-presets.php' : 'offer-presets.php')); ?>
</div>
