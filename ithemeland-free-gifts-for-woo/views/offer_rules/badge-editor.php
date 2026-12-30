<?php defined('ABSPATH') || exit; $itfreegift_rule_item['product_badge'] = ['enabled'=>true]; ?>
<?php defined('ABSPATH') || exit; ?>
                            <?php
                            $itfreegift_font_families = [
                                'inherit' => esc_html__('Inherit from theme', 'ithemeland-free-gifts-for-woo'),
                                'system' => esc_html__('System UI', 'ithemeland-free-gifts-for-woo'),
                                'arial' => 'Arial',
                                'helvetica' => 'Helvetica',
                                'verdana' => 'Verdana',
                                'tahoma' => 'Tahoma',
                                'georgia' => 'Georgia',
                                'times' => 'Times New Roman',
                            ];
                            $itfreegift_font_weights = ['300', '400', '500', '600', '700', '800', '900'];
                            $itfreegift_text_transforms = [
                                'none' => esc_html__('Normal', 'ithemeland-free-gifts-for-woo'),
                                'uppercase' => esc_html__('Uppercase', 'ithemeland-free-gifts-for-woo'),
                                'lowercase' => esc_html__('Lowercase', 'ithemeland-free-gifts-for-woo'),
                                'capitalize' => esc_html__('Capitalize', 'ithemeland-free-gifts-for-woo'),
                            ];
                            $itfreegift_border_styles = [
                                'none' => esc_html__('None', 'ithemeland-free-gifts-for-woo'),
                                'solid' => esc_html__('Solid', 'ithemeland-free-gifts-for-woo'),
                                'dashed' => esc_html__('Dashed', 'ithemeland-free-gifts-for-woo'),
                                'dotted' => esc_html__('Dotted', 'ithemeland-free-gifts-for-woo'),
                                'double' => esc_html__('Double', 'ithemeland-free-gifts-for-woo'),
                            ];
                            $itfreegift_box_shadows = [
                                'none' => esc_html__('None', 'ithemeland-free-gifts-for-woo'),
                                'soft' => esc_html__('Soft', 'ithemeland-free-gifts-for-woo'),
                                'medium' => esc_html__('Medium', 'ithemeland-free-gifts-for-woo'),
                                'strong' => esc_html__('Strong', 'ithemeland-free-gifts-for-woo'),
                            ];
                            ?>

                    <?php
                    $itfreegift_badge_styles = [
                        'classic' => esc_html__('Classic', 'ithemeland-free-gifts-for-woo'),
                        'pill' => esc_html__('Pill', 'ithemeland-free-gifts-for-woo'),
                        'outline' => esc_html__('Outline', 'ithemeland-free-gifts-for-woo'),
                        'ribbon' => esc_html__('Ribbon', 'ithemeland-free-gifts-for-woo'),
                        'corner' => esc_html__('Corner', 'ithemeland-free-gifts-for-woo'),
                        'minimal' => esc_html__('Minimal', 'ithemeland-free-gifts-for-woo'),
                        'circle' => esc_html__('Circle', 'ithemeland-free-gifts-for-woo'),
                    ];
                    $itfreegift_badge_style = !empty($itfreegift_rule_item['product_badge']['style']) && isset($itfreegift_badge_styles[$itfreegift_rule_item['product_badge']['style']]) ? $itfreegift_rule_item['product_badge']['style'] : 'classic';
                    $itfreegift_badge_positions = ['left', 'center', 'right'];
                    $itfreegift_badge_position = !empty($itfreegift_rule_item['product_badge']['position']) && in_array($itfreegift_rule_item['product_badge']['position'], $itfreegift_badge_positions, true) ? $itfreegift_rule_item['product_badge']['position'] : 'left';
                    $itfreegift_badge_icon_positions = ['left', 'right'];
                    $itfreegift_badge_icon_position = !empty($itfreegift_rule_item['product_badge']['icon_position']) && in_array($itfreegift_rule_item['product_badge']['icon_position'], $itfreegift_badge_icon_positions, true) ? $itfreegift_rule_item['product_badge']['icon_position'] : 'left';
                    $itfreegift_badge_text_alignments = [
                        'left' => esc_html__('Left', 'ithemeland-free-gifts-for-woo'),
                        'center' => esc_html__('Center', 'ithemeland-free-gifts-for-woo'),
                        'right' => esc_html__('Right', 'ithemeland-free-gifts-for-woo'),
                    ];
                    $itfreegift_badge_text_align = !empty($itfreegift_rule_item['product_badge']['text_align']) && isset($itfreegift_badge_text_alignments[$itfreegift_rule_item['product_badge']['text_align']]) ? $itfreegift_rule_item['product_badge']['text_align'] : 'center';
                    $itfreegift_badge_color_only = in_array($itfreegift_badge_style, ['minimal', 'outline'], true);
                    $itfreegift_badge_enabled = !empty($itfreegift_rule_item['product_badge']['enabled']);
                    ?>
                    <section class="wgb-offer-appearance-card wgb-product-badge-card <?php echo $itfreegift_badge_color_only ? 'wgb-product-badge-color-only' : ''; ?>" data-badge-style="<?php echo esc_attr($itfreegift_badge_style); ?>">
                        <header class="wgb-offer-appearance-header">
                            <h3><?php esc_html_e('Product Badge', 'ithemeland-free-gifts-for-woo'); ?></h3>
                            <div class="wgb-product-badge-header-toggle">
                                <span><?php esc_html_e('Enable Badge', 'ithemeland-free-gifts-for-woo'); ?></span>
                                <input type="hidden" name="rule[<?php echo esc_attr($itfreegift_rule_id); ?>][product_badge][enabled]" value="0">
                                <label class="wgb-toggleWrapper wgb-product-badge-toggle">
                                    <input type="checkbox" name="rule[<?php echo esc_attr($itfreegift_rule_id); ?>][product_badge][enabled]" value="1" <?php checked($itfreegift_badge_enabled); ?>>
                                    <span aria-hidden="true"></span>
                                </label>
                            </div>
                        </header>

                        <div class="wgb-offer-appearance-content wgb-product-badge-options" <?php echo !$itfreegift_badge_enabled ? 'hidden' : ''; ?>><?php $itfreegift_badge_border_styles = ['default' => esc_html__('Style Default', 'ithemeland-free-gifts-for-woo')] + $itfreegift_border_styles; ?><div class="wgb-editor-settings"><div class="wgb-editor-settings-section" data-badge-panel="Content"><details class="wgb-settings-accordion" open><summary><span class="dashicons dashicons-editor-alignleft" aria-hidden="true"></span><span><?php esc_html_e("Content", "ithemeland-free-gifts-for-woo"); ?></span></summary><div class="wgb-settings-accordion-body"><div class="wgb-editor-content-grid"><div class="wgb-offer-appearance-field wgb-product-badge-text-field">
                                    <label><?php esc_html_e('Badge Text', 'ithemeland-free-gifts-for-woo'); ?></label>
                                    <input type="text" class="wgb-input" name="rule[<?php echo esc_attr($itfreegift_rule_id); ?>][product_badge][text]" value="<?php echo isset($itfreegift_rule_item['product_badge']['text']) ? esc_attr($itfreegift_rule_item['product_badge']['text']) : esc_attr__('Free Gift Available', 'ithemeland-free-gifts-for-woo'); ?>" placeholder="<?php esc_attr_e('Free Gift Available', 'ithemeland-free-gifts-for-woo'); ?>">
                                </div><div class="wgb-offer-appearance-field wgb-product-badge-position-field">
                                    <label><?php esc_html_e('Badge Position', 'ithemeland-free-gifts-for-woo'); ?></label>
                                    <select class="wgb-input" name="rule[<?php echo esc_attr($itfreegift_rule_id); ?>][product_badge][position]">
                                        <option value="left" <?php selected($itfreegift_badge_position, 'left'); ?>><?php esc_html_e('Left', 'ithemeland-free-gifts-for-woo'); ?></option>
                                        <option value="center" <?php selected($itfreegift_badge_position, 'center'); ?>><?php esc_html_e('Center', 'ithemeland-free-gifts-for-woo'); ?></option>
                                        <option value="right" <?php selected($itfreegift_badge_position, 'right'); ?>><?php esc_html_e('Right', 'ithemeland-free-gifts-for-woo'); ?></option>
                                    </select>
                                </div><div class="wgb-offer-appearance-field wgb-product-badge-icon-position-field">
                                    <label><?php esc_html_e('Icon Position', 'ithemeland-free-gifts-for-woo'); ?></label>
                                    <select class="wgb-input" name="rule[<?php echo esc_attr($itfreegift_rule_id); ?>][product_badge][icon_position]">
                                        <option value="left" <?php selected($itfreegift_badge_icon_position, 'left'); ?>><?php esc_html_e('Left', 'ithemeland-free-gifts-for-woo'); ?></option>
                                        <option value="right" <?php selected($itfreegift_badge_icon_position, 'right'); ?>><?php esc_html_e('Right', 'ithemeland-free-gifts-for-woo'); ?></option>
                                    </select>
                                </div></div><div class="wgb-product-badge-icon-picker">
                                <label class="wgb-offer-icon-picker-title"><?php esc_html_e('Icon', 'ithemeland-free-gifts-for-woo'); ?></label>
                                <div class="wgb-product-badge-icon-container">
                                    <?php
                                    $itfreegift_badge_icon = isset($itfreegift_rule_item['product_badge']['icon']) ? (string) $itfreegift_rule_item['product_badge']['icon'] : 'none';
                                    $itfreegift_badge_none_icon_id = 'wgb-product-badge-icon-none-' . esc_attr($itfreegift_rule_id);
                                    ?>
                                    <label class="wgb-product-badge-icon-item wgb-product-badge-icon-none <?php echo ($itfreegift_badge_icon === 'none' || $itfreegift_badge_icon === '') ? 'active' : ''; ?>" for="<?php echo esc_attr($itfreegift_badge_none_icon_id); ?>">
                                        <input id="<?php echo esc_attr($itfreegift_badge_none_icon_id); ?>" type="radio" value="none" name="rule[<?php echo esc_attr($itfreegift_rule_id); ?>][product_badge][icon]" <?php checked($itfreegift_badge_icon === 'none' || $itfreegift_badge_icon === ''); ?>>
                                        <span><?php esc_html_e('None', 'ithemeland-free-gifts-for-woo'); ?></span>
                                    </label>
                                    <?php for ($itfreegift_badge_icon_index = 1; $itfreegift_badge_icon_index <= 12; $itfreegift_badge_icon_index++): ?>
                                        <label class="wgb-product-badge-icon-item <?php echo ($itfreegift_badge_icon === (string) $itfreegift_badge_icon_index) ? 'active' : ''; ?>">
                                            <input type="radio" value="<?php echo intval($itfreegift_badge_icon_index); ?>" name="rule[<?php echo esc_attr($itfreegift_rule_id); ?>][product_badge][icon]" <?php checked($itfreegift_badge_icon === (string) $itfreegift_badge_icon_index); ?>>
                                            <img src="<?php echo esc_url(WGBL_IMAGES_URL . 'gift_icons/' . $itfreegift_badge_icon_index . '.png'); ?>" alt="<?php echo esc_attr(sprintf(__('Gift icon %d', 'ithemeland-free-gifts-for-woo'), $itfreegift_badge_icon_index)); ?>">
                                        </label>
                                    <?php endfor; ?>
                                    <?php
                                    $itfreegift_badge_custom_icon_id = !empty($itfreegift_rule_item['product_badge']['custom_icon_id']) ? absint($itfreegift_rule_item['product_badge']['custom_icon_id']) : 0;
                                    $itfreegift_badge_custom_icon_url = $itfreegift_badge_custom_icon_id ? wp_get_attachment_url($itfreegift_badge_custom_icon_id) : '';
                                    ?>
                                    <div class="wgb-custom-icon-option wgb-product-badge-custom-icon-option <?php echo ($itfreegift_badge_icon === 'custom') ? 'active' : ''; ?>">
                                        <input type="radio" class="wgb-custom-icon-radio" value="custom" name="rule[<?php echo esc_attr($itfreegift_rule_id); ?>][product_badge][icon]" <?php checked($itfreegift_badge_icon === 'custom'); ?>>
                                        <input type="hidden" class="wgb-custom-icon-id" name="rule[<?php echo esc_attr($itfreegift_rule_id); ?>][product_badge][custom_icon_id]" value="<?php echo esc_attr($itfreegift_badge_custom_icon_id); ?>">
                                        <button type="button" class="wgb-upload-icon-button" data-media-title="<?php esc_attr_e('Select or Upload Badge Icon', 'ithemeland-free-gifts-for-woo'); ?>" data-media-button="<?php esc_attr_e('Use this icon', 'ithemeland-free-gifts-for-woo'); ?>">
                                            <img class="wgb-custom-icon-preview <?php echo empty($itfreegift_badge_custom_icon_url) ? 'is-hidden' : ''; ?>" src="<?php echo esc_url($itfreegift_badge_custom_icon_url); ?>" alt="">
                                            <span class="wgb-custom-icon-placeholder <?php echo !empty($itfreegift_badge_custom_icon_url) ? 'is-hidden' : ''; ?>">
                                                <i class="dashicons dashicons-upload"></i>
                                                <span><?php esc_html_e('Upload Icon', 'ithemeland-free-gifts-for-woo'); ?></span>
                                            </span>
                                        </button>
                                        <button type="button" class="wgb-remove-custom-icon <?php echo empty($itfreegift_badge_custom_icon_id) ? 'is-hidden' : ''; ?>" aria-label="<?php esc_attr_e('Remove custom icon', 'ithemeland-free-gifts-for-woo'); ?>" title="<?php esc_attr_e('Remove custom icon', 'ithemeland-free-gifts-for-woo'); ?>">
                                            <i class="dashicons dashicons-no-alt"></i>
                                        </button>
                                    </div>
                                </div>
                            </div></div></details></div><div class="wgb-editor-settings-section" data-badge-panel="Design"><details class="wgb-settings-accordion" open><summary><span class="dashicons dashicons-art" aria-hidden="true"></span><span><?php esc_html_e("Design", "ithemeland-free-gifts-for-woo"); ?></span></summary><div class="wgb-settings-accordion-body"><div class="wgb-component-palette-field"><label><?php esc_html_e('Color Palette','ithemeland-free-gifts-for-woo'); ?></label><?php $wgb_component_palette=$itfreegift_rule_item['product_badge']['color_preset'] ?? 'custom'; ?><?php ob_start(); ?><select class="wgb-component-color-preset" data-component="badge" name="rule[<?php echo esc_attr($itfreegift_rule_id); ?>][product_badge][color_preset]"><?php foreach (['signature'=>'Signature','ocean'=>'Ocean Blue','emerald'=>'Emerald','sunset'=>'Sunset','midnight'=>'Midnight Gold','custom'=>'Custom'] as $wgb_palette_value=>$wgb_palette_name): ?><option value="<?php echo esc_attr($wgb_palette_value); ?>" <?php selected($wgb_component_palette, $wgb_palette_value); ?>><?php echo esc_html__($wgb_palette_name, 'ithemeland-free-gifts-for-woo'); ?></option><?php endforeach; ?></select><?php $wgb_palette_select=ob_get_clean(); $wgb_palette_catalog=$wgb_palette_catalog ?? json_decode(file_get_contents(WGBL_VIEWS_DIR . 'admin/appearance/palette-data.json'), true); $wgb_palette_type='badge'; $wgb_palette_maps=$wgb_palette_catalog['badge']; include WGBL_VIEWS_DIR . 'admin/appearance/palette-grid.php'; ?></div><div class="wgb-editor-content-grid wgb-editor-color-fields"><div class="wgb-offer-appearance-field wgb-product-badge-background-color-field">
                                    <label class="wgb-product-badge-background-color-label" data-background-label="<?php esc_attr_e('Background Color', 'ithemeland-free-gifts-for-woo'); ?>" data-color-label="<?php esc_attr_e('Color', 'ithemeland-free-gifts-for-woo'); ?>"><?php echo $itfreegift_badge_color_only ? esc_html__('Color', 'ithemeland-free-gifts-for-woo') : esc_html__('Background Color', 'ithemeland-free-gifts-for-woo'); ?></label>
                                    <input type="color" class="wgb-input wgb-offer-color-input" name="rule[<?php echo esc_attr($itfreegift_rule_id); ?>][product_badge][bg_color]" value="<?php echo !empty($itfreegift_rule_item['product_badge']['bg_color']) ? esc_attr($itfreegift_rule_item['product_badge']['bg_color']) : '#e83e8c'; ?>">
                                </div><div class="wgb-offer-appearance-field wgb-product-badge-text-color-field">
                                    <label><?php esc_html_e('Text Color', 'ithemeland-free-gifts-for-woo'); ?></label>
                                    <input type="color" class="wgb-input wgb-offer-color-input" name="rule[<?php echo esc_attr($itfreegift_rule_id); ?>][product_badge][text_color]" value="<?php echo !empty($itfreegift_rule_item['product_badge']['text_color']) ? esc_attr($itfreegift_rule_item['product_badge']['text_color']) : '#ffffff'; ?>">
                                </div><div class="wgb-offer-appearance-field wgb-product-badge-align-field">
                                    <label><?php esc_html_e('Text Align', 'ithemeland-free-gifts-for-woo'); ?></label>
                                    <div class="wgb-offer-align-control" role="group" aria-label="<?php esc_attr_e('Text Align', 'ithemeland-free-gifts-for-woo'); ?>">
                                        <?php foreach ($itfreegift_badge_text_alignments as $itfreegift_badge_alignment => $itfreegift_badge_alignment_label): ?>
                                            <button type="button" class="wgb-offer-rule-text-align-button <?php echo ($itfreegift_badge_text_align === $itfreegift_badge_alignment) ? 'active' : ''; ?>" title="<?php echo esc_attr($itfreegift_badge_alignment_label); ?>">
                                                <input type="radio" name="rule[<?php echo esc_attr($itfreegift_rule_id); ?>][product_badge][text_align]" value="<?php echo esc_attr($itfreegift_badge_alignment); ?>" <?php checked($itfreegift_badge_text_align, $itfreegift_badge_alignment); ?>>
                                                <i class="dashicons dashicons-align-<?php echo esc_attr($itfreegift_badge_alignment); ?>"></i>
                                            </button>
                                        <?php endforeach; ?>
                                    </div>
                                </div></div><div class="wgb-product-badge-style-picker">
                                <label class="wgb-offer-icon-picker-title"><?php esc_html_e('Badge Style', 'ithemeland-free-gifts-for-woo'); ?></label>
                                <div class="wgb-product-badge-style-grid" data-position="<?php echo esc_attr($itfreegift_badge_position); ?>">
                                    <?php foreach ($itfreegift_badge_styles as $itfreegift_badge_style_key => $itfreegift_badge_style_label): ?>
                                        <label class="wgb-product-badge-style-option <?php echo ($itfreegift_badge_style === $itfreegift_badge_style_key) ? 'active' : ''; ?>">
                                            <input type="radio" name="rule[<?php echo esc_attr($itfreegift_rule_id); ?>][product_badge][style]" value="<?php echo esc_attr($itfreegift_badge_style_key); ?>" <?php checked($itfreegift_badge_style, $itfreegift_badge_style_key); ?>>
                                            <span class="wgb-product-badge-style-preview">
                                                <span class="wgb-product-badge-style-preview__badge wgb-product-badge-style-preview__badge--<?php echo esc_attr($itfreegift_badge_style_key); ?>">
                                                    <img src="<?php echo esc_url(WGBL_IMAGES_URL . 'gift_icons/1.png'); ?>" alt="">
                                                    <span><?php esc_html_e('Free Gift Available', 'ithemeland-free-gifts-for-woo'); ?></span>
                                                </span>
                                            </span>
                                            <span class="wgb-product-badge-style-name"><?php echo esc_html($itfreegift_badge_style_label); ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            </div></div></details></div><div class="wgb-editor-settings-section" data-badge-panel="Advanced"><div class="wgb-editor-advanced-grid"><details class="wgb-editor-advanced-group wgb-settings-accordion" open><summary><span class="dashicons dashicons-editor-textcolor" aria-hidden="true"></span><span><?php esc_html_e('Typography', 'ithemeland-free-gifts-for-woo'); ?></span></summary><fieldset class="wgb-component-theme-group wgb-settings-accordion-body">
                                        
                                        <div class="wgb-component-fields-grid wgb-component-fields-grid--three">
                                            <div class="wgb-offer-appearance-field"><label><?php esc_html_e('Font Family', 'ithemeland-free-gifts-for-woo'); ?></label><?php $itfreegift_badge_font_family = isset($itfreegift_rule_item['product_badge']['font_family']) ? $itfreegift_rule_item['product_badge']['font_family'] : 'inherit'; ?><select name="rule[<?php echo esc_attr($itfreegift_rule_id); ?>][product_badge][font_family]" ><?php foreach ($itfreegift_font_families as $itfreegift_font_key => $itfreegift_font_label): ?><option value="<?php echo esc_attr($itfreegift_font_key); ?>" <?php selected($itfreegift_badge_font_family, $itfreegift_font_key); ?>><?php echo esc_html($itfreegift_font_label); ?></option><?php endforeach; ?></select></div>
                                            <div class="wgb-offer-appearance-field"><label><?php esc_html_e('Font Size', 'ithemeland-free-gifts-for-woo'); ?></label><div class="wgb-offer-input-with-unit"><input type="number" min="8" max="72" name="rule[<?php echo esc_attr($itfreegift_rule_id); ?>][product_badge][font_size]" value="<?php echo isset($itfreegift_rule_item['product_badge']['font_size']) ? esc_attr($itfreegift_rule_item['product_badge']['font_size']) : '12'; ?>"><span>px</span></div></div>
                                            <div class="wgb-offer-appearance-field"><label><?php esc_html_e('Font Weight', 'ithemeland-free-gifts-for-woo'); ?></label><?php $itfreegift_badge_font_weight = isset($itfreegift_rule_item['product_badge']['font_weight']) ? (string) $itfreegift_rule_item['product_badge']['font_weight'] : '600'; ?><select name="rule[<?php echo esc_attr($itfreegift_rule_id); ?>][product_badge][font_weight]" ><?php foreach ($itfreegift_font_weights as $itfreegift_font_weight): ?><option value="<?php echo esc_attr($itfreegift_font_weight); ?>" <?php selected($itfreegift_badge_font_weight, $itfreegift_font_weight); ?>><?php echo esc_html($itfreegift_font_weight); ?></option><?php endforeach; ?></select></div>
                                            <div class="wgb-offer-appearance-field"><label><?php esc_html_e('Line Height', 'ithemeland-free-gifts-for-woo'); ?></label><input type="number" min="1" max="3" step="0.1" name="rule[<?php echo esc_attr($itfreegift_rule_id); ?>][product_badge][line_height]" value="<?php echo isset($itfreegift_rule_item['product_badge']['line_height']) ? esc_attr($itfreegift_rule_item['product_badge']['line_height']) : '1.5'; ?>"></div>
                                            <div class="wgb-offer-appearance-field"><label><?php esc_html_e('Letter Spacing', 'ithemeland-free-gifts-for-woo'); ?></label><div class="wgb-offer-input-with-unit"><input type="number" min="-5" max="20" step="0.1" name="rule[<?php echo esc_attr($itfreegift_rule_id); ?>][product_badge][letter_spacing]" value="<?php echo isset($itfreegift_rule_item['product_badge']['letter_spacing']) ? esc_attr($itfreegift_rule_item['product_badge']['letter_spacing']) : '0'; ?>"><span>px</span></div></div>
                                            <div class="wgb-offer-appearance-field"><label><?php esc_html_e('Text Transform', 'ithemeland-free-gifts-for-woo'); ?></label><?php $itfreegift_badge_text_transform = isset($itfreegift_rule_item['product_badge']['text_transform']) ? $itfreegift_rule_item['product_badge']['text_transform'] : 'none'; ?><select name="rule[<?php echo esc_attr($itfreegift_rule_id); ?>][product_badge][text_transform]" ><?php foreach ($itfreegift_text_transforms as $itfreegift_transform_key => $itfreegift_transform_label): ?><option value="<?php echo esc_attr($itfreegift_transform_key); ?>" <?php selected($itfreegift_badge_text_transform, $itfreegift_transform_key); ?>><?php echo esc_html($itfreegift_transform_label); ?></option><?php endforeach; ?></select></div>
                                        </div>
                                    </fieldset></details><details class="wgb-editor-advanced-group wgb-settings-accordion" open><summary><span class="dashicons dashicons-admin-appearance" aria-hidden="true"></span><span><?php esc_html_e('Border & Effects', 'ithemeland-free-gifts-for-woo'); ?></span></summary><fieldset class="wgb-component-theme-group wgb-settings-accordion-body">
                                        
                                        <div class="wgb-component-fields-grid wgb-component-fields-grid--three">
                                            <div class="wgb-offer-appearance-field"><label><?php esc_html_e('Border Style', 'ithemeland-free-gifts-for-woo'); ?></label><?php $itfreegift_badge_border_style = isset($itfreegift_rule_item['product_badge']['border_style']) ? $itfreegift_rule_item['product_badge']['border_style'] : 'default'; ?><select name="rule[<?php echo esc_attr($itfreegift_rule_id); ?>][product_badge][border_style]" ><?php foreach ($itfreegift_badge_border_styles as $itfreegift_border_key => $itfreegift_border_label): ?><option value="<?php echo esc_attr($itfreegift_border_key); ?>" <?php selected($itfreegift_badge_border_style, $itfreegift_border_key); ?>><?php echo esc_html($itfreegift_border_label); ?></option><?php endforeach; ?></select></div>
                                            <div class="wgb-offer-appearance-field"><label><?php esc_html_e('Border Width', 'ithemeland-free-gifts-for-woo'); ?></label><div class="wgb-offer-input-with-unit"><input type="number" min="0" max="20" name="rule[<?php echo esc_attr($itfreegift_rule_id); ?>][product_badge][border_width]" value="<?php echo isset($itfreegift_rule_item['product_badge']['border_width']) ? esc_attr($itfreegift_rule_item['product_badge']['border_width']) : '1'; ?>"><span>px</span></div></div>
                                            <div class="wgb-offer-appearance-field"><label><?php esc_html_e('Border Color', 'ithemeland-free-gifts-for-woo'); ?></label><input type="color" class="wgb-input wgb-offer-color-input" name="rule[<?php echo esc_attr($itfreegift_rule_id); ?>][product_badge][border_color]" value="<?php echo !empty($itfreegift_rule_item['product_badge']['border_color']) ? esc_attr($itfreegift_rule_item['product_badge']['border_color']) : '#e83e8c'; ?>"></div>
                                            <div class="wgb-offer-appearance-field"><label><?php esc_html_e('Box Shadow', 'ithemeland-free-gifts-for-woo'); ?></label><?php $itfreegift_badge_box_shadow = isset($itfreegift_rule_item['product_badge']['box_shadow']) ? $itfreegift_rule_item['product_badge']['box_shadow'] : 'none'; ?><select name="rule[<?php echo esc_attr($itfreegift_rule_id); ?>][product_badge][box_shadow]" ><?php foreach ($itfreegift_box_shadows as $itfreegift_shadow_key => $itfreegift_shadow_label): ?><option value="<?php echo esc_attr($itfreegift_shadow_key); ?>" <?php selected($itfreegift_badge_box_shadow, $itfreegift_shadow_key); ?>><?php echo esc_html($itfreegift_shadow_label); ?></option><?php endforeach; ?></select></div>
                                            <div class="wgb-offer-appearance-field"><label><?php esc_html_e('Icon Gap', 'ithemeland-free-gifts-for-woo'); ?></label><div class="wgb-offer-input-with-unit"><input type="number" min="0" max="100" name="rule[<?php echo esc_attr($itfreegift_rule_id); ?>][product_badge][icon_gap]" value="<?php echo isset($itfreegift_rule_item['product_badge']['icon_gap']) ? esc_attr($itfreegift_rule_item['product_badge']['icon_gap']) : '5'; ?>"><span>px</span></div></div>
                                        </div>
                                    </fieldset></details><details class="wgb-editor-advanced-group wgb-settings-accordion" open><summary><span class="dashicons dashicons-editor-expand" aria-hidden="true"></span><span><?php esc_html_e('Margin', 'ithemeland-free-gifts-for-woo'); ?></span></summary><fieldset class="wgb-component-theme-group wgb-settings-accordion-body">
                                        
                                        <div class="wgb-component-fields-grid wgb-component-fields-grid--four">
                                            <?php foreach (['top', 'right', 'bottom', 'left'] as $itfreegift_margin_side): ?>
                                                <div class="wgb-offer-appearance-field"><label><?php echo esc_html(sprintf(__('Margin %s', 'ithemeland-free-gifts-for-woo'), ucfirst($itfreegift_margin_side))); ?></label><div class="wgb-offer-input-with-unit"><input type="number" min="-200" max="500" name="rule[<?php echo esc_attr($itfreegift_rule_id); ?>][product_badge][margin_<?php echo esc_attr($itfreegift_margin_side); ?>]" value="<?php echo isset($itfreegift_rule_item['product_badge']['margin_' . $itfreegift_margin_side]) ? esc_attr($itfreegift_rule_item['product_badge']['margin_' . $itfreegift_margin_side]) : '0'; ?>"><span>px</span></div></div>
                                            <?php endforeach; ?>
                                        </div>
                                    </fieldset></details><details class="wgb-editor-advanced-group wgb-settings-accordion" open><summary><span class="dashicons dashicons-admin-generic" aria-hidden="true"></span><span><?php esc_html_e('Advanced', 'ithemeland-free-gifts-for-woo'); ?></span></summary><fieldset class="wgb-component-theme-group wgb-component-theme-group--advanced wgb-settings-accordion-body">
                                        
                                        <div class="wgb-component-fields-grid wgb-component-fields-grid--advanced">
                                            <div class="wgb-offer-appearance-field"><label><?php esc_html_e('CSS Class', 'ithemeland-free-gifts-for-woo'); ?></label><input type="text" name="rule[<?php echo esc_attr($itfreegift_rule_id); ?>][product_badge][css_class]" value="<?php echo isset($itfreegift_rule_item['product_badge']['css_class']) ? esc_attr($itfreegift_rule_item['product_badge']['css_class']) : ''; ?>" placeholder="my-badge-class"></div>
                                            <div class="wgb-offer-appearance-field"><label><?php esc_html_e('Custom CSS', 'ithemeland-free-gifts-for-woo'); ?></label><textarea name="rule[<?php echo esc_attr($itfreegift_rule_id); ?>][product_badge][custom_css]" rows="3" placeholder="text-decoration: underline;"><?php echo isset($itfreegift_rule_item['product_badge']['custom_css']) ? esc_textarea($itfreegift_rule_item['product_badge']['custom_css']) : ''; ?></textarea><small><?php esc_html_e('CSS declarations only; applied to this badge.', 'ithemeland-free-gifts-for-woo'); ?></small></div>
                                        </div>
                                    </fieldset></details></div></div><div class="wgb-editor-footer"><span><?php esc_html_e('Changes update the live preview.', 'ithemeland-free-gifts-for-woo'); ?></span><button type="button" class="wgb-editor-reset"><?php esc_html_e('Reset Badge Settings', 'ithemeland-free-gifts-for-woo'); ?></button></div></div><?php include WGBL_VIEWS_DIR . 'offer_rules/badge-preview.php'; ?></div>
                    </section>