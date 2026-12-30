<?php
defined('ABSPATH') || exit;

$wgb_widget_value = static function ($key, $default) use ($itfreegift_settings) {
    return isset($itfreegift_settings[$key]) ? $itfreegift_settings[$key] : $default;
};
$wgb_widget_enabled = $wgb_widget_value('floating_gift_widget', 'false') === 'true';
$wgb_show_floating_preview_price = $wgb_widget_value('display_price', 'no') === 'yes';
$wgb_custom_icon_id = absint($wgb_widget_value('floating_gift_widget_custom_icon_id', 0));
$wgb_custom_icon_url = $wgb_custom_icon_id ? wp_get_attachment_image_url($wgb_custom_icon_id, 'thumbnail') : '';
$wgb_widget_icon_choice = isset($itfreegift_settings['floating_gift_widget_icon']) ? (string) $itfreegift_settings['floating_gift_widget_icon'] : ($wgb_custom_icon_id ? 'custom' : 'default');
if ($wgb_widget_icon_choice !== 'default' && $wgb_widget_icon_choice !== 'custom' && (!ctype_digit($wgb_widget_icon_choice) || (int) $wgb_widget_icon_choice < 1 || (int) $wgb_widget_icon_choice > 12)) {
    $wgb_widget_icon_choice = 'default';
}
if ($wgb_widget_icon_choice === 'custom' && empty($wgb_custom_icon_url)) {
    $wgb_widget_icon_choice = 'default';
}
$wgb_floating_palette_labels = ['signature' => __('Signature', 'ithemeland-free-gifts-for-woo'), 'ocean' => __('Ocean Blue', 'ithemeland-free-gifts-for-woo'), 'emerald' => __('Emerald', 'ithemeland-free-gifts-for-woo'), 'sunset' => __('Sunset', 'ithemeland-free-gifts-for-woo'), 'midnight' => __('Midnight Gold', 'ithemeland-free-gifts-for-woo'), 'custom' => __('Custom', 'ithemeland-free-gifts-for-woo')];
$wgb_floating_was_customized = $wgb_widget_value('floating_gift_widget_appearance_customized', 'false') === 'true';
$wgb_widget_color_preset = (string) $wgb_widget_value('floating_gift_widget_color_preset', $wgb_floating_was_customized ? 'custom' : 'signature');
$wgb_panel_color_preset = (string) $wgb_widget_value('floating_gift_panel_color_preset', $wgb_floating_was_customized ? 'custom' : 'signature');
?>
<form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="POST" id="wgb-floating-widget-settings-form">
                            <?php wp_nonce_field('wgb_post_nonce'); ?>
                            <input type="hidden" name="action" value="wgb_save_settings_floating_widget">

                            <section class="wgb-floating-widget-settings-card wgb-feature-enable-card">
                                        <div class="wgb-floating-widget-card-heading">
                                            <div>
                                                <h3><?php esc_html_e('Floating Gift Widget', 'ithemeland-free-gifts-for-woo'); ?></h3>
                                                <p><?php esc_html_e('Show a floating gift selector whenever the customer has selectable gifts.', 'ithemeland-free-gifts-for-woo'); ?></p>
                                            </div>
                                            <label class="wgb-widget-switch wgb-feature-switch" for="wgb-settings-floating-gift-widget">
                                                <input type="hidden" name="settings[floating_gift_widget]" value="false">
                                                <input type="checkbox" name="settings[floating_gift_widget]" id="wgb-settings-floating-gift-widget" value="true" <?php checked($wgb_widget_enabled); ?>>
                                                <span></span>
                                            </label>
                                        </div>
                                    </section>
<div class="wgb-design-workspace wgb-design-workspace--headed wgb-floating-widget-settings-layout" <?php echo $wgb_widget_enabled ? '' : 'hidden'; ?>><?php
$wgb_editor_description = __('Customize the floating gift button and gift panel.', 'ithemeland-free-gifts-for-woo');
$wgb_editor_defaults = [];
$wgb_editor_defaults['floating_gift_typography'] = \ITFreeGift\classes\admin\catalog\Appearance_Typography::defaults();
$wgb_editor_field_prefix = 'settings';
include (WGBL_VIEWS_DIR . 'admin/') . 'appearance/editor-heading.php';
?><?php include (WGBL_VIEWS_DIR . 'admin/') . 'appearance/workspace-toolbar.php'; ?>
                                
