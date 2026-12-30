<?php

namespace ITFreeGift\classes\admin\catalog;

defined('ABSPATH') || exit;

class Gift_Notice_Appearance
{
    public static function defaults()
    {
        return \ITFreeGift\classes\admin\catalog\Signature_Palette::apply([
            'enabled' => 'false', 'background' => '#f7f6f7', 'text_color' => '#515151',
            'link_color' => '#2c3338', 'link_hover_color' => '#6842d8', 'border_color' => '#6842d8',
            'color_preset' => 'signature',
            'border_width' => 0, 'border_radius' => 4, 'padding_y' => 16, 'padding_x' => 24,
            'max_width' => 100, 'max_width_unit' => '%', 'text_align' => 'left',
            'font_size' => 15, 'font_weight' => 400, 'line_height' => 1.5,
            'icon' => 'none', 'custom_icon_id' => 0, 'icon_position' => 'left',
            'icon_size' => 30, 'icon_gap' => 12, 'icon_color' => '#6842d8',
            'shadow_color' => '#000000', 'shadow_opacity' => 8, 'shadow_y' => 4, 'shadow_blur' => 16,
        ], 'notice');
    }

    public static function get($settings, $context)
    {
        $saved = $settings['gift_notice_appearance'][$context] ?? [];
        return self::sanitize(is_array($saved) ? $saved : []);
    }

    public static function palettes()
    {
        $keys = ['background','text_color','link_color','link_hover_color','border_color','icon_color','shadow_color'];
        $palettes = ['signature' => array_intersect_key(self::defaults(), array_flip($keys))];
        foreach ([
            'ocean' => ['#f4faff','#102a43','#1687d9','#0b6e69','#d4e6f2','#1687d9','#163a5f'],
            'emerald' => ['#f4fbf7','#12372a','#18a66a','#117a4f','#d4e9dd','#18a66a','#164c36'],
            'sunset' => ['#fff8f5','#3b1f1a','#f06449','#b33b69','#f1d9d1','#f06449','#73372b'],
            'midnight' => ['#171724','#f7f4ff','#e8b84a','#ffd873','#3b3b50','#e8b84a','#000000'],
        ] as $name => $colors) {
            $palettes[$name] = array_combine($keys, $colors);
        }
        return $palettes;
    }

    public static function sanitize($values)
    {
        $d = self::defaults();
        $values = is_array($values) ? $values : [];
        $out = [];
        $out['enabled'] = (($values['enabled'] ?? 'false') === 'true') ? 'true' : 'false';
        foreach (['background','text_color','link_color','link_hover_color','border_color','icon_color','shadow_color'] as $key) {
            $value = sanitize_text_field($values[$key] ?? $d[$key]);
            $out[$key] = sanitize_hex_color($value) ?: $d[$key];
        }
        $palettes = self::palettes();
        $preset = $values['color_preset'] ?? null;
        // Preserve existing customized colors when upgrading older settings.
        if (!is_string($preset) || (!isset($palettes[$preset]) && $preset !== 'custom')) {
            $preset = 'signature';
            foreach ($palettes['signature'] as $key => $color) {
                if ($out[$key] !== $color) {
                    $preset = 'custom';
                    break;
                }
            }
        }
        $out['color_preset'] = $preset;
        if ($preset !== 'custom') {
            $out = array_merge($out, $palettes[$preset]);
        }
        $ranges = ['border_width'=>[0,12], 'border_radius'=>[0,80], 'padding_y'=>[0,80], 'padding_x'=>[0,100], 'max_width'=>[1,2000], 'font_size'=>[10,50], 'font_weight'=>[100,900], 'line_height'=>[1,3], 'custom_icon_id'=>[0,PHP_INT_MAX], 'icon_size'=>[12,120], 'icon_gap'=>[0,60], 'shadow_opacity'=>[0,100], 'shadow_y'=>[-30,50], 'shadow_blur'=>[0,100]];
        foreach ($ranges as $key => $range) {
            $number = is_numeric($values[$key] ?? null) ? (float) $values[$key] : $d[$key];
            $out[$key] = max($range[0], min($range[1], $number));
        }
        $max_width_unit = $values['max_width_unit'] ?? $d['max_width_unit'];
        $text_align = $values['text_align'] ?? $d['text_align'];
        $icon_position = $values['icon_position'] ?? $d['icon_position'];
        $out['max_width_unit'] = in_array($max_width_unit, ['px','%'], true) ? $max_width_unit : $d['max_width_unit'];
        $out['text_align'] = in_array($text_align, ['left','center','right'], true) ? $text_align : $d['text_align'];
        $out['icon_position'] = in_array($icon_position, ['left','right','top'], true) ? $icon_position : $d['icon_position'];
        $icon = sanitize_text_field($values['icon'] ?? 'none');
        $out['icon'] = ($icon === 'none' || $icon === 'default' || $icon === 'custom' || preg_match('/^(?:[1-9]|1[0-2])$/', $icon)) ? $icon : 'none';
        return array_merge($out, \ITFreeGift\classes\admin\catalog\Appearance_Typography::sanitize($values));
    }

