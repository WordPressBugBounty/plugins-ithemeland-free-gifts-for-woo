<?php
namespace ITFreeGift\classes\admin\catalog;
defined('ABSPATH') || exit;
// Read-only colors and example defaults. No preset persistence or storefront hooks.
class ShortcodePreset {
    public static function button_color_defaults()
    {
        $setting = \ITFreeGift\classes\repositories\Setting::get_instance();
        return [
            'text_color' => $setting->get_add_gift_default_color('text_color'),
            'text_color_hover' => $setting->get_add_gift_default_color('text_color_hover'),
            'background' => $setting->get_add_gift_default_color('background'),
            'background_hover' => $setting->get_add_gift_default_color('background_hover'),
            'border_color' => $setting->get_add_gift_default_color('border_color'),
            'border_color_hover' => $setting->get_add_gift_default_color('border_color_hover'),
        ];
    }
    public static function button_colors_from_settings($settings)
    {
        $settings = is_array($settings) ? $settings : [];
        $defaults = self::button_color_defaults();
        $map = [
            'text_color' => 'add_gift_text_color',
            'text_color_hover' => 'add_gift_text_color_hover',
            'background' => 'add_gift_background',
            'background_hover' => 'add_gift_background_hover',
            'border_color' => 'add_gift_border_color',
            'border_color_hover' => 'add_gift_border_color_hover',
        ];
        $colors = [];
        foreach ($map as $key => $legacy_key) {
            $value = isset($settings[$legacy_key]) ? sanitize_hex_color((string) $settings[$legacy_key]) : '';
            $colors[$key] = $value ?: $defaults[$key];
        }
        return $colors;
    }
    public static function sanitize_button_colors($colors, $fallback = [])
    {
        $colors = is_array($colors) ? $colors : [];
        $defaults = array_merge(self::button_color_defaults(), is_array($fallback) ? $fallback : []);
        foreach ($defaults as $key => $default) {
            $value = isset($colors[$key]) ? sanitize_hex_color((string) $colors[$key]) : '';
            $defaults[$key] = $value ?: $default;
        }
        return $defaults;
    }
    public static function offer_defaults()
    {
        return ['bg_color' => '#e2e2e2', 'text_color' => '#000000', 'width' => 100, 'border_radius' => 0, 'icon_size' => 60, 'padding_top' => 10, 'padding_right' => 10, 'padding_bottom' => 10, 'padding_left' => 10, 'icon_position' => 'left', 'text_align' => 'left', 'font_family' => 'inherit', 'font_size' => 14, 'font_weight' => '500', 'line_height' => 1.4, 'letter_spacing' => 0, 'text_transform' => 'none', 'border_style' => 'none', 'border_width' => 0, 'border_color' => '#dcdcde', 'box_shadow' => 'soft', 'icon_gap' => 10, 'margin_top' => 10, 'margin_right' => 0, 'margin_bottom' => 10, 'margin_left' => 0, 'css_class' => '', 'custom_css' => '', 'icon' => 'none', 'custom_icon_id' => 0, 'color_preset' => 'custom'];
    }
}
