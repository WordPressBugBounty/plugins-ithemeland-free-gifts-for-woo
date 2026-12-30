<?php
defined('ABSPATH') || exit;

$wgb_layout_registry = \ITFreeGift\classes\admin\catalog\Gift_Layout_Registry::all();
$wgb_custom_layouts = \ITFreeGift\classes\admin\catalog\Gift_Layout_Registry::customizable_slugs();
$wgb_layout_context = isset($wgb_layout_context) && in_array($wgb_layout_context, ['cart', 'checkout', 'shortcode'], true) ? $wgb_layout_context : 'cart';
$wgb_layout_setting_key = $wgb_layout_context === 'checkout' ? 'checkout_layout' : 'layout';
$wgb_current_layout = $itfreegift_settings[$wgb_layout_setting_key] ?? 'carousel';
$wgb_context_appearance = $itfreegift_settings['gift_layout_appearance'][$wgb_layout_context] ?? [];
$wgb_context_label = $wgb_layout_context === 'checkout' ? __('Checkout', 'ithemeland-free-gifts-for-woo') : ($wgb_layout_context === 'shortcode' ? __('Shortcode', 'ithemeland-free-gifts-for-woo') : __('Cart', 'ithemeland-free-gifts-for-woo'));
$wgb_show_preview_price = isset($wgb_show_preview_price)
    ? (bool) $wgb_show_preview_price
    : (($itfreegift_settings['display_price'] ?? 'no') === 'yes');