<div class="wgb-design-controls wgb-floating-widget-settings-fields">
                                    

                                    <div class="wgb-floating-widget-dependent" <?php echo !$wgb_widget_enabled ? 'style="display:none;"' : ''; ?>>
                                        <section class="wgb-floating-widget-settings-card">
                                            <?php \ITFreeGift\classes\admin\catalog\Appearance_Typography::fields('settings[floating_gift_typography]', $itfreegift_settings['floating_gift_typography'] ?? []); ?>
                                            <details class="wgb-settings-accordion" open><summary><span class="dashicons dashicons-move" aria-hidden="true"></span><span><?php esc_html_e('Position & Size', 'ithemeland-free-gifts-for-woo'); ?></span></summary><div class="wgb-settings-accordion-body">
                                            <div class="wgb-widget-settings-grid">
                                                <label class="wgb-widget-field">
                                                    <span><?php esc_html_e('Position', 'ithemeland-free-gifts-for-woo'); ?></span>
                                                    <select name="settings[floating_gift_widget_position]" id="wgb-widget-position">
                                                        <option value="right" <?php selected($wgb_widget_value('floating_gift_widget_position', 'right'), 'right'); ?>><?php esc_html_e('Right', 'ithemeland-free-gifts-for-woo'); ?></option>
                                                        <option value="left" <?php selected($wgb_widget_value('floating_gift_widget_position', 'right'), 'left'); ?>><?php esc_html_e('Left', 'ithemeland-free-gifts-for-woo'); ?></option>
                                                    </select>
                                                </label>
                                                <?php
                                                $wgb_number_fields = [
                                                    'floating_gift_widget_size' => [__('Widget Size', 'ithemeland-free-gifts-for-woo'), 60, 36, 120],
                                                    'floating_gift_widget_icon_size' => [__('Icon Size', 'ithemeland-free-gifts-for-woo'), 30, 12, 80],
                                                    'floating_gift_widget_bottom_offset' => [__('Bottom Offset', 'ithemeland-free-gifts-for-woo'), 24, 0, 300],
                                                    'floating_gift_widget_side_offset' => [__('Side Offset', 'ithemeland-free-gifts-for-woo'), 24, 0, 300],
                                                    'floating_gift_widget_border_radius' => [__('Border Radius', 'ithemeland-free-gifts-for-woo'), 999, 0, 999],
                                                ];
                                                foreach ($wgb_number_fields as $wgb_key => $wgb_field) : ?>
                                                    <label class="wgb-widget-field">
                                                        <span><?php echo esc_html($wgb_field[0]); ?></span>
                                                        <span class="wgb-widget-unit-input"><input type="number" name="settings[<?php echo esc_attr($wgb_key); ?>]" data-preview-setting="<?php echo esc_attr($wgb_key); ?>" value="<?php echo esc_attr($wgb_widget_value($wgb_key, $wgb_field[1])); ?>" min="<?php echo esc_attr($wgb_field[2]); ?>" max="<?php echo esc_attr($wgb_field[3]); ?>" step="1"><b>px</b></span>
                                                    </label>
                                                <?php endforeach; ?>
                                            </div>
                                        </div></details></section>

                                        <section class="wgb-floating-widget-settings-card">
                                            <details class="wgb-settings-accordion" open><summary><span class="dashicons dashicons-art" aria-hidden="true"></span><span><?php esc_html_e('Widget Colors', 'ithemeland-free-gifts-for-woo'); ?></span></summary><div class="wgb-settings-accordion-body">
                                            <label class="wgb-color-preset-row wgb-palette-label"><span><?php esc_html_e('Color Palette', 'ithemeland-free-gifts-for-woo'); ?></span><?php ob_start(); ?><select class="wgb-floating-color-preset" data-palette-scope="widget" name="settings[floating_gift_widget_color_preset]"><?php foreach ($wgb_floating_palette_labels as $wgb_palette_key => $wgb_palette_label) : ?><option value="<?php echo esc_attr($wgb_palette_key); ?>" <?php selected($wgb_widget_color_preset, $wgb_palette_key); ?>><?php echo esc_html($wgb_palette_label); ?></option><?php endforeach; ?></select><?php $wgb_palette_select=ob_get_clean(); $wgb_palette_catalog=$wgb_palette_catalog ?? json_decode(file_get_contents((WGBL_VIEWS_DIR . 'admin/') . 'appearance/palette-data.json'), true); $wgb_palette_type='floating'; $wgb_palette_maps=$wgb_palette_catalog['floating-widget']['widget']; include (WGBL_VIEWS_DIR . 'admin/') . 'appearance/palette-grid.php'; ?></label>
                                            <div class="wgb-floating-color-fields wgb-floating-color-fields--widget" <?php echo $wgb_widget_color_preset !== 'custom' ? 'hidden' : ''; ?>><div class="wgb-widget-settings-grid wgb-widget-color-grid">
                                                <?php
                                                $wgb_color_fields = [
                                                    'floating_gift_widget_background_color' => [__('Gradient Start Color', 'ithemeland-free-gifts-for-woo'), '#7c3cff'],
                                                    'floating_gift_widget_background_color_2' => [__('Gradient End Color', 'ithemeland-free-gifts-for-woo'), '#5418e8'],
                                                    'floating_gift_widget_icon_color' => [__('Icon Color', 'ithemeland-free-gifts-for-woo'), '#ffffff'],
                                                    'floating_gift_widget_badge_background_color' => [__('Number Badge Background', 'ithemeland-free-gifts-for-woo'), '#f2254b'],
                                                    'floating_gift_widget_badge_text_color' => [__('Number Badge Text', 'ithemeland-free-gifts-for-woo'), '#ffffff'],
                                                    'floating_gift_widget_hover_icon_color' => [__('Hover Icon Color', 'ithemeland-free-gifts-for-woo'), '#ffffff'],
                                                    'floating_gift_widget_shadow_color' => [__('Shadow Color', 'ithemeland-free-gifts-for-woo'), '#5418e8'],
                                                ];
                                                foreach ($wgb_color_fields as $wgb_key => $wgb_field) : ?>
                                                    <label class="wgb-widget-field wgb-widget-color-field">
                                                        <span><?php echo esc_html($wgb_field[0]); ?></span>
                                                        <span><input type="color" name="settings[<?php echo esc_attr($wgb_key); ?>]" data-preview-setting="<?php echo esc_attr($wgb_key); ?>" value="<?php echo esc_attr($wgb_widget_value($wgb_key, $wgb_field[1])); ?>"><code><?php echo esc_html($wgb_widget_value($wgb_key, $wgb_field[1])); ?></code></span>
                                                    </label>
                                                <?php endforeach; ?>
                                            </div>
                                            <div class="wgb-widget-single-field">
                                                <label class="wgb-widget-field">
                                                    <span><?php esc_html_e('Gradient Angle', 'ithemeland-free-gifts-for-woo'); ?></span>
                                                    <span class="wgb-widget-unit-input"><input type="number" name="settings[floating_gift_widget_gradient_angle]" value="<?php echo esc_attr($wgb_widget_value('floating_gift_widget_gradient_angle', 145)); ?>" min="0" max="360" step="1"><b>deg</b></span>
                                                </label>
                                            </div>
                                            </div>
                                        </div></details></section>

                                        <section class="wgb-floating-widget-settings-card">
                                            <details class="wgb-settings-accordion" open><summary><span class="dashicons dashicons-format-image" aria-hidden="true"></span><span><?php esc_html_e('Icon', 'ithemeland-free-gifts-for-woo'); ?></span></summary><div class="wgb-settings-accordion-body">
                                            <div class="wgb-widget-icon-options" data-icon-base="<?php echo esc_url(WGBL_IMAGES_URL . 'gift_icons/'); ?>">
                                                <label class="wgb-widget-icon-option wgb-widget-icon-default <?php echo $wgb_widget_icon_choice === 'default' ? 'is-selected' : ''; ?>">
                                                    <input type="radio" name="settings[floating_gift_widget_icon]" value="default" <?php checked($wgb_widget_icon_choice, 'default'); ?>>
                                                    <span><svg viewBox="0 0 32 32" aria-hidden="true">
                                                            <path d="M5 13h22v15H5zM3 9h26v6H3zM15 9h2v19h-2zM16 9c-4.8 0-8-1.4-8-4 0-1.7 1.3-3 3-3 2.8 0 4.3 3.2 5 7zm0 0c4.8 0 8-1.4 8-4 0-1.7-1.3-3-3-3-2.8 0-4.3 3.2-5 7z" />
                                                        </svg></span>
                                                    <small><?php esc_html_e('Default', 'ithemeland-free-gifts-for-woo'); ?></small>
                                                </label>
                                                <?php for ($wgb_widget_icon_index = 1; $wgb_widget_icon_index <= 12; $wgb_widget_icon_index++) : ?>
                                                    <label class="wgb-widget-icon-option <?php echo $wgb_widget_icon_choice === (string) $wgb_widget_icon_index ? 'is-selected' : ''; ?>">
                                                        <input type="radio" name="settings[floating_gift_widget_icon]" value="<?php echo esc_attr($wgb_widget_icon_index); ?>" <?php checked($wgb_widget_icon_choice, (string) $wgb_widget_icon_index); ?>>
                                                        <img src="<?php echo esc_url(WGBL_IMAGES_URL . 'gift_icons/' . $wgb_widget_icon_index . '.png'); ?>" alt="">
                                                        <small><?php echo esc_html(sprintf(__('Icon %d', 'ithemeland-free-gifts-for-woo'), $wgb_widget_icon_index)); ?></small>
                                                    </label>
                                                <?php endfor; ?>
                                                <div class="wgb-widget-icon-option wgb-widget-icon-custom <?php echo $wgb_widget_icon_choice === 'custom' ? 'is-selected' : ''; ?>">
                                                    <input type="radio" name="settings[floating_gift_widget_icon]" value="custom" <?php checked($wgb_widget_icon_choice, 'custom'); ?>>
                                                    <input type="hidden" id="wgb-floating-widget-custom-icon-id" name="settings[floating_gift_widget_custom_icon_id]" value="<?php echo esc_attr($wgb_custom_icon_id); ?>">
                                                    <button type="button" id="wgb-floating-widget-upload-icon" data-media-title="<?php esc_attr_e('Select or Upload Widget Icon', 'ithemeland-free-gifts-for-woo'); ?>" data-media-button="<?php esc_attr_e('Use this icon', 'ithemeland-free-gifts-for-woo'); ?>">
                                                        <img class="wgb-widget-custom-icon-preview" src="<?php echo esc_url($wgb_custom_icon_url); ?>" alt="" <?php echo empty($wgb_custom_icon_url) ? 'hidden' : ''; ?>>
                                                        <span class="wgb-widget-upload-placeholder" <?php echo !empty($wgb_custom_icon_url) ? 'hidden' : ''; ?>><i class="dashicons dashicons-upload"></i><?php esc_html_e('Upload', 'ithemeland-free-gifts-for-woo'); ?></span>
                                                    </button>
                                                    <button type="button" id="wgb-floating-widget-remove-icon" class="<?php echo empty($wgb_custom_icon_id) ? 'is-hidden' : ''; ?>" aria-label="<?php esc_attr_e('Remove custom icon', 'ithemeland-free-gifts-for-woo'); ?>">Ã—</button>
                                                    <small><?php esc_html_e('Custom', 'ithemeland-free-gifts-for-woo'); ?></small>
                                                </div>
                                            </div>
                                            <p class="wgb-widget-help"><?php esc_html_e('Icon color applies to the default SVG icon. Prepared and uploaded image colors are preserved.', 'ithemeland-free-gifts-for-woo'); ?></p>
                                        </div></details></section>

                                        <section class="wgb-floating-widget-settings-card wgb-floating-panel-settings-card"><details class="wgb-settings-accordion" open><summary><span class="dashicons dashicons-screenoptions" aria-hidden="true"></span><span><?php esc_html_e('Gift Panel Appearance', 'ithemeland-free-gifts-for-woo'); ?></span></summary><div class="wgb-settings-accordion-body"><p><?php esc_html_e('Customize the panel that opens above the widget separately.', 'ithemeland-free-gifts-for-woo'); ?></p><label class="wgb-color-preset-row wgb-palette-label"><span><?php esc_html_e('Color Palette', 'ithemeland-free-gifts-for-woo'); ?></span><?php ob_start(); ?><select class="wgb-floating-color-preset" data-palette-scope="panel" name="settings[floating_gift_panel_color_preset]"><?php foreach ($wgb_floating_palette_labels as $wgb_palette_key => $wgb_palette_label) : ?><option value="<?php echo esc_attr($wgb_palette_key); ?>" <?php selected($wgb_panel_color_preset, $wgb_palette_key); ?>><?php echo esc_html($wgb_palette_label); ?></option><?php endforeach; ?></select><?php $wgb_palette_select=ob_get_clean(); $wgb_palette_catalog=$wgb_palette_catalog ?? json_decode(file_get_contents((WGBL_VIEWS_DIR . 'admin/') . 'appearance/palette-data.json'), true); $wgb_palette_type='panel'; $wgb_palette_maps=$wgb_palette_catalog['floating-widget']['panel']; include (WGBL_VIEWS_DIR . 'admin/') . 'appearance/palette-grid.php'; ?></label>
                                            <div class="wgb-widget-settings-grid wgb-widget-color-grid wgb-floating-color-fields wgb-floating-color-fields--panel" <?php echo $wgb_panel_color_preset !== 'custom' ? 'hidden' : ''; ?>>
                                                <?php
                                                $wgb_panel_color_fields = [
                                                    'floating_gift_panel_background_color' => [__('Panel Background', 'ithemeland-free-gifts-for-woo'), '#ffffff'],
                                                    'floating_gift_panel_title_color' => [__('Title Color', 'ithemeland-free-gifts-for-woo'), '#17141f'],
                                                    'floating_gift_panel_text_color' => [__('Secondary Text Color', 'ithemeland-free-gifts-for-woo'), '#77717f'],
                                                    'floating_gift_panel_accent_color' => [__('Price Accent Color', 'ithemeland-free-gifts-for-woo'), '#f52f73'],
                                                    'floating_gift_panel_border_color' => [__('Border Color', 'ithemeland-free-gifts-for-woo'), '#e7e6e9'],
                                                    'floating_gift_panel_separator_color' => [__('Item Separator Color', 'ithemeland-free-gifts-for-woo'), '#eeeaf2'],
                                                    'floating_gift_panel_button_background_color' => [__('Add Button Background', 'ithemeland-free-gifts-for-woo'), '#ffffff'],
                                                    'floating_gift_panel_button_text_color' => [__('Add Button Text', 'ithemeland-free-gifts-for-woo'), '#f52f73'],
                                                    'floating_gift_panel_button_border_color' => [__('Add Button Border', 'ithemeland-free-gifts-for-woo'), '#ff4b87'],
                                                    'floating_gift_panel_shadow_color' => [__('Panel Shadow Color', 'ithemeland-free-gifts-for-woo'), '#18141f'],
                                                ];
                                                foreach ($wgb_panel_color_fields as $wgb_key => $wgb_field) : ?>
                                                    <label class="wgb-widget-field wgb-widget-color-field">
                                                        <span><?php echo esc_html($wgb_field[0]); ?></span>
                                                        <span><input type="color" name="settings[<?php echo esc_attr($wgb_key); ?>]" value="<?php echo esc_attr($wgb_widget_value($wgb_key, $wgb_field[1])); ?>"><code><?php echo esc_html($wgb_widget_value($wgb_key, $wgb_field[1])); ?></code></span>
                                                    </label>
                                                <?php endforeach; ?>
                                            </div>

                                            <div class="wgb-widget-settings-grid wgb-panel-size-grid">
                                                <?php
                                                $wgb_panel_size_fields = [
                                                    'floating_gift_panel_width' => [__('Panel Width', 'ithemeland-free-gifts-for-woo'), 370, 280, 700],
                                                    'floating_gift_panel_border_width' => [__('Border Width', 'ithemeland-free-gifts-for-woo'), 1, 0, 10],
                                                    'floating_gift_panel_border_radius' => [__('Border Radius', 'ithemeland-free-gifts-for-woo'), 14, 0, 60],
                                                ];
                                                foreach ($wgb_panel_size_fields as $wgb_key => $wgb_field) : ?>
                                                    <label class="wgb-widget-field">
                                                        <span><?php echo esc_html($wgb_field[0]); ?></span>
                                                        <span class="wgb-widget-unit-input"><input type="number" name="settings[<?php echo esc_attr($wgb_key); ?>]" value="<?php echo esc_attr($wgb_widget_value($wgb_key, $wgb_field[1])); ?>" min="<?php echo esc_attr($wgb_field[2]); ?>" max="<?php echo esc_attr($wgb_field[3]); ?>" step="1"><b>px</b></span>
                                                    </label>
                                                <?php endforeach; ?>
                                            </div>

                                            <div class="wgb-widget-advanced wgb-panel-shadow-settings wgb-settings-subsection">
                                                <h4 class="wgb-settings-subsection-title"><span><?php esc_html_e('Panel Shadow', 'ithemeland-free-gifts-for-woo'); ?></span></h4><div class="wgb-settings-accordion-body">
                                                <div class="wgb-widget-settings-grid">
                                                    <?php
                                                    $wgb_panel_shadow_fields = [
                                                        'floating_gift_panel_shadow_x' => [__('Horizontal Offset', 'ithemeland-free-gifts-for-woo'), 0, -100, 100, 'px'],
                                                        'floating_gift_panel_shadow_y' => [__('Vertical Offset', 'ithemeland-free-gifts-for-woo'), 18, -100, 100, 'px'],
                                                        'floating_gift_panel_shadow_blur' => [__('Blur', 'ithemeland-free-gifts-for-woo'), 55, 0, 150, 'px'],
                                                        'floating_gift_panel_shadow_spread' => [__('Spread', 'ithemeland-free-gifts-for-woo'), 0, -50, 100, 'px'],
                                                        'floating_gift_panel_shadow_opacity' => [__('Opacity', 'ithemeland-free-gifts-for-woo'), 20, 0, 100, '%'],
                                                    ];
                                                    foreach ($wgb_panel_shadow_fields as $wgb_key => $wgb_field) : ?>
                                                        <label class="wgb-widget-field">
                                                            <span><?php echo esc_html($wgb_field[0]); ?></span>
                                                            <span class="wgb-widget-unit-input"><input type="number" name="settings[<?php echo esc_attr($wgb_key); ?>]" value="<?php echo esc_attr($wgb_widget_value($wgb_key, $wgb_field[1])); ?>" min="<?php echo esc_attr($wgb_field[2]); ?>" max="<?php echo esc_attr($wgb_field[3]); ?>" step="1"><b><?php echo esc_html($wgb_field[4]); ?></b></span>
                                                        </label>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div></div>
                                        </div></details></section>

                                        <section class="wgb-floating-widget-settings-card">
                                            <details class="wgb-widget-advanced wgb-settings-accordion" open>
                                                <summary><span class="dashicons dashicons-admin-appearance" aria-hidden="true"></span><span><?php esc_html_e('Shadow & Behavior', 'ithemeland-free-gifts-for-woo'); ?></span></summary><div class="wgb-settings-accordion-body">
                                                <div class="wgb-widget-settings-grid wgb-widget-shadow-grid">
                                                    <?php
                                                    $wgb_shadow_fields = [
                                                        'floating_gift_widget_shadow_x' => [__('Horizontal Offset', 'ithemeland-free-gifts-for-woo'), 0, -100, 100, 'px'],
                                                        'floating_gift_widget_shadow_y' => [__('Vertical Offset', 'ithemeland-free-gifts-for-woo'), 12, -100, 100, 'px'],
                                                        'floating_gift_widget_shadow_blur' => [__('Blur', 'ithemeland-free-gifts-for-woo'), 28, 0, 150, 'px'],
                                                        'floating_gift_widget_shadow_spread' => [__('Spread', 'ithemeland-free-gifts-for-woo'), 0, -50, 100, 'px'],
                                                        'floating_gift_widget_shadow_opacity' => [__('Opacity', 'ithemeland-free-gifts-for-woo'), 34, 0, 100, '%'],
                                                    ];
                                                    foreach ($wgb_shadow_fields as $wgb_key => $wgb_field) : ?>
                                                        <label class="wgb-widget-field">
                                                            <span><?php echo esc_html($wgb_field[0]); ?></span>
                                                            <span class="wgb-widget-unit-input"><input type="number" name="settings[<?php echo esc_attr($wgb_key); ?>]" data-preview-setting="<?php echo esc_attr($wgb_key); ?>" value="<?php echo esc_attr($wgb_widget_value($wgb_key, $wgb_field[1])); ?>" min="<?php echo esc_attr($wgb_field[2]); ?>" max="<?php echo esc_attr($wgb_field[3]); ?>" step="1"><b><?php echo esc_html($wgb_field[4]); ?></b></span>
                                                        </label>
                                                    <?php endforeach; ?>
                                                </div>
                                                <div class="wgb-widget-toggle-row">
                                                    <div class="wgb-checkbox-row"><label><input type="hidden" name="settings[floating_gift_widget_animation]" value="false"><input type="checkbox" name="settings[floating_gift_widget_animation]" value="true" <?php checked($wgb_widget_value('floating_gift_widget_animation', 'false'), 'true'); ?>> <?php esc_html_e('Enable attention animation', 'ithemeland-free-gifts-for-woo'); ?></label></div>
                                                    <div class="wgb-checkbox-row"><label><input type="hidden" name="settings[floating_gift_widget_hide_mobile]" value="false"><input type="checkbox" name="settings[floating_gift_widget_hide_mobile]" value="true" <?php checked($wgb_widget_value('floating_gift_widget_hide_mobile', 'false'), 'true'); ?>> <?php esc_html_e('Hide on mobile', 'ithemeland-free-gifts-for-woo'); ?></label></div>
                                                </div>
                                            </div></details>
                                        </section>
                                    </div>
                                </div>

                                
                            <aside class="wgb-design-preview wgb-floating-widget-preview-card">
                                    <div class="wgb-floating-widget-preview-heading">
                                        <h3><?php esc_html_e('Live Preview', 'ithemeland-free-gifts-for-woo'); ?></h3><span class="wgb-preview-scale-note"><?php esc_html_e('Scaled to fit', 'ithemeland-free-gifts-for-woo'); ?></span><div class="wgb-popup-preview-actions"><div class="wgb-design-canvas-tools" role="group" aria-label="Preview device"><button type="button" data-canvas-device="desktop" aria-pressed="true"><?php esc_html_e('Desktop', 'ithemeland-free-gifts-for-woo'); ?></button><button type="button" data-canvas-device="tablet" aria-pressed="false"><?php esc_html_e('Tablet', 'ithemeland-free-gifts-for-woo'); ?></button><button type="button" data-canvas-device="mobile" aria-pressed="false"><?php esc_html_e('Mobile', 'ithemeland-free-gifts-for-woo'); ?></button></div></div>
                                    </div>
                                    <?php ob_start(); ?><div class="wgb-floating-widget-preview-stage is-right">
                                        <div class="wgb-panel-preview">
                                            <div class="wgb-panel-preview-header">
                                                <div><strong><?php esc_html_e('Select Your Free Gift', 'ithemeland-free-gifts-for-woo'); ?></strong><small><?php esc_html_e('Choose a gift from the list below.', 'ithemeland-free-gifts-for-woo'); ?></small></div>
                                                <span>&times;</span>
                                            </div>
                                            <div class="wgb-panel-preview-content">
                                            <div class="wgb-panel-preview-item"><i class="wgb-panel-preview-product-image wgb-panel-preview-product-image--mug" aria-hidden="true"></i>
                                                <div><strong><?php esc_html_e('Ceramic Coffee Mug', 'ithemeland-free-gifts-for-woo'); ?></strong><?php if ($wgb_show_floating_preview_price) : ?><small><del>$15.00</del> <ins><?php esc_html_e('FREE', 'ithemeland-free-gifts-for-woo'); ?></ins></small><?php endif; ?></div><button type="button"><?php esc_html_e('Add', 'ithemeland-free-gifts-for-woo'); ?></button>
                                            </div>
                                            <div class="wgb-panel-preview-item"><i class="wgb-panel-preview-product-image wgb-panel-preview-product-image--headphones" aria-hidden="true"></i>
                                                <div><strong><?php esc_html_e('Wireless Headphones', 'ithemeland-free-gifts-for-woo'); ?></strong><?php if ($wgb_show_floating_preview_price) : ?><small><del>$12.00</del> <ins><?php esc_html_e('FREE', 'ithemeland-free-gifts-for-woo'); ?></ins></small><?php endif; ?></div><button type="button"><?php esc_html_e('Add', 'ithemeland-free-gifts-for-woo'); ?></button>
                                            </div>
                                        </div>
                                        </div>
                                        <button type="button" class="wgb-widget-preview-button" aria-label="<?php esc_attr_e('Floating gift widget preview', 'ithemeland-free-gifts-for-woo'); ?>">
                                            <span class="wgb-widget-preview-default-icon <?php echo $wgb_widget_icon_choice !== 'default' ? 'is-hidden' : ''; ?>"><svg viewBox="0 0 32 32" aria-hidden="true">
                                                    <path d="M5 13h22v15H5zM3 9h26v6H3zM15 9h2v19h-2zM16 9c-4.8 0-8-1.4-8-4 0-1.7 1.3-3 3-3 2.8 0 4.3 3.2 5 7zm0 0c4.8 0 8-1.4 8-4 0-1.7-1.3-3-3-3-2.8 0-4.3 3.2-5 7z" />
                                                </svg></span>
                                            <img class="wgb-widget-preview-library-icon <?php echo ctype_digit($wgb_widget_icon_choice) ? '' : 'is-hidden'; ?>" src="<?php echo ctype_digit($wgb_widget_icon_choice) ? esc_url(WGBL_IMAGES_URL . 'gift_icons/' . $wgb_widget_icon_choice . '.png') : ''; ?>" alt="">
                                            <img class="wgb-widget-preview-custom-icon <?php echo $wgb_widget_icon_choice === 'custom' && !empty($wgb_custom_icon_url) ? '' : 'is-hidden'; ?>" src="<?php echo esc_url($wgb_custom_icon_url); ?>" alt="">
                                            <b>2</b>
                                        </button>
                                    </div><?php $wgb_scene_stage = ob_get_clean(); $wgb_scene_kind = 'widget'; $wgb_scene_checkout = false; include (WGBL_VIEWS_DIR . 'admin/') . 'appearance/preview-scene.php'; ?>
                                    <p><?php esc_html_e('Preview only. Floating Gift Widget is available in Pro.', 'ithemeland-free-gifts-for-woo'); ?></p>
                                </aside></div>

                            <div class="wgb-floating-widget-save-bar">
                                <div class="wgb-settings-save-anchor"><button data-wgb-save data-wgb-settings-save type="submit" class="wgb-button wgb-button-blue"><?php esc_html_e('Save Changes', 'ithemeland-free-gifts-for-woo'); ?></button></div><div class="wgb-settings-save-bar" hidden></div>
                            </div>
                        </form>