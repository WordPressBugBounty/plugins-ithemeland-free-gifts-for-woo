<?php
defined('ABSPATH') || exit;
// The select is captured from the trusted view so field names/values stay identical.
$wgb_palette_catalog = $wgb_palette_catalog ?? json_decode(file_get_contents(__DIR__ . '/palette-data.json'), true);
preg_match_all('/<option\b([^>]*)>(.*?)<\/option>/s', $wgb_palette_select, $wgb_palette_options, PREG_SET_ORDER);
$wgb_palette_source = preg_replace('/class="/', 'class="wgb-palette-source ', $wgb_palette_select, 1);
$wgb_palette_source = str_replace('<select ', '<select aria-hidden="true" tabindex="-1" ', $wgb_palette_source);
$wgb_palette_type = $wgb_palette_type ?? 'gift';
$wgb_palette_extra = ['floating'=>' wgb-widget-button-palettes','panel'=>' wgb-gift-panel-palettes','promotion-popup'=>' wgb-promotion-popup-palettes'][$wgb_palette_type] ?? '';
$wgb_palette_prefix = $wgb_palette_type === 'floating' ? 'floating_gift_widget_' : 'floating_gift_panel_';
$wgb_palette_color_keys = [
    'accent'=>['accent_color',$wgb_palette_prefix.'accent_color',$wgb_palette_prefix.'background_color','link_color','border_color'],
    'background'=>['container_background','modal_background','background_color','background','bg_color',$wgb_palette_prefix.'background_color'],
    'surface'=>['item_background','card_background','background_color',$wgb_palette_prefix.'background_color'],
    'ink'=>['text_color',$wgb_palette_prefix.'title_color',$wgb_palette_prefix.'icon_color'],
    'border'=>['border_color',$wgb_palette_prefix.'border_color','background_color_2'],
    'button'=>['button_background',$wgb_palette_prefix.'button_background_color','accent_color','link_color','bg_color'],
    'buttonText'=>['button_text_color',$wgb_palette_prefix.'button_text_color','text_color'],
    'widgetEnd'=>['floating_gift_widget_background_color_2','floating_gift_widget_background_color'],
    'widgetIcon'=>['floating_gift_widget_icon_color'], 'badge'=>['floating_gift_widget_badge_background_color'],
    'badgeText'=>['floating_gift_widget_badge_text_color'], 'promoIcon'=>['icon_color','accent_color'],
    'panelMuted'=>['floating_gift_panel_text_color'], 'panelSeparator'=>['floating_gift_panel_separator_color'],
    'panelButtonBorder'=>['floating_gift_panel_button_border_color'],
];
$wgb_palette_fallbacks = ['accent'=>'#7546ef','background'=>'#f1eaff','surface'=>'#ffffff','ink'=>'#28203c','border'=>'#d8c7fc','button'=>'#7546ef','buttonText'=>'#ffffff','widgetEnd'=>'#5129d6','widgetIcon'=>'#ffffff','badge'=>'#ff0080','badgeText'=>'#ffffff','promoIcon'=>'#7546ef','panelMuted'=>'#81738f','panelSeparator'=>'#eee7ff','panelButtonBorder'=>'#6842ff'];
?>
<span class="wgb-palette-host" style="display:block;width:100%">
<?php echo $wgb_palette_source; // Trusted select rendered by the view. ?>
<span class="wgb-palette-grid<?php echo esc_attr($wgb_palette_extra); ?>" role="radiogroup" aria-label="<?php esc_attr_e('Color Palette', 'ithemeland-free-gifts-for-woo'); ?>">
<?php foreach ($wgb_palette_options as $wgb_palette_option):
    preg_match('/value="([^"]*)"/', $wgb_palette_option[1], $wgb_palette_match);
    $wgb_palette_key = html_entity_decode($wgb_palette_match[1] ?? '', ENT_QUOTES, 'UTF-8');
    $wgb_palette_name = html_entity_decode(strip_tags($wgb_palette_option[2]), ENT_QUOTES, 'UTF-8');
    $wgb_palette_selected = (bool) preg_match('/\bselected\b/', $wgb_palette_option[1]);
    $wgb_palette_custom = $wgb_palette_key === 'custom';
    $wgb_palette_style = '';
    $wgb_palette_values = $wgb_palette_maps[$wgb_palette_key] ?? [];
    foreach ($wgb_palette_color_keys as $wgb_palette_property => $wgb_palette_candidates) {
        $wgb_palette_color = $wgb_palette_fallbacks[$wgb_palette_property];
        foreach ($wgb_palette_candidates as $wgb_palette_candidate) {
            if (preg_match('/^#[a-f0-9]{6}$/i', (string) ($wgb_palette_values[$wgb_palette_candidate] ?? ''))) { $wgb_palette_color = $wgb_palette_values[$wgb_palette_candidate]; break; }
        }
        $wgb_palette_style .= '--wgb-pc-' . $wgb_palette_property . ':' . $wgb_palette_color . ';';
    }
    $wgb_palette_style .= '--wgb-pc-widgetAngle:' . (float) ($wgb_palette_values['floating_gift_widget_gradient_angle'] ?? 145) . 'deg;';
?>
<button type="button" class="wgb-palette-card<?php echo $wgb_palette_custom ? ' is-custom' : ''; ?><?php echo $wgb_palette_selected ? ' is-selected' : ''; ?>" role="radio" data-palette="<?php echo esc_attr($wgb_palette_key); ?>" aria-label="<?php echo esc_attr($wgb_palette_name); ?>" aria-checked="<?php echo $wgb_palette_selected ? 'true' : 'false'; ?>" tabindex="<?php echo $wgb_palette_selected ? '0' : '-1'; ?>" style="<?php echo esc_attr($wgb_palette_style); ?>">
<span class="wgb-palette-sample" aria-hidden="true"><?php if ($wgb_palette_custom): ?><span class="wgb-pc-wheel"></span><small><?php esc_html_e('Make it your own', 'ithemeland-free-gifts-for-woo'); ?></small><?php else: echo $wgb_palette_catalog['miniatures'][$wgb_palette_type] ?? ''; endif; // Static presentation markup from the bundled palette library. ?></span>
<span class="wgb-palette-name"><strong><?php echo esc_html($wgb_palette_name); ?></strong><span class="wgb-palette-check" aria-hidden="true">✓</span></span>
<?php if ($wgb_palette_custom): ?><small class="wgb-palette-custom-hint"><?php esc_html_e('Set each color individually', 'ithemeland-free-gifts-for-woo'); ?></small><?php else: ?><span class="wgb-palette-swatches" aria-hidden="true"><i></i><i></i><i></i><i></i></span><?php endif; ?>
</button>
<?php endforeach; ?>
</span></span>