$wgb_preview_gifts = [
    [__('Ceramic Coffee Mug', 'ithemeland-free-gifts-for-woo'), 20, 1],
    [__('Wireless Headphones', 'ithemeland-free-gifts-for-woo'), 65, 2],
    [__('Leather Wallet', 'ithemeland-free-gifts-for-woo'), 35, 3],
    [__('Glass Water Bottle', 'ithemeland-free-gifts-for-woo'), 24, 4],
    [__('Blue Cotton T-Shirt', 'ithemeland-free-gifts-for-woo'), 30, 5],
    [__('Travel Backpack', 'ithemeland-free-gifts-for-woo'), 75, 6],
];
$wgb_color_palette_labels = ['signature' => __('Signature', 'ithemeland-free-gifts-for-woo'), 'ocean' => __('Ocean Blue', 'ithemeland-free-gifts-for-woo'), 'emerald' => __('Emerald', 'ithemeland-free-gifts-for-woo'), 'sunset' => __('Sunset', 'ithemeland-free-gifts-for-woo'), 'midnight' => __('Midnight Gold', 'ithemeland-free-gifts-for-woo'), 'custom' => __('Custom', 'ithemeland-free-gifts-for-woo')];
?>
<div class="wgb-cart-layout-themes wgb-<?php echo esc_attr($wgb_layout_context); ?>-layout-themes" data-layout-context="<?php echo esc_attr($wgb_layout_context); ?>" data-current-layout="<?php echo esc_attr($wgb_current_layout); ?>" data-icon-base="<?php echo esc_url(WGBL_IMAGES_URL . 'gift_icons/'); ?>">
    <div class="wgb-cart-layout-group">
        <div class="wgb-cart-layout-group__heading"><strong><?php esc_html_e('Classic themes', 'ithemeland-free-gifts-for-woo'); ?></strong></div>
        <div class="wgb-cart-layout-cards">
            <?php foreach ((!empty($wgbl_offer_dropdown) ? ['grid', 'carousel', 'datatable', 'dropdown'] : ['grid', 'carousel', 'datatable']) as $wgb_layout_slug) : ?>
                <button type="button" class="wgb-cart-layout-card is-legacy <?php echo $wgb_current_layout === $wgb_layout_slug ? 'is-selected' : ''; ?>" data-layout="<?php echo esc_attr($wgb_layout_slug); ?>">
                    <span class="wgb-layout-miniature wgb-layout-miniature--<?php echo esc_attr($wgb_layout_slug); ?>"><i></i><i></i><i></i></span>
                    <b><?php echo esc_html($wgb_layout_registry[$wgb_layout_slug]['label']); ?></b><small><?php esc_html_e('Classic', 'ithemeland-free-gifts-for-woo'); ?></small>
                </button>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="wgb-cart-layout-group wgb-cart-layout-group--new">
        <div class="wgb-cart-layout-group__heading"><strong><?php esc_html_e('New customizable themes', 'ithemeland-free-gifts-for-woo'); ?> <?php echo self::badge(); ?></strong><span><?php esc_html_e('Independent appearance settings', 'ithemeland-free-gifts-for-woo'); ?></span></div>
        <div class="wgb-cart-layout-cards">
            <?php foreach ($wgb_custom_layouts as $wgb_layout_slug) : ?>
                <button type="button" class="wgb-cart-layout-card <?php echo $wgb_current_layout === $wgb_layout_slug ? 'is-selected' : ''; ?>" data-layout="<?php echo esc_attr($wgb_layout_slug); ?>">
                    <span class="wgb-layout-miniature wgb-layout-miniature--<?php echo esc_attr($wgb_layout_slug); ?>"><i></i><i></i><i></i></span>
                    <b><?php echo esc_html($wgb_layout_registry[$wgb_layout_slug]['label']); ?></b><small><?php esc_html_e('Customizable', 'ithemeland-free-gifts-for-woo'); ?></small>
                </button>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="wgb-cart-layout-appearance" <?php echo !in_array($wgb_current_layout, $wgb_custom_layouts, true) ? 'hidden' : ''; ?>>
        <div class="wgb-cart-layout-appearance__title wgb-appearance-heading"><div><h3><?php esc_html_e('Theme Appearance', 'ithemeland-free-gifts-for-woo'); ?></h3><p><?php printf(esc_html__('These settings apply only to the selected new %s theme.', 'ithemeland-free-gifts-for-woo'), esc_html($wgb_context_label)); ?></p></div><button type="button" class="wgb-button wgb-button-white wgb-layout-reset"><?php esc_html_e('Reset theme defaults', 'ithemeland-free-gifts-for-woo'); ?></button></div>
        <?php foreach ($wgb_custom_layouts as $wgb_layout_slug) :
            $wgb_defaults = \ITFreeGift\classes\admin\catalog\Gift_Layout_Registry::defaults($wgb_layout_slug);
            $wgb_supported_fields = \ITFreeGift\classes\admin\catalog\Gift_Layout_Registry::supported_appearance_fields($wgb_layout_slug);
            $wgb_values = array_merge($wgb_defaults, isset($wgb_context_appearance[$wgb_layout_slug]) && is_array($wgb_context_appearance[$wgb_layout_slug]) ? $wgb_context_appearance[$wgb_layout_slug] : []);
            if (!empty($wgb_context_appearance[$wgb_layout_slug]) && !array_key_exists('color_preset', $wgb_context_appearance[$wgb_layout_slug])) $wgb_values['color_preset'] = 'custom';
            if (!isset($wgb_context_appearance[$wgb_layout_slug]) || !is_array($wgb_context_appearance[$wgb_layout_slug]) || !array_key_exists('heading_icon_background', $wgb_context_appearance[$wgb_layout_slug])) {
                $wgb_values['heading_icon_background'] = $wgb_values['free_background_color'];
            }
            $wgb_field_prefix = isset($wgb_layout_field_prefix_base) ? $wgb_layout_field_prefix_base . '[' . $wgb_layout_slug . ']' : 'settings[gift_layout_appearance][' . $wgb_layout_context . '][' . $wgb_layout_slug . ']';
            ?>
            <div class="wgb-design-workspace wgb-cart-theme-settings" data-theme-settings="<?php echo esc_attr($wgb_layout_slug); ?>" data-defaults="<?php echo esc_attr(wp_json_encode($wgb_defaults)); ?>" <?php echo $wgb_current_layout !== $wgb_layout_slug ? 'hidden' : ''; ?>><?php include (WGBL_VIEWS_DIR . 'admin/') . 'appearance/workspace-toolbar.php'; ?>
                <div class="wgb-design-controls wgb-cart-theme-controls">
