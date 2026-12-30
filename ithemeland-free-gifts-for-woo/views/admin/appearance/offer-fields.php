<?php defined('ABSPATH') || exit; ?>
                    <section class="wgb-offer-appearance-card">

                        <div class="wgb-offer-appearance-content">
                            <details class="wgb-settings-accordion" open><summary><span class="dashicons dashicons-art" aria-hidden="true"></span><span><?php esc_html_e('Colors & Layout', 'ithemeland-free-gifts-for-woo'); ?></span></summary><div class="wgb-settings-accordion-body"><div class="wgb-component-palette-field"><label><?php esc_html_e('Color Palette','ithemeland-free-gifts-for-woo'); ?></label><?php $wgb_component_palette=$itfreegift_rule_item['offer_bar']['color_preset'] ?? 'custom'; ?><?php ob_start(); ?><select class="wgb-component-color-preset" data-component="offer" name="preset[offer_bar][color_preset]"><?php foreach (['signature'=>'Signature','ocean'=>'Ocean Blue','emerald'=>'Emerald','sunset'=>'Sunset','midnight'=>'Midnight Gold','custom'=>'Custom'] as $wgb_palette_value=>$wgb_palette_name): ?><option value="<?php echo esc_attr($wgb_palette_value); ?>" <?php selected($wgb_component_palette, $wgb_palette_value); ?>><?php echo esc_html__($wgb_palette_name, 'ithemeland-free-gifts-for-woo'); ?></option><?php endforeach; ?></select><?php $wgb_palette_select=ob_get_clean(); $wgb_palette_catalog=$wgb_palette_catalog ?? json_decode(file_get_contents((WGBL_VIEWS_DIR . 'admin/') . 'appearance/palette-data.json'), true); $wgb_palette_type='offer'; $wgb_palette_maps=$wgb_palette_catalog['component']; include (WGBL_VIEWS_DIR . 'admin/') . 'appearance/palette-grid.php'; ?></div>
                            <div class="wgb-offer-appearance-primary-grid">
                                <div class="wgb-offer-appearance-field">
                                    <label><?php esc_html_e('Background Color', 'ithemeland-free-gifts-for-woo'); ?></label>
                                    <input type="color" name="preset[offer_bar][bg_color]" <?php echo ($itfreegift_rule_item['type'] != 'offer_bar') ? 'disabled' : ''; ?> class="wgb-input wgb-offer-color-input" value="<?php echo !empty($itfreegift_rule_item['offer_bar']['bg_color']) ? esc_attr($itfreegift_rule_item['offer_bar']['bg_color']) : '#e2e2e2'; ?>">
                                </div>

                                <div class="wgb-offer-appearance-field">
                                    <label><?php esc_html_e('Text Color', 'ithemeland-free-gifts-for-woo'); ?></label>
                                    <input type="color" name="preset[offer_bar][text_color]" <?php echo ($itfreegift_rule_item['type'] != 'offer_bar') ? 'disabled' : ''; ?> class="wgb-input wgb-offer-color-input" value="<?php echo !empty($itfreegift_rule_item['offer_bar']['text_color']) ? esc_attr($itfreegift_rule_item['offer_bar']['text_color']) : '#000000'; ?>">
                                </div>

                                <div class="wgb-offer-appearance-field">
                                    <label><?php esc_html_e('Width', 'ithemeland-free-gifts-for-woo'); ?></label>
                                    <div class="wgb-offer-input-with-unit">
                                        <input type="number" name="preset[offer_bar][width]" <?php echo ($itfreegift_rule_item['type'] != 'offer_bar') ? 'disabled' : ''; ?> class="wgb-input" value="<?php echo isset($itfreegift_rule_item['offer_bar']['width']) ? esc_attr($itfreegift_rule_item['offer_bar']['width']) : '100'; ?>">
                                        <span>%</span>
                                    </div>
                                </div>

                                <div class="wgb-offer-appearance-field">
                                    <label><?php esc_html_e('Border Radius', 'ithemeland-free-gifts-for-woo'); ?></label>
                                    <div class="wgb-offer-input-with-unit">
                                        <input type="number" name="preset[offer_bar][border_radius]" <?php echo ($itfreegift_rule_item['type'] != 'offer_bar') ? 'disabled' : ''; ?> class="wgb-input" value="<?php echo isset($itfreegift_rule_item['offer_bar']['border_radius']) ? esc_attr($itfreegift_rule_item['offer_bar']['border_radius']) : '0'; ?>">
                                        <span>px</span>
                                    </div>
                                </div>

                                <div class="wgb-offer-appearance-field">
                                    <label><?php esc_html_e('Icon Size', 'ithemeland-free-gifts-for-woo'); ?></label>
                                    <div class="wgb-offer-input-with-unit">
                                        <input type="number" name="preset[offer_bar][icon_size]" <?php echo ($itfreegift_rule_item['type'] != 'offer_bar') ? 'disabled' : ''; ?> class="wgb-input" value="<?php echo isset($itfreegift_rule_item['offer_bar']['icon_size']) ? esc_attr($itfreegift_rule_item['offer_bar']['icon_size']) : '60'; ?>">
                                        <span>px</span>
                                    </div>
                                </div>
                                <div class="wgb-offer-appearance-field wgb-offer-position-field">
                                    <label><?php esc_html_e('Icon Position', 'ithemeland-free-gifts-for-woo'); ?></label>
                                    <select name="preset[offer_bar][icon_position]" <?php echo ($itfreegift_rule_item['type'] != 'offer_bar') ? 'disabled' : ''; ?>>
                                        <option value=""><?php esc_html_e('Select', 'ithemeland-free-gifts-for-woo'); ?></option>
                                        <option value="left" <?php echo (!empty($itfreegift_rule_item['offer_bar']['icon_position']) && $itfreegift_rule_item['offer_bar']['icon_position'] == 'left') ? 'selected' : ''; ?>><?php esc_html_e('Left', 'ithemeland-free-gifts-for-woo'); ?></option>
                                        <option value="right" <?php echo (!empty($itfreegift_rule_item['offer_bar']['icon_position']) && $itfreegift_rule_item['offer_bar']['icon_position'] == 'right') ? 'selected' : ''; ?>><?php esc_html_e('Right', 'ithemeland-free-gifts-for-woo'); ?></option>
                                    </select>
                                </div>
                            </div>

                            </div></details><details class="wgb-settings-accordion" open><summary><span class="dashicons dashicons-editor-expand" aria-hidden="true"></span><span><?php esc_html_e('Spacing & Alignment', 'ithemeland-free-gifts-for-woo'); ?></span></summary><div class="wgb-settings-accordion-body"><div class="wgb-offer-appearance-secondary-grid">
                                <fieldset class="wgb-offer-spacing-group">
                                    <div class="wgb-settings-subsection"><h4 class="wgb-settings-subsection-title"><span><?php esc_html_e('Spacing', 'ithemeland-free-gifts-for-woo'); ?></span></h4><div class="wgb-settings-accordion-body">
                                    <div class="wgb-offer-spacing-grid">
                                        <?php
                                        $itfreegift_padding_fields = [
                                            'padding_top' => esc_html__('Padding Top', 'ithemeland-free-gifts-for-woo'),
                                            'padding_right' => esc_html__('Padding Right', 'ithemeland-free-gifts-for-woo'),
                                            'padding_bottom' => esc_html__('Padding Bottom', 'ithemeland-free-gifts-for-woo'),
                                            'padding_left' => esc_html__('Padding Left', 'ithemeland-free-gifts-for-woo'),
                                        ];
                                        foreach ($itfreegift_padding_fields as $itfreegift_padding_key => $itfreegift_padding_label):
                                        ?>
                                            <div class="wgb-offer-appearance-field">
                                                <label><?php echo esc_html($itfreegift_padding_label); ?></label>
                                                <div class="wgb-offer-input-with-unit">
                                                    <input type="number" name="preset[offer_bar][<?php echo esc_attr($itfreegift_padding_key); ?>]" <?php echo ($itfreegift_rule_item['type'] != 'offer_bar') ? 'disabled' : ''; ?> class="wgb-input" value="<?php echo isset($itfreegift_rule_item['offer_bar'][$itfreegift_padding_key]) ? esc_attr($itfreegift_rule_item['offer_bar'][$itfreegift_padding_key]) : '10'; ?>">
                                                    <span>px</span>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div></div></fieldset>



                                <div class="wgb-offer-appearance-field wgb-offer-align-field">
                                    <label><?php esc_html_e('Text Align', 'ithemeland-free-gifts-for-woo'); ?></label>
                                    <div class="wgb-offer-align-control" role="group" aria-label="<?php esc_attr_e('Text Align', 'ithemeland-free-gifts-for-woo'); ?>">
                                        <button type="button" class="wgb-offer-rule-text-align-button <?php echo (empty($itfreegift_rule_item['offer_bar']['text_align']) || $itfreegift_rule_item['offer_bar']['text_align'] == 'left') ? 'active' : ''; ?>" title="<?php esc_html_e('Left', 'ithemeland-free-gifts-for-woo'); ?>">
                                            <input type="radio" <?php echo (empty($itfreegift_rule_item['offer_bar']['text_align']) || $itfreegift_rule_item['offer_bar']['text_align'] == 'left') ? 'checked="checked"' : ''; ?> name="preset[offer_bar][text_align]" <?php echo ($itfreegift_rule_item['type'] != 'offer_bar') ? 'disabled' : ''; ?> class="wgb-input" value="left">
                                            <i class="dashicons dashicons-align-left"></i>
                                        </button>
                                        <button type="button" class="wgb-offer-rule-text-align-button <?php echo (!empty($itfreegift_rule_item['offer_bar']['text_align']) && $itfreegift_rule_item['offer_bar']['text_align'] == 'center') ? 'active' : ''; ?>" title="<?php esc_html_e('Center', 'ithemeland-free-gifts-for-woo'); ?>">
                                            <input type="radio" <?php echo (!empty($itfreegift_rule_item['offer_bar']['text_align']) && $itfreegift_rule_item['offer_bar']['text_align'] == 'center') ? 'checked="checked"' : ''; ?> name="preset[offer_bar][text_align]" <?php echo ($itfreegift_rule_item['type'] != 'offer_bar') ? 'disabled' : ''; ?> class="wgb-input" value="center">
                                            <i class="dashicons dashicons-align-center"></i>
                                        </button>
                                        <button type="button" class="wgb-offer-rule-text-align-button <?php echo (!empty($itfreegift_rule_item['offer_bar']['text_align']) && $itfreegift_rule_item['offer_bar']['text_align'] == 'right') ? 'active' : ''; ?>" title="<?php esc_html_e('Right', 'ithemeland-free-gifts-for-woo'); ?>">
                                            <input type="radio" <?php echo (!empty($itfreegift_rule_item['offer_bar']['text_align']) && $itfreegift_rule_item['offer_bar']['text_align'] == 'right') ? 'checked="checked"' : ''; ?> name="preset[offer_bar][text_align]" <?php echo ($itfreegift_rule_item['type'] != 'offer_bar') ? 'disabled' : ''; ?> class="wgb-input" value="right">
                                            <i class="dashicons dashicons-align-right"></i>
                                        </button>
                                    </div>
                                </div>
                            </div></div></details>

