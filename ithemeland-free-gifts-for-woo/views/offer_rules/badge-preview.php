<?php
defined('ABSPATH') || exit;
$badge_preview = array_merge([
    'text' => __('Free Gift Available', 'ithemeland-free-gifts-for-woo'),
    'bg_color' => '#e83e8c', 'text_color' => '#ffffff', 'icon_gap' => 5,
    'font_family' => 'inherit', 'font_size' => 12, 'font_weight' => '600',
    'line_height' => 1.5, 'letter_spacing' => 0, 'text_transform' => 'none',
    'border_style' => 'default', 'border_width' => 1, 'border_color' => '#e83e8c',
    'box_shadow' => 'none', 'custom_css' => '',
], $itfreegift_rule_item['product_badge'] ?? []);
$badge_preview_fonts = ['inherit'=>'inherit', 'system'=>'system-ui, sans-serif', 'arial'=>'Arial, sans-serif', 'helvetica'=>'Helvetica, Arial, sans-serif', 'verdana'=>'Verdana, sans-serif', 'tahoma'=>'Tahoma, sans-serif', 'georgia'=>'Georgia, serif', 'times'=>'"Times New Roman", serif'];
$badge_preview_shadows = ['none'=>'none', 'soft'=>'0 2px 4px rgba(0,0,0,.10)', 'medium'=>'0 4px 12px rgba(0,0,0,.16)', 'strong'=>'0 8px 24px rgba(0,0,0,.24)'];
$badge_preview_style = '--wgb-product-badge-bg:' . $badge_preview['bg_color'] . ';--wgb-product-badge-color:' . $badge_preview['text_color'] . ';--wgb-product-badge-icon-gap:' . (float) $badge_preview['icon_gap'] . 'px;';
$badge_preview_style .= 'font-family:' . ($badge_preview_fonts[$badge_preview['font_family']] ?? 'inherit') . ';font-size:' . (float) $badge_preview['font_size'] . 'px;font-weight:' . $badge_preview['font_weight'] . ';line-height:' . (float) $badge_preview['line_height'] . ';letter-spacing:' . (float) $badge_preview['letter_spacing'] . 'px;text-transform:' . $badge_preview['text_transform'] . ';';
$badge_preview_style .= '--wgb-product-badge-box-shadow:' . ($badge_preview_shadows[$badge_preview['box_shadow']] ?? 'none') . ';';
foreach (['top', 'right', 'bottom', 'left'] as $badge_preview_side) {
    $badge_preview_style .= '--wgb-product-badge-margin-' . $badge_preview_side . ':' . (float) ($badge_preview['margin_' . $badge_preview_side] ?? 0) . 'px;';
}
if ($badge_preview['border_style'] !== 'default') {
    $badge_preview_style .= '--wgb-product-badge-border:' . ($badge_preview['border_style'] === 'none' ? 'none' : (float) $badge_preview['border_width'] . 'px ' . $badge_preview['border_style'] . ' ' . $badge_preview['border_color']) . ';';
}
$badge_preview_style .= $badge_preview['custom_css'];
$badge_preview_icon = $itfreegift_badge_icon === 'custom' ? $itfreegift_badge_custom_icon_url : (ctype_digit($itfreegift_badge_icon) && (int) $itfreegift_badge_icon >= 1 && (int) $itfreegift_badge_icon <= 12 ? WGBL_IMAGES_URL . 'gift_icons/' . $itfreegift_badge_icon . '.png' : '');
$badge_preview_palettes = ['signature'=>'Signature', 'ocean'=>'Ocean Blue', 'emerald'=>'Emerald', 'sunset'=>'Sunset', 'midnight'=>'Midnight Gold', 'custom'=>'Custom'];
?>
<div class="wgb-editor-preview" data-badge-device="desktop">
    <header class="wgb-editor-preview-header"><strong><?php esc_html_e('Live Preview', 'ithemeland-free-gifts-for-woo'); ?></strong><div class="wgb-badge-preview-devices" role="group" aria-label="Preview device"><button type="button" data-badge-device="desktop" aria-pressed="true"><?php esc_html_e('Desktop', 'ithemeland-free-gifts-for-woo'); ?></button><button type="button" data-badge-device="tablet" aria-pressed="false"><?php esc_html_e('Tablet', 'ithemeland-free-gifts-for-woo'); ?></button><button type="button" data-badge-device="mobile" aria-pressed="false"><?php esc_html_e('Mobile', 'ithemeland-free-gifts-for-woo'); ?></button></div><span class="wgb-editor-current"><?php echo esc_html__($badge_preview_palettes[$wgb_component_palette] ?? 'Custom', 'ithemeland-free-gifts-for-woo'); ?> · <?php echo esc_html($itfreegift_badge_styles[$itfreegift_badge_style]); ?></span></header>
    <div class="wgb-editor-shop">
        <div class="wgb-editor-shop-header wgb-editor-shop-muted"><strong>STUDIO STORE</strong><span>Shop · Collections · About</span></div>
        <div class="wgb-editor-shop-heading wgb-editor-shop-muted"><small>THE EVERYDAY COLLECTION</small><h3><?php esc_html_e('Shop', 'ithemeland-free-gifts-for-woo'); ?></h3></div>
        <div class="wgb-editor-shop-products">
            <?php foreach (['Wireless Headphones', 'Ceramic Coffee Mug', 'Leather Wallet'] as $badge_preview_index => $badge_preview_title):
                $badge_preview_active = $badge_preview_index === 1;
                $badge_preview_position = $badge_preview_active ? '0 0' : ($badge_preview_index === 0 ? 50 : $badge_preview_index % 3 * 50) . '% ' . ($badge_preview_index > 2 ? '100%' : '0');
            ?>
                <article class="<?php echo $badge_preview_active ? 'wgb-editor-product' : 'wgb-editor-shop-product wgb-editor-shop-muted'; ?>">
                    <div class="wgb-editor-product-image">
                        <div class="wgb-editor-product-photo" style="background-image:url('<?php echo esc_url(WGBL_IMAGES_URL . 'product-preview-grid.webp'); ?>');background-position:<?php echo esc_attr($badge_preview_position); ?>"></div>
                        <?php if ($badge_preview_active): ?>
                            <span class="wgb-product-badge wgb-product-badge--style-<?php echo esc_attr($itfreegift_badge_style); ?> wgb-product-badge--position-<?php echo esc_attr($itfreegift_badge_position); ?> wgb-product-badge--icon-position-<?php echo esc_attr($itfreegift_badge_icon_position); ?> wgb-product-badge--text-align-<?php echo esc_attr($itfreegift_badge_text_align); ?><?php echo $badge_preview['border_style'] !== 'default' ? ' wgb-product-badge--custom-border' : ''; ?>" style="<?php echo esc_attr($badge_preview_style); ?>">
                                <span class="wgb-product-badge__content"><img class="wgb-product-badge__icon" alt="" aria-hidden="true" <?php if ($badge_preview_icon): ?>src="<?php echo esc_url($badge_preview_icon); ?>"<?php else: ?>style="display:none"<?php endif; ?>><span class="wgb-product-badge__text"><?php echo esc_html($badge_preview['text']); ?></span></span>
                            </span>
                        <?php endif; ?>
                    </div>
                    <div class="wgb-editor-product-info"><h4><?php echo esc_html__($badge_preview_title, 'ithemeland-free-gifts-for-woo'); ?></h4><p>$32.00</p><span class="wgb-editor-cart"><?php esc_html_e('Add to cart', 'ithemeland-free-gifts-for-woo'); ?></span></div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</div>