    public static function enabled($settings, $context)
    {
        return self::get($settings, $context)['enabled'] === 'true';
    }

    public static function icon_url($appearance)
    {
        if ($appearance['icon'] === 'custom' && !empty($appearance['custom_icon_id'])) {
            return wp_get_attachment_image_url((int) $appearance['custom_icon_id'], 'thumbnail') ?: '';
        }
        if (preg_match('/^(?:[1-9]|1[0-2])$/', (string) $appearance['icon'])) {
            return WGBL_IMAGES_URL . 'gift_icons/' . $appearance['icon'] . '.png';
        }
        return '';
    }

    private static function rgba($hex, $opacity)
    {
        $hex = ltrim((string) $hex, '#');
        if (strlen($hex) !== 6) return 'rgba(0,0,0,0.08)';
        return sprintf('rgba(%d,%d,%d,%.3f)', hexdec(substr($hex,0,2)), hexdec(substr($hex,2,2)), hexdec(substr($hex,4,2)), max(0,min(100,(float)$opacity))/100);
    }

    public static function render($message, $settings, $context)
    {
        $a = self::get($settings, $context);
        if ($a['enabled'] !== 'true') return '';
        $direction = $a['icon_position'] === 'right' ? 'row-reverse' : ($a['icon_position'] === 'top' ? 'column' : 'row');
        $shadow = self::rgba($a['shadow_color'], $a['shadow_opacity']) . ' 0px ' . $a['shadow_y'] . 'px ' . $a['shadow_blur'] . 'px';
        $style = '--wgb-notice-bg:' . $a['background'] . ';--wgb-notice-text:' . $a['text_color'] . ';--wgb-notice-link:' . $a['link_color'] . ';--wgb-notice-link-hover:' . $a['link_hover_color'] . ';--wgb-notice-border:' . $a['border_color'] . ';--wgb-notice-border-width:' . $a['border_width'] . 'px;--wgb-notice-radius:' . $a['border_radius'] . 'px;--wgb-notice-py:' . $a['padding_y'] . 'px;--wgb-notice-px:' . $a['padding_x'] . 'px;--wgb-notice-max:' . $a['max_width'] . $a['max_width_unit'] . ';--wgb-notice-align:' . $a['text_align'] . ';--wgb-notice-font-size:' . $a['font_size'] . 'px;--wgb-notice-weight:' . $a['font_weight'] . ';--wgb-notice-line:' . $a['line_height'] . ';--wgb-notice-direction:' . $direction . ';--wgb-notice-icon-size:' . $a['icon_size'] . 'px;--wgb-notice-gap:' . $a['icon_gap'] . 'px;--wgb-notice-icon-color:' . $a['icon_color'] . ';--wgb-notice-shadow:' . $shadow . ';';
        $icon = '';
        $url = self::icon_url($a);
        if ($url) $icon = '<span class="wgb-gift-notice__icon"><img src="' . esc_url($url) . '" alt=""></span>';
        elseif ($a['icon'] === 'default') $icon = '<span class="wgb-gift-notice__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 7h-2.2A3 3 0 0 0 12 5.7 3 3 0 0 0 6.2 7H4a2 2 0 0 0-2 2v2h9V9h2v2h9V9a2 2 0 0 0-2-2Zm-12 0a1 1 0 1 1 2-0.1V7H8Zm6 0v-0.1A1 1 0 1 1 16 7h-2ZM2 13h9v9H4a2 2 0 0 1-2-2v-7Zm11 0h9v7a2 2 0 0 1-2 2h-7v-9Z"/></svg></span>';
        $style .= \ITFreeGift\classes\admin\catalog\Appearance_Typography::style($a);
        return '<div class="woocommerce-info wgb-custom-notice wgb-gift-notice wgb-gift-notice--' . esc_attr($context) . '" role="status" style="' . esc_attr($style) . '">' . $icon . '<div class="wgb-gift-notice__message">' . wp_kses_post($message) . '</div></div>';
    }
}