<?php include (WGBL_VIEWS_DIR . 'admin/') . 'offer_rules/design-options.php'; ?>
                            <div class="wgb-component-theme-settings">
                                <details class="wgb-settings-accordion" open><summary><span class="dashicons dashicons-admin-settings" aria-hidden="true"></span><span><?php esc_html_e('Theme Styling', 'ithemeland-free-gifts-for-woo'); ?></span></summary><div class="wgb-settings-accordion-body">
                                <div class="wgb-component-theme-grid">
                                    <fieldset class="wgb-component-theme-group">
                                        <div class="wgb-settings-subsection"><h4 class="wgb-settings-subsection-title"><span><?php esc_html_e('Typography', 'ithemeland-free-gifts-for-woo'); ?></span></h4><div class="wgb-settings-accordion-body">
                                        <div class="wgb-component-fields-grid wgb-component-fields-grid--three">
                                            <div class="wgb-offer-appearance-field">
                                                <label><?php esc_html_e('Font Family', 'ithemeland-free-gifts-for-woo'); ?></label>
                                                <?php $itfreegift_offer_font_family = isset($itfreegift_rule_item['offer_bar']['font_family']) ? $itfreegift_rule_item['offer_bar']['font_family'] : 'inherit'; ?>
                                                <select name="preset[offer_bar][font_family]" <?php echo ($itfreegift_rule_item['type'] != 'offer_bar') ? 'disabled' : ''; ?>>
                                                    <?php foreach ($itfreegift_font_families as $itfreegift_font_key => $itfreegift_font_label): ?>
                                                        <option value="<?php echo esc_attr($itfreegift_font_key); ?>" <?php selected($itfreegift_offer_font_family, $itfreegift_font_key); ?>><?php echo esc_html($itfreegift_font_label); ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="wgb-offer-appearance-field">
                                                <label><?php esc_html_e('Font Size', 'ithemeland-free-gifts-for-woo'); ?></label>
                                                <div class="wgb-offer-input-with-unit"><input type="number" min="8" max="72" name="preset[offer_bar][font_size]" value="<?php echo isset($itfreegift_rule_item['offer_bar']['font_size']) ? esc_attr($itfreegift_rule_item['offer_bar']['font_size']) : '14'; ?>" <?php echo ($itfreegift_rule_item['type'] != 'offer_bar') ? 'disabled' : ''; ?>><span>px</span></div>
                                            </div>
                                            <div class="wgb-offer-appearance-field">
                                                <label><?php esc_html_e('Font Weight', 'ithemeland-free-gifts-for-woo'); ?></label>
                                                <?php $itfreegift_offer_font_weight = isset($itfreegift_rule_item['offer_bar']['font_weight']) ? (string) $itfreegift_rule_item['offer_bar']['font_weight'] : '500'; ?>
                                                <select name="preset[offer_bar][font_weight]" <?php echo ($itfreegift_rule_item['type'] != 'offer_bar') ? 'disabled' : ''; ?>><?php foreach ($itfreegift_font_weights as $itfreegift_font_weight): ?><option value="<?php echo esc_attr($itfreegift_font_weight); ?>" <?php selected($itfreegift_offer_font_weight, $itfreegift_font_weight); ?>><?php echo esc_html($itfreegift_font_weight); ?></option><?php endforeach; ?></select>
                                            </div>
                                            <div class="wgb-offer-appearance-field">
                                                <label><?php esc_html_e('Line Height', 'ithemeland-free-gifts-for-woo'); ?></label>
                                                <input type="number" min="1" max="3" step="0.1" name="preset[offer_bar][line_height]" value="<?php echo isset($itfreegift_rule_item['offer_bar']['line_height']) ? esc_attr($itfreegift_rule_item['offer_bar']['line_height']) : '1.4'; ?>" <?php echo ($itfreegift_rule_item['type'] != 'offer_bar') ? 'disabled' : ''; ?>>
                                            </div>
                                            <div class="wgb-offer-appearance-field">
                                                <label><?php esc_html_e('Letter Spacing', 'ithemeland-free-gifts-for-woo'); ?></label>
                                                <div class="wgb-offer-input-with-unit"><input type="number" min="-5" max="20" step="0.1" name="preset[offer_bar][letter_spacing]" value="<?php echo isset($itfreegift_rule_item['offer_bar']['letter_spacing']) ? esc_attr($itfreegift_rule_item['offer_bar']['letter_spacing']) : '0'; ?>" <?php echo ($itfreegift_rule_item['type'] != 'offer_bar') ? 'disabled' : ''; ?>><span>px</span></div>
                                            </div>
                                            <div class="wgb-offer-appearance-field">
                                                <label><?php esc_html_e('Text Transform', 'ithemeland-free-gifts-for-woo'); ?></label>
                                                <?php $itfreegift_offer_text_transform = isset($itfreegift_rule_item['offer_bar']['text_transform']) ? $itfreegift_rule_item['offer_bar']['text_transform'] : 'none'; ?>
                                                <select name="preset[offer_bar][text_transform]" <?php echo ($itfreegift_rule_item['type'] != 'offer_bar') ? 'disabled' : ''; ?>><?php foreach ($itfreegift_text_transforms as $itfreegift_transform_key => $itfreegift_transform_label): ?><option value="<?php echo esc_attr($itfreegift_transform_key); ?>" <?php selected($itfreegift_offer_text_transform, $itfreegift_transform_key); ?>><?php echo esc_html($itfreegift_transform_label); ?></option><?php endforeach; ?></select>
                                            </div>
                                        </div>
                                    </div></div></fieldset>

                                    <fieldset class="wgb-component-theme-group">
                                        <div class="wgb-settings-subsection"><h4 class="wgb-settings-subsection-title"><span><?php esc_html_e('Border & Effects', 'ithemeland-free-gifts-for-woo'); ?></span></h4><div class="wgb-settings-accordion-body">
                                        <div class="wgb-component-fields-grid wgb-component-fields-grid--three">
                                            <div class="wgb-offer-appearance-field"><label><?php esc_html_e('Border Style', 'ithemeland-free-gifts-for-woo'); ?></label><?php $itfreegift_offer_border_style = isset($itfreegift_rule_item['offer_bar']['border_style']) ? $itfreegift_rule_item['offer_bar']['border_style'] : 'none'; ?><select name="preset[offer_bar][border_style]" <?php echo ($itfreegift_rule_item['type'] != 'offer_bar') ? 'disabled' : ''; ?>><?php foreach ($itfreegift_border_styles as $itfreegift_border_key => $itfreegift_border_label): ?><option value="<?php echo esc_attr($itfreegift_border_key); ?>" <?php selected($itfreegift_offer_border_style, $itfreegift_border_key); ?>><?php echo esc_html($itfreegift_border_label); ?></option><?php endforeach; ?></select></div>
                                            <div class="wgb-offer-appearance-field"><label><?php esc_html_e('Border Width', 'ithemeland-free-gifts-for-woo'); ?></label><div class="wgb-offer-input-with-unit"><input type="number" min="0" max="20" name="preset[offer_bar][border_width]" value="<?php echo isset($itfreegift_rule_item['offer_bar']['border_width']) ? esc_attr($itfreegift_rule_item['offer_bar']['border_width']) : '0'; ?>" <?php echo ($itfreegift_rule_item['type'] != 'offer_bar') ? 'disabled' : ''; ?>><span>px</span></div></div>
                                            <div class="wgb-offer-appearance-field"><label><?php esc_html_e('Border Color', 'ithemeland-free-gifts-for-woo'); ?></label><input type="color" class="wgb-input wgb-offer-color-input" name="preset[offer_bar][border_color]" value="<?php echo !empty($itfreegift_rule_item['offer_bar']['border_color']) ? esc_attr($itfreegift_rule_item['offer_bar']['border_color']) : '#dcdcde'; ?>" <?php echo ($itfreegift_rule_item['type'] != 'offer_bar') ? 'disabled' : ''; ?>></div>
                                            <div class="wgb-offer-appearance-field"><label><?php esc_html_e('Box Shadow', 'ithemeland-free-gifts-for-woo'); ?></label><?php $itfreegift_offer_box_shadow = isset($itfreegift_rule_item['offer_bar']['box_shadow']) ? $itfreegift_rule_item['offer_bar']['box_shadow'] : 'soft'; ?><select name="preset[offer_bar][box_shadow]" <?php echo ($itfreegift_rule_item['type'] != 'offer_bar') ? 'disabled' : ''; ?>><?php foreach ($itfreegift_box_shadows as $itfreegift_shadow_key => $itfreegift_shadow_label): ?><option value="<?php echo esc_attr($itfreegift_shadow_key); ?>" <?php selected($itfreegift_offer_box_shadow, $itfreegift_shadow_key); ?>><?php echo esc_html($itfreegift_shadow_label); ?></option><?php endforeach; ?></select></div>
                                            <div class="wgb-offer-appearance-field"><label><?php esc_html_e('Icon Gap', 'ithemeland-free-gifts-for-woo'); ?></label><div class="wgb-offer-input-with-unit"><input type="number" min="0" max="100" name="preset[offer_bar][icon_gap]" value="<?php echo isset($itfreegift_rule_item['offer_bar']['icon_gap']) ? esc_attr($itfreegift_rule_item['offer_bar']['icon_gap']) : '10'; ?>" <?php echo ($itfreegift_rule_item['type'] != 'offer_bar') ? 'disabled' : ''; ?>><span>px</span></div></div>
                                        </div>
                                    </div></div></fieldset>

                                    <fieldset class="wgb-component-theme-group">
                                        <div class="wgb-settings-subsection"><h4 class="wgb-settings-subsection-title"><span><?php esc_html_e('Margin', 'ithemeland-free-gifts-for-woo'); ?></span></h4><div class="wgb-settings-accordion-body">
                                        <div class="wgb-component-fields-grid wgb-component-fields-grid--four">
                                            <?php $itfreegift_offer_margin_defaults = ['top' => '10', 'right' => '0', 'bottom' => '10', 'left' => '0']; foreach ($itfreegift_offer_margin_defaults as $itfreegift_margin_side => $itfreegift_margin_default): ?>
                                                <div class="wgb-offer-appearance-field"><label><?php echo esc_html(sprintf(__('Margin %s', 'ithemeland-free-gifts-for-woo'), ucfirst($itfreegift_margin_side))); ?></label><div class="wgb-offer-input-with-unit"><input type="number" min="-200" max="500" name="preset[offer_bar][margin_<?php echo esc_attr($itfreegift_margin_side); ?>]" value="<?php echo isset($itfreegift_rule_item['offer_bar']['margin_' . $itfreegift_margin_side]) ? esc_attr($itfreegift_rule_item['offer_bar']['margin_' . $itfreegift_margin_side]) : esc_attr($itfreegift_margin_default); ?>" <?php echo ($itfreegift_rule_item['type'] != 'offer_bar') ? 'disabled' : ''; ?>><span>px</span></div></div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div></div></fieldset>

                                    <fieldset class="wgb-component-theme-group wgb-component-theme-group--advanced">
                                        <div class="wgb-settings-subsection"><h4 class="wgb-settings-subsection-title"><span><?php esc_html_e('Advanced', 'ithemeland-free-gifts-for-woo'); ?></span></h4><div class="wgb-settings-accordion-body">
                                        <div class="wgb-component-fields-grid wgb-component-fields-grid--advanced">
                                            <div class="wgb-offer-appearance-field"><label><?php esc_html_e('CSS Class', 'ithemeland-free-gifts-for-woo'); ?></label><input type="text" name="preset[offer_bar][css_class]" value="<?php echo isset($itfreegift_rule_item['offer_bar']['css_class']) ? esc_attr($itfreegift_rule_item['offer_bar']['css_class']) : ''; ?>" placeholder="my-offer-class" <?php echo ($itfreegift_rule_item['type'] != 'offer_bar') ? 'disabled' : ''; ?>></div>
                                            <div class="wgb-offer-appearance-field"><label><?php esc_html_e('Custom CSS', 'ithemeland-free-gifts-for-woo'); ?></label><textarea name="preset[offer_bar][custom_css]" rows="3" placeholder="text-decoration: underline;" <?php echo ($itfreegift_rule_item['type'] != 'offer_bar') ? 'disabled' : ''; ?>><?php echo isset($itfreegift_rule_item['offer_bar']['custom_css']) ? esc_textarea($itfreegift_rule_item['offer_bar']['custom_css']) : ''; ?></textarea><small><?php esc_html_e('CSS declarations only; applied to this offer.', 'ithemeland-free-gifts-for-woo'); ?></small></div>
                                        </div>
                                    </div></div></fieldset>
                                </div>
                            </div></details></div>

                            <details class="wgb-settings-accordion" open><summary><span class="dashicons dashicons-format-image" aria-hidden="true"></span><span><?php esc_html_e('Icon', 'ithemeland-free-gifts-for-woo'); ?></span></summary><div class="wgb-settings-accordion-body"><div class="wgb-offer-icon-picker">
                                
                                <div class="wgb-offer-rule-item-icon-container">
                                    <?php
                                    $itfreegift_none_icon_id = 'wgb-offer-rule-item-icon-none-' . esc_attr($itfreegift_rule_id);
                                    $itfreegift_offer_custom_icon_id = !empty($itfreegift_rule_item['offer_bar']['custom_icon_id']) ? absint($itfreegift_rule_item['offer_bar']['custom_icon_id']) : 0;
                                    $itfreegift_offer_custom_icon_url = $itfreegift_offer_custom_icon_id ? wp_get_attachment_url($itfreegift_offer_custom_icon_id) : '';
                                    ?>
                                    <label class="wgb-offer-rule-item-icon-item wgb-offer-rule-item-icon-none <?php echo (empty($itfreegift_rule_item['offer_bar']['icon']) || $itfreegift_rule_item['offer_bar']['icon'] == 'none') ? 'active' : ''; ?>" for="<?php echo esc_attr($itfreegift_none_icon_id); ?>">
                                        <input id="<?php echo esc_attr($itfreegift_none_icon_id); ?>" type="radio" value="none" name="preset[offer_bar][icon]" <?php echo (empty($itfreegift_rule_item['offer_bar']['icon']) || $itfreegift_rule_item['offer_bar']['icon'] == 'none') ? 'checked="checked"' : ''; ?>>
                                        <span><?php esc_html_e('None', 'ithemeland-free-gifts-for-woo'); ?></span>
                                    </label>
                                    <?php for ($itfreegift_i = 1; $itfreegift_i <= 12; $itfreegift_i++): ?>
                                        <label class="wgb-offer-rule-item-icon-item <?php echo (!empty($itfreegift_rule_item['offer_bar']['icon']) && $itfreegift_rule_item['offer_bar']['icon'] == $itfreegift_i) ? 'active' : ''; ?>">
                                            <input type="radio" class="wgb-input" value="<?php echo intval($itfreegift_i); ?>" name="preset[offer_bar][icon]" <?php echo (!empty($itfreegift_rule_item['offer_bar']['icon']) && $itfreegift_rule_item['offer_bar']['icon'] == $itfreegift_i) ? 'checked="checked"' : ''; ?>>
                                            <img src="<?php echo esc_url(WGBL_IMAGES_URL . 'gift_icons/' . $itfreegift_i . '.png'); ?>" alt="<?php echo esc_attr(sprintf(__('Gift icon %d', 'ithemeland-free-gifts-for-woo'), $itfreegift_i)); ?>">
                                        </label>
                                    <?php endfor; ?>
                                    <div class="wgb-custom-icon-option wgb-offer-custom-icon-option <?php echo (!empty($itfreegift_rule_item['offer_bar']['icon']) && $itfreegift_rule_item['offer_bar']['icon'] === 'custom') ? 'active' : ''; ?>">
                                        <input type="radio" class="wgb-custom-icon-radio" value="custom" name="preset[offer_bar][icon]" <?php checked(!empty($itfreegift_rule_item['offer_bar']['icon']) && $itfreegift_rule_item['offer_bar']['icon'] === 'custom'); ?>>
                                        <input type="hidden" class="wgb-custom-icon-id" name="preset[offer_bar][custom_icon_id]" value="<?php echo esc_attr($itfreegift_offer_custom_icon_id); ?>">
                                        <button type="button" class="wgb-upload-icon-button" data-media-title="<?php esc_attr_e('Select or Upload Offer Icon', 'ithemeland-free-gifts-for-woo'); ?>" data-media-button="<?php esc_attr_e('Use this icon', 'ithemeland-free-gifts-for-woo'); ?>">
                                            <img class="wgb-custom-icon-preview <?php echo empty($itfreegift_offer_custom_icon_url) ? 'is-hidden' : ''; ?>" src="<?php echo esc_url($itfreegift_offer_custom_icon_url); ?>" alt="">
                                            <span class="wgb-custom-icon-placeholder <?php echo !empty($itfreegift_offer_custom_icon_url) ? 'is-hidden' : ''; ?>">
                                                <i class="dashicons dashicons-upload"></i>
                                                <span><?php esc_html_e('Upload Icon', 'ithemeland-free-gifts-for-woo'); ?></span>
                                            </span>
                                        </button>
                                        <button type="button" class="wgb-remove-custom-icon <?php echo empty($itfreegift_offer_custom_icon_id) ? 'is-hidden' : ''; ?>" aria-label="<?php esc_attr_e('Remove custom icon', 'ithemeland-free-gifts-for-woo'); ?>" title="<?php esc_attr_e('Remove custom icon', 'ithemeland-free-gifts-for-woo'); ?>">
                                            <i class="dashicons dashicons-no-alt"></i>
                                        </button>
                                    </div>
                                </div>
                            </div></div></details>
                        </div>
                    </section>