<?php \ITFreeGift\classes\admin\catalog\Appearance_Typography::fields($wgb_field_prefix, $wgb_values); ?>
                    <?php if (in_array('heading_text', $wgb_supported_fields, true)) : ?>
                        <?php
                        $wgb_heading_icon = (string) ($wgb_values['heading_icon'] ?? 'none');
                        $wgb_heading_custom_icon_id = absint($wgb_values['heading_custom_icon_id'] ?? 0);
                        $wgb_heading_custom_icon_url = $wgb_heading_custom_icon_id ? wp_get_attachment_image_url($wgb_heading_custom_icon_id, 'thumbnail') : '';
                        $wgb_heading_icon_html = \ITFreeGift\classes\admin\catalog\Gift_Layout_Registry::heading_icon_html($wgb_values);
                        ?>
                        <section class="wgb-layout-heading-content"><details class="wgb-settings-accordion" open><summary><span class="dashicons dashicons-editor-alignleft" aria-hidden="true"></span><span><?php esc_html_e('Content', 'ithemeland-free-gifts-for-woo'); ?></span></summary><div class="wgb-settings-accordion-body"><div class="wgb-cart-theme-grid wgb-cart-theme-grid--content"><div class="wgb-layout-heading-fields"><label><span><?php esc_html_e('Heading Text', 'ithemeland-free-gifts-for-woo'); ?></span><input type="text" name="<?php echo esc_attr($wgb_field_prefix . '[heading_text]'); ?>" value="<?php echo esc_attr($wgb_values['heading_text']); ?>" placeholder="<?php esc_attr_e('Choose your free gift', 'ithemeland-free-gifts-for-woo'); ?>"><small><?php esc_html_e('Leave empty to hide the heading.', 'ithemeland-free-gifts-for-woo'); ?></small></label><label><span><?php esc_html_e('Icon Background', 'ithemeland-free-gifts-for-woo'); ?></span><span class="wgb-cart-color"><input type="color" name="<?php echo esc_attr($wgb_field_prefix . '[heading_icon_background]'); ?>" value="<?php echo esc_attr($wgb_values['heading_icon_background']); ?>"><code><?php echo esc_html($wgb_values['heading_icon_background']); ?></code></span></label></div><div class="wgb-layout-heading-icon-picker"><span><?php esc_html_e('Heading Icon', 'ithemeland-free-gifts-for-woo'); ?></span><div class="wgb-layout-heading-icon-options">
                            <label class="wgb-layout-heading-icon-option <?php echo $wgb_heading_icon === 'none' ? 'is-selected' : ''; ?>"><input type="radio" name="<?php echo esc_attr($wgb_field_prefix . '[heading_icon]'); ?>" value="none" <?php checked($wgb_heading_icon, 'none'); ?>><b aria-hidden="true">×</b><small><?php esc_html_e('None', 'ithemeland-free-gifts-for-woo'); ?></small></label>
                            <label class="wgb-layout-heading-icon-option <?php echo $wgb_heading_icon === 'default' ? 'is-selected' : ''; ?>"><input type="radio" name="<?php echo esc_attr($wgb_field_prefix . '[heading_icon]'); ?>" value="default" <?php checked($wgb_heading_icon, 'default'); ?>><b aria-hidden="true">🎁</b><small><?php esc_html_e('Default', 'ithemeland-free-gifts-for-woo'); ?></small></label>
                            <?php for ($wgb_heading_icon_index = 1; $wgb_heading_icon_index <= 12; $wgb_heading_icon_index++) : ?><label class="wgb-layout-heading-icon-option <?php echo $wgb_heading_icon === (string) $wgb_heading_icon_index ? 'is-selected' : ''; ?>"><input type="radio" name="<?php echo esc_attr($wgb_field_prefix . '[heading_icon]'); ?>" value="<?php echo esc_attr($wgb_heading_icon_index); ?>" <?php checked($wgb_heading_icon, (string) $wgb_heading_icon_index); ?>><img src="<?php echo esc_url(WGBL_IMAGES_URL . 'gift_icons/' . $wgb_heading_icon_index . '.png'); ?>" alt=""><small><?php echo esc_html((string) $wgb_heading_icon_index); ?></small></label><?php endfor; ?>
                            <div class="wgb-layout-heading-icon-option wgb-layout-heading-icon-custom <?php echo $wgb_heading_icon === 'custom' ? 'is-selected' : ''; ?>"><input type="radio" class="wgb-layout-heading-custom-icon-radio" name="<?php echo esc_attr($wgb_field_prefix . '[heading_icon]'); ?>" value="custom" <?php checked($wgb_heading_icon, 'custom'); ?>><input type="hidden" class="wgb-layout-heading-custom-icon-id" name="<?php echo esc_attr($wgb_field_prefix . '[heading_custom_icon_id]'); ?>" value="<?php echo esc_attr($wgb_heading_custom_icon_id); ?>"><button type="button" class="wgb-layout-heading-upload-icon" data-media-title="<?php esc_attr_e('Select or Upload Heading Icon', 'ithemeland-free-gifts-for-woo'); ?>" data-media-button="<?php esc_attr_e('Use this icon', 'ithemeland-free-gifts-for-woo'); ?>"><img class="wgb-layout-heading-custom-icon-preview" src="<?php echo esc_url($wgb_heading_custom_icon_url); ?>" alt="" <?php echo empty($wgb_heading_custom_icon_url) ? 'hidden' : ''; ?>><span class="wgb-layout-heading-upload-placeholder" <?php echo !empty($wgb_heading_custom_icon_url) ? 'hidden' : ''; ?>><i class="dashicons dashicons-upload"></i></span></button><button type="button" class="wgb-layout-heading-remove-icon" <?php echo empty($wgb_heading_custom_icon_url) ? 'hidden' : ''; ?> aria-label="<?php esc_attr_e('Remove custom icon', 'ithemeland-free-gifts-for-woo'); ?>">×</button><small><?php esc_html_e('Upload', 'ithemeland-free-gifts-for-woo'); ?></small></div>
                        </div></div></div></div></details></section>
                    <?php endif; ?>
                    <section><details class="wgb-settings-accordion" open><summary><span class="dashicons dashicons-art" aria-hidden="true"></span><span><?php esc_html_e('Colors', 'ithemeland-free-gifts-for-woo'); ?></span></summary><div class="wgb-settings-accordion-body">
                    <label class="wgb-color-preset-row wgb-palette-label"><span><?php esc_html_e('Color Palette', 'ithemeland-free-gifts-for-woo'); ?></span><?php ob_start(); ?><select class="wgb-gift-color-preset" name="<?php echo esc_attr($wgb_field_prefix . '[color_preset]'); ?>"><?php foreach ($wgb_color_palette_labels as $wgb_palette_key => $wgb_palette_label) : ?><option value="<?php echo esc_attr($wgb_palette_key); ?>" <?php selected($wgb_values['color_preset'], $wgb_palette_key); ?>><?php echo esc_html($wgb_palette_label); ?></option><?php endforeach; ?></select><?php $wgb_palette_select=ob_get_clean(); $wgb_palette_catalog=$wgb_palette_catalog ?? json_decode(file_get_contents((WGBL_VIEWS_DIR . 'admin/') . 'appearance/palette-data.json'), true); $wgb_palette_type=($wgb_layout_slug === 'gift-table' ? 'table' : ($wgb_layout_slug === 'horizontal-gift-selector' ? 'horizontal' : 'gift')); $wgb_palette_maps=array_merge(['signature'=>$wgb_defaults], $wgb_palette_catalog['cart-layout-themes']); include (WGBL_VIEWS_DIR . 'admin/') . 'appearance/palette-grid.php'; ?></label>
                    <div class="wgb-cart-theme-grid wgb-cart-theme-grid--colors wgb-color-fields" <?php echo $wgb_values['color_preset'] !== 'custom' ? 'hidden' : ''; ?>>
                        <?php
                        $wgb_colors = [
                            'container_background' => __('Container Background', 'ithemeland-free-gifts-for-woo'), 'item_background' => __('Item Background', 'ithemeland-free-gifts-for-woo'),
                            'text_color' => __('Title Color', 'ithemeland-free-gifts-for-woo'), 'muted_color' => __('Secondary Text', 'ithemeland-free-gifts-for-woo'),
                            'accent_color' => __('Accent Color', 'ithemeland-free-gifts-for-woo'), 'free_text_color' => __('FREE Text', 'ithemeland-free-gifts-for-woo'),
                            'free_background_color' => __('FREE Background', 'ithemeland-free-gifts-for-woo'), 'border_color' => __('Border Color', 'ithemeland-free-gifts-for-woo'),
                            'button_background' => __('Button Background', 'ithemeland-free-gifts-for-woo'), 'button_text_color' => __('Button Text', 'ithemeland-free-gifts-for-woo'),
                            'button_border_color' => __('Button Border', 'ithemeland-free-gifts-for-woo'), 'shadow_color' => __('Shadow Color', 'ithemeland-free-gifts-for-woo'),
                            'disabled_background' => __('Disabled Background', 'ithemeland-free-gifts-for-woo'), 'disabled_text_color' => __('Disabled Text', 'ithemeland-free-gifts-for-woo'),
                        ];
                        foreach ($wgb_colors as $wgb_key => $wgb_label) :
                            if (!in_array($wgb_key, $wgb_supported_fields, true)) continue; ?>
                            <label><span><?php echo esc_html($wgb_label); ?></span><span class="wgb-cart-color"><input type="color" name="<?php echo esc_attr($wgb_field_prefix . '[' . $wgb_key . ']'); ?>" value="<?php echo esc_attr($wgb_values[$wgb_key]); ?>"><code><?php echo esc_html($wgb_values[$wgb_key]); ?></code></span></label>
                        <?php endforeach; ?>
                    </div></div></details></section>
                    <section><details class="wgb-settings-accordion" open><summary><span class="dashicons dashicons-editor-expand" aria-hidden="true"></span><span><?php esc_html_e('Sizing & Spacing', 'ithemeland-free-gifts-for-woo'); ?></span></summary><div class="wgb-settings-accordion-body"><div class="wgb-cart-theme-grid">
                        <?php
                        $wgb_numbers = [
                            'container_radius' => [__('Container Radius', 'ithemeland-free-gifts-for-woo'), 0, 60, 'px'], 'item_radius' => [__('Item Radius', 'ithemeland-free-gifts-for-woo'), 0, 60, 'px'],
                            'image_radius' => [__('Image Radius', 'ithemeland-free-gifts-for-woo'), 0, 60, 'px'], 'item_gap' => [__('Item Gap', 'ithemeland-free-gifts-for-woo'), 0, 80, 'px'],
                            'item_padding' => [__('Item Padding', 'ithemeland-free-gifts-for-woo'), 0, 80, 'px'], 'shadow_opacity' => [__('Shadow Opacity', 'ithemeland-free-gifts-for-woo'), 0, 100, '%'],
                            'heading_size' => [__('Heading Size', 'ithemeland-free-gifts-for-woo'), 12, 60, 'px'], 'title_size' => [__('Product Title Size', 'ithemeland-free-gifts-for-woo'), 10, 40, 'px'],
                            'price_size' => [__('Price Size', 'ithemeland-free-gifts-for-woo'), 10, 40, 'px'],
                        ];
                        foreach ($wgb_numbers as $wgb_key => $wgb_field) :
                            if (!in_array($wgb_key, $wgb_supported_fields, true)) continue; ?>
                            <label><span><?php echo esc_html($wgb_field[0]); ?></span><span class="wgb-cart-unit"><input type="number" name="<?php echo esc_attr($wgb_field_prefix . '[' . $wgb_key . ']'); ?>" value="<?php echo esc_attr($wgb_values[$wgb_key]); ?>" min="<?php echo esc_attr($wgb_field[1]); ?>" max="<?php echo esc_attr($wgb_field[2]); ?>"><b><?php echo esc_html($wgb_field[3]); ?></b></span></label>
                        <?php endforeach; ?>
                    </div></div></details></section>
                    <section><details class="wgb-settings-accordion" open><summary><span class="dashicons dashicons-admin-settings" aria-hidden="true"></span><span><?php esc_html_e('Responsive & Behavior', 'ithemeland-free-gifts-for-woo'); ?></span></summary><div class="wgb-settings-accordion-body"><div class="wgb-cart-theme-grid">
                        <?php foreach (['desktop_columns' => [__('Desktop Columns', 'ithemeland-free-gifts-for-woo'), 1, 6], 'tablet_columns' => [__('Tablet Columns', 'ithemeland-free-gifts-for-woo'), 1, 4], 'mobile_columns' => [__('Mobile Columns', 'ithemeland-free-gifts-for-woo'), 1, 2]] as $wgb_key => $wgb_field) :
                            if (!in_array($wgb_key, $wgb_supported_fields, true)) continue; ?>
                            <label><span><?php echo esc_html($wgb_field[0]); ?></span><input type="number" name="<?php echo esc_attr($wgb_field_prefix . '[' . $wgb_key . ']'); ?>" value="<?php echo esc_attr($wgb_values[$wgb_key]); ?>" min="<?php echo esc_attr($wgb_field[1]); ?>" max="<?php echo esc_attr($wgb_field[2]); ?>"></label>
                        <?php endforeach; ?>
                        <?php if (in_array('button_style', $wgb_supported_fields, true)) : ?><label><span><?php esc_html_e('Button Style', 'ithemeland-free-gifts-for-woo'); ?></span><select name="<?php echo esc_attr($wgb_field_prefix . '[button_style]'); ?>"><option value="filled" <?php selected($wgb_values['button_style'], 'filled'); ?>><?php esc_html_e('Filled', 'ithemeland-free-gifts-for-woo'); ?></option><option value="outline" <?php selected($wgb_values['button_style'], 'outline'); ?>><?php esc_html_e('Outline', 'ithemeland-free-gifts-for-woo'); ?></option></select></label><?php endif; ?>
                        <?php if (in_array('hover_effect', $wgb_supported_fields, true)) : ?><label><span><?php esc_html_e('Hover Effect', 'ithemeland-free-gifts-for-woo'); ?></span><select name="<?php echo esc_attr($wgb_field_prefix . '[hover_effect]'); ?>"><option value="none" <?php selected($wgb_values['hover_effect'], 'none'); ?>><?php esc_html_e('None', 'ithemeland-free-gifts-for-woo'); ?></option><option value="lift" <?php selected($wgb_values['hover_effect'], 'lift'); ?>><?php esc_html_e('Lift', 'ithemeland-free-gifts-for-woo'); ?></option><option value="shadow" <?php selected($wgb_values['hover_effect'], 'shadow'); ?>><?php esc_html_e('Shadow', 'ithemeland-free-gifts-for-woo'); ?></option></select></label><?php endif; ?>
                        <?php if (in_array('show_description', $wgb_supported_fields, true)) : ?><div class="wgb-checkbox-row"><label class="wgb-cart-theme-checkbox"><input type="hidden" name="<?php echo esc_attr($wgb_field_prefix . '[show_description]'); ?>" value="false"><input type="checkbox" name="<?php echo esc_attr($wgb_field_prefix . '[show_description]'); ?>" value="true" <?php checked($wgb_values['show_description'], 'true'); ?>><span><?php esc_html_e('Show product description', 'ithemeland-free-gifts-for-woo'); ?></span></label></div><?php endif; ?>
                    </div></div></details></section>
                </div>
                
            <aside class="wgb-design-preview wgb-cart-theme-preview" data-preview-layout="<?php echo esc_attr($wgb_layout_slug); ?>">
                    <div class="wgb-cart-theme-preview__top"><strong><?php esc_html_e('Live Preview', 'ithemeland-free-gifts-for-woo'); ?></strong><span class="wgb-preview-scale-note"><?php esc_html_e('Scaled to fit', 'ithemeland-free-gifts-for-woo'); ?></span><div class="wgb-preview-devices"><button type="button" class="is-active" data-preview-device="desktop"><?php esc_html_e('Desktop', 'ithemeland-free-gifts-for-woo'); ?></button><button type="button" data-preview-device="tablet"><?php esc_html_e('Tablet', 'ithemeland-free-gifts-for-woo'); ?></button><button type="button" data-preview-device="mobile"><?php esc_html_e('Mobile', 'ithemeland-free-gifts-for-woo'); ?></button></div><span><?php echo esc_html($wgb_layout_registry[$wgb_layout_slug]['label']); ?></span></div>
                    <?php ob_start(); ?><div class="wgb-cart-theme-preview__stage" data-preview-device="desktop">
                        <div class="wgb-preview-heading"><span class="wgb-preview-heading__icon" aria-hidden="true" <?php echo $wgb_heading_icon_html === '' ? 'hidden' : ''; ?>><?php echo wp_kses_post($wgb_heading_icon_html); ?></span><strong class="wgb-preview-heading__text"><?php echo esc_html($wgb_values['heading_text']); ?></strong></div>
                        <div class="wgb-preview-items">
                            <?php foreach ($wgb_preview_gifts as $wgb_preview_index => $wgb_preview_gift) : ?>
                                <article class="<?php echo $wgb_preview_index === 1 ? 'wgb-preview-item--disabled' : ''; ?>">
                                    <i class="wgb-preview-product-image wgb-preview-product-image--<?php echo esc_attr($wgb_preview_gift[2]); ?>" aria-hidden="true"></i>
                                    <div><b><?php echo esc_html($wgb_preview_gift[0]); ?></b><p class="wgb-preview-description"><?php esc_html_e('A short gift description is shown here.', 'ithemeland-free-gifts-for-woo'); ?></p><?php if ($wgb_show_preview_price) : ?><small><del>$<?php echo esc_html($wgb_preview_gift[1]); ?></del> <ins>FREE</ins></small><?php endif; ?></div>
                                    <button type="button" <?php disabled($wgb_preview_index, 1); ?>><?php $wgb_preview_index === 1 ? esc_html_e('Unavailable', 'ithemeland-free-gifts-for-woo') : esc_html_e('Add Gift', 'ithemeland-free-gifts-for-woo'); ?></button>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    </div><?php $wgb_scene_stage = ob_get_clean(); $wgb_scene_kind = 'gift'; $wgb_scene_checkout = false; include (WGBL_VIEWS_DIR . 'admin/') . 'appearance/preview-scene.php'; ?>
                </aside></div>
        <?php endforeach; ?>
    </div>
</div>
