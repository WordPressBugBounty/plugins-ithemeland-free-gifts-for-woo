<?php

namespace ITFreeGift\classes\admin\catalog;

defined('ABSPATH') || exit;

/**
 * Promotion-only theme registry. An absent theme value always resolves to
 * classic so updating the plugin cannot change an existing storefront.
 */
class Promotion_Theme_Registry
{
    public static function display_types()
    {
        return [
            'notice' => __('Notice', 'ithemeland-free-gifts-for-woo'),
            'popup' => __('Popup', 'ithemeland-free-gifts-for-woo'),
            'progressbar' => __('Progress Bar', 'ithemeland-free-gifts-for-woo'),
        ];
    }

    public static function themes()
    {
        return [
            'classic' => ['label' => __('Classic', 'ithemeland-free-gifts-for-woo'), 'legacy' => true],
            'modern' => ['label' => __('Modern', 'ithemeland-free-gifts-for-woo'), 'legacy' => false],
            'minimal' => ['label' => __('Minimal', 'ithemeland-free-gifts-for-woo'), 'legacy' => false],
            'gradient' => ['label' => __('Gradient', 'ithemeland-free-gifts-for-woo'), 'legacy' => false],
            'bold' => ['label' => __('Bold', 'ithemeland-free-gifts-for-woo'), 'legacy' => false],
            'progress_popup' => ['label' => __('Progress Popup', 'ithemeland-free-gifts-for-woo'), 'legacy' => false],
        ];
    }

    public static function customizable_slugs()
    {
        return ['modern', 'minimal', 'gradient', 'bold', 'progress_popup'];
    }

    public static function customizable_slugs_for_type($type)
    {
        return self::normalize_type($type) === 'popup'
            ? ['modern', 'minimal', 'gradient', 'progress_popup']
            : ['modern', 'minimal', 'gradient', 'bold'];
    }

    public static function theme_label($type, $theme)
    {
        $type = self::normalize_type($type);
        $theme = self::normalize_theme($theme);
        if ($type === 'popup' && in_array($theme, ['bold', 'progress_popup'], true)) {
            return __('Progress Popup', 'ithemeland-free-gifts-for-woo');
        }
        $themes = self::themes();
        return $themes[$theme]['label'];
    }

    public static function popup_has_progress($type, $theme)
    {
        return self::normalize_type($type) === 'popup' && self::normalize_theme($theme) === 'progress_popup';
    }

    public static function normalize_type($type)
    {
        $type = sanitize_key((string) $type);
        return array_key_exists($type, self::display_types()) ? $type : 'notice';
    }

    public static function normalize_theme($theme)
    {
        $theme = sanitize_key((string) $theme);
        return array_key_exists($theme, self::themes()) ? $theme : 'classic';
    }

    public static function selected($settings, $type)
    {
        $type = self::normalize_type($type);
        // Deliberately no non-classic default: this is the upgrade-safety gate.
        $theme = self::normalize_theme($settings['promotion']['themes'][$type] ?? 'classic');
        // Version 4.2.35 briefly used the shared "bold" key for this Popup-only
        // design. Resolve it to the independent key without losing its settings.
        return $type === 'popup' && $theme === 'bold' ? 'progress_popup' : $theme;
    }

    public static function is_customizable($theme)
    {
        return in_array(self::normalize_theme($theme), self::customizable_slugs(), true);
    }

    public static function defaults($type, $theme)
    {
        $type = self::normalize_type($type);
        $theme = self::normalize_theme($theme);
        $defaults = [
            'color_preset' => 'signature',
            'background_color' => '#ffffff', 'background_color_2' => '#f4f1ff',
            'accent_color' => '#6544e8', 'text_color' => '#191724', 'border_color' => '#ded9ee',
            'icon_color' => '#6544e8', 'shadow_color' => '#23184d', 'shadow_opacity' => 16,
            'border_width' => 0, 'border_radius' => 14, 'padding_y' => 16, 'padding_x' => 18,
            'margin_top' => $type === 'progressbar' ? 20 : 0, 'margin_right' => 0,
            'margin_bottom' => $type === 'progressbar' ? 20 : 0, 'margin_left' => 0,
            'popup_max_width' => 680, 'popup_max_width_unit' => 'px', 'max_width' => 100, 'max_width_unit' => 'percent', 'font_size' => 15, 'icon_size' => 28,
            'icon' => '1', 'custom_icon_id' => 0, 'icon_gap' => 12, 'icon_position' => 'left',
            'alignment' => 'left', 'show_icon' => 'true', 'animation' => 'fade',
            'popup_overlay_opacity' => 55, 'progress_height' => 10,
            'products_heading' => __('You are close to a free gift!', 'ithemeland-free-gifts-for-woo'),
            'products_tagline' => __('Choose your favorite gift!', 'ithemeland-free-gifts-for-woo'),
            'products_layout_version' => 'neutral_v1', 'products_defaults_version' => 'cards_v2',
            'products_image_background' => 'transparent', 'products_card_color_mode' => 'auto', 'products_panel_color' => '#ffffff', 'products_card_color' => '#f4efff',
            'products_footer_color' => '#ffffff', 'products_name_color' => '#20283a',
            'products_nav_color' => '#ffffff', 'products_border_color' => '#e7e8ee',
            'products_shadow_color' => '#d9dbe3', 'products_shadow_opacity' => 28,
            'products_desktop_columns' => 3, 'products_tablet_columns' => 2, 'products_mobile_columns' => 1,
            'products_image_height' => 96, 'products_card_radius' => 10, 'products_gap' => 10,
            'products_show_names' => 'true', 'products_enabled' => 'false',
            'products_layout' => 'cards', 'products_image_position' => 'left', 'products_image_fit' => 'contain',
            'products_padding' => 12, 'products_border_width' => 1, 'products_font_size' => 13,
            'products_font_weight' => 500, 'products_section_gap' => 16, 'products_image_radius' => 6,
        ];
        if ($theme === 'minimal') {
            $defaults = array_merge($defaults, ['background_color_2' => '#ffffff', 'shadow_opacity' => 0, 'border_radius' => 8, 'accent_color' => '#27232f']);
        } elseif ($theme === 'gradient') {
            $defaults = array_merge($defaults, ['background_color' => '#7048e8', 'background_color_2' => '#d63384', 'text_color' => '#ffffff', 'border_color' => '#7048e8', 'icon_color' => '#ffffff']);
        } elseif ($theme === 'progress_popup' && $type === 'popup') {
            $defaults = array_merge($defaults, ['background_color' => '#ffffff', 'background_color_2' => '#f4f1ff', 'accent_color' => '#6544e8', 'text_color' => '#191724', 'border_color' => '#ded9ee', 'icon_color' => '#6544e8', 'border_radius' => 14, 'font_size' => 15]);
        } elseif ($theme === 'bold') {
            $defaults = array_merge($defaults, ['background_color' => '#17141f', 'background_color_2' => '#17141f', 'accent_color' => '#ffcc33', 'text_color' => '#ffffff', 'border_color' => '#17141f', 'icon_color' => '#ffcc33', 'border_radius' => 4, 'font_size' => 17]);
        }
        if ($type === 'popup') {
            $defaults['padding_y'] = 28;
            $defaults['padding_x'] = 30;
            $defaults['border_width'] = 0;
        }
        return \ITFreeGift\classes\admin\catalog\Signature_Palette::apply(array_merge($defaults, \ITFreeGift\classes\admin\catalog\Appearance_Typography::defaults()), 'promotion', $theme);
    }

    public static function product_card_color($preset)
    {
        $colors = ['signature'=>'#f4efff','ocean'=>'#eaf6ff','emerald'=>'#eaf8f0','sunset'=>'#fff0e9','midnight'=>'#fff5da','custom'=>'#f6f5fa'];
        return $colors[$preset] ?? $colors['signature'];
    }

    public static function appearance($settings, $type, $theme = null)
    {
        $type = self::normalize_type($type);
        $theme = $theme === null ? self::selected($settings, $type) : self::normalize_theme($theme);
        $defaults = self::defaults($type, $theme);
        $saved = $settings['promotion']['theme_appearance'][$type][$theme] ?? [];
        // Discard values from the unreleased draft carousel and start from the final neutral design.
        if ($type === 'notice' && is_array($saved) && ($saved['products_layout_version'] ?? '') !== 'neutral_v1') {
            foreach (array_keys($saved) as $saved_key) {
                if (strpos((string) $saved_key, 'products_') === 0) unset($saved[$saved_key]);
            }
        }
        if ($type === 'popup' && $theme === 'progress_popup' && empty($saved)) {
            $legacy = $settings['promotion']['theme_appearance']['popup']['bold'] ?? [];
            $saved = is_array($legacy) ? self::migrate_legacy_progress_popup($legacy, $defaults) : [];
        }
        // Apply the requested product-card defaults once to previously saved designs.
        if (is_array($saved) && ($saved['products_defaults_version'] ?? '') !== 'cards_v2') {
            foreach (['products_show_names','products_desktop_columns','products_tablet_columns','products_mobile_columns','products_image_position'] as $key) $saved[$key] = $defaults[$key];
        }
        $appearance = is_array($saved) ? array_merge($defaults, $saved) : $defaults;
        $image_background = (string) ($appearance['products_image_background'] ?? 'transparent');
        $appearance['products_image_background'] = strtolower($image_background) === 'transparent' ? 'transparent' : (sanitize_hex_color($image_background) ?: 'transparent');
        $mode = $saved['products_card_color_mode'] ?? ((isset($saved['products_card_color']) && strtolower($saved['products_card_color']) !== '#ffffff') ? 'custom' : 'auto');
        $appearance['products_card_color_mode'] = $mode === 'custom' ? 'custom' : 'auto';
        if ($appearance['products_card_color_mode'] === 'auto') $appearance['products_card_color'] = self::product_card_color($appearance['color_preset'] ?? 'signature');
        if ($type === 'notice' && !array_key_exists('products_enabled', (array) $saved)) {
            $appearance['products_enabled'] = in_array($settings['promotion']['get_products_template_visibility'] ?? 'false', [true, 'true'], true) ? 'true' : 'false';
        }
        if (is_array($saved) && !empty($saved) && !array_key_exists('color_preset', $saved)) {
            $appearance['color_preset'] = 'custom';
        }
        return \ITFreeGift\classes\admin\catalog\Signature_Palette::apply($appearance, 'promotion', $theme);
    }

    public static function sanitize_themes($themes)
    {
        $themes = is_array($themes) ? $themes : [];
        $result = [];
        foreach (array_keys(self::display_types()) as $type) {
            $result[$type] = self::normalize_theme($themes[$type] ?? 'classic');
        }
        return $result;
    }

    public static function sanitize_appearance($appearance)
    {
        $appearance = is_array($appearance) ? $appearance : [];
        $result = [];
        $colors = ['background_color', 'background_color_2', 'accent_color', 'text_color', 'border_color', 'icon_color', 'shadow_color', 'products_panel_color', 'products_card_color', 'products_footer_color', 'products_name_color', 'products_nav_color', 'products_border_color', 'products_shadow_color'];
        $numbers = [
            'shadow_opacity' => [0, 100], 'border_width' => [0, 10], 'border_radius' => [0, 80],
            'padding_y' => [0, 80], 'padding_x' => [0, 100],
            'margin_top' => [0, 200], 'margin_right' => [0, 200],
            'margin_bottom' => [0, 200], 'margin_left' => [0, 200],
            'font_size' => [10, 36], 'icon_size' => [12, 160], 'icon_gap' => [0, 100], 'popup_overlay_opacity' => [0, 95],
            'progress_height' => [4, 32],
            'products_shadow_opacity' => [0, 100],
            'products_padding' => [0,40], 'products_border_width' => [0,10], 'products_font_size' => [10,28],
            'products_font_weight' => [100,900], 'products_section_gap' => [0,100], 'products_image_radius' => [0,40],
            'products_desktop_columns' => [1, 6], 'products_tablet_columns' => [1, 4], 'products_mobile_columns' => [1, 3],
            'products_image_height' => [50, 220], 'products_card_radius' => [0, 40], 'products_gap' => [0, 40],
        ];
        foreach (array_keys(self::display_types()) as $type) {
            foreach (self::customizable_slugs() as $theme) {
                $defaults = self::defaults($type, $theme);
                $posted = isset($appearance[$type][$theme]) && is_array($appearance[$type][$theme]) ? $appearance[$type][$theme] : [];
                $values = $defaults;
                $preset = isset($posted['color_preset']) ? sanitize_key((string) $posted['color_preset']) : $defaults['color_preset'];
                $values['color_preset'] = in_array($preset, ['signature', 'ocean', 'emerald', 'sunset', 'midnight', 'custom'], true) ? $preset : $defaults['color_preset'];
                foreach ($colors as $field) {
                    $color = isset($posted[$field]) ? sanitize_hex_color((string) $posted[$field]) : '';
                    $values[$field] = $values['color_preset'] === 'signature' && isset($posted['color_preset']) && strpos($field, 'products_') !== 0 ? $defaults[$field] : ($color ?: $defaults[$field]);
                }
                foreach ($numbers as $field => $range) {
                    $value = isset($posted[$field]) && is_numeric($posted[$field]) ? (int) $posted[$field] : (int) $defaults[$field];
                    $values[$field] = max($range[0], min($range[1], $value));
                }
            $values['max_width_unit'] = isset($posted['max_width_unit'])
                ? ($posted['max_width_unit'] === 'percent' ? 'percent' : 'px')
                : $defaults['max_width_unit'];
            $max_width = isset($posted['max_width']) && is_numeric($posted['max_width']) ? (int) $posted['max_width'] : (int) $defaults['max_width'];
            $values['max_width'] = $values['max_width_unit'] === 'percent' ? max(1, min(100, $max_width)) : max(260, min(1600, $max_width));
            $values['popup_max_width_unit'] = ($posted['popup_max_width_unit'] ?? 'px') === 'percent' ? 'percent' : 'px';
            $popup_width = isset($posted['popup_max_width']) && is_numeric($posted['popup_max_width']) ? (int) $posted['popup_max_width'] : 680;
            $values['popup_max_width'] = $values['popup_max_width_unit'] === 'percent' ? max(1, min(100, $popup_width)) : max(260, min(1600, $popup_width));
            $posted_icon = isset($posted['icon']) ? (string) $posted['icon'] : $defaults['icon'];
            $values['icon'] = ($posted_icon === 'none' || $posted_icon === 'custom' || (ctype_digit($posted_icon) && (int) $posted_icon >= 1 && (int) $posted_icon <= 12)) ? $posted_icon : $defaults['icon'];
            $values['custom_icon_id'] = isset($posted['custom_icon_id']) ? absint($posted['custom_icon_id']) : 0;
            $values['icon_position'] = isset($posted['icon_position']) && in_array($posted['icon_position'], ['left', 'right'], true) ? $posted['icon_position'] : $defaults['icon_position'];
                $values['alignment'] = isset($posted['alignment']) && in_array($posted['alignment'], ['left', 'center', 'right'], true) ? $posted['alignment'] : $defaults['alignment'];
                $values['animation'] = isset($posted['animation']) && in_array($posted['animation'], ['none', 'fade', 'slide', 'pulse'], true) ? $posted['animation'] : $defaults['animation'];
                $values['show_icon'] = !empty($posted['show_icon']) && $posted['show_icon'] === 'true' ? 'true' : 'false';
                $values['products_heading'] = isset($posted['products_heading']) ? sanitize_text_field((string) $posted['products_heading']) : $defaults['products_heading'];
                $values['products_tagline'] = isset($posted['products_tagline']) ? sanitize_text_field((string) $posted['products_tagline']) : $defaults['products_tagline'];
                $image_background = trim((string) ($posted['products_image_background'] ?? 'transparent'));
                $values['products_image_background'] = strtolower($image_background) === 'transparent' ? 'transparent' : (sanitize_hex_color($image_background) ?: 'transparent');
                $values['products_layout_version'] = 'neutral_v1';
                $values['products_defaults_version'] = 'cards_v2';
                $values['products_enabled'] = ($posted['products_enabled'] ?? 'false') === 'true' ? 'true' : 'false';
                foreach (['products_layout' => ['cards','carousel'], 'products_image_position' => ['top','left'], 'products_image_fit' => ['contain','cover']] as $key => $options) {
                    $values[$key] = isset($posted[$key]) && in_array($posted[$key], $options, true) ? $posted[$key] : $defaults[$key];
                }
                $values['products_show_names'] = !empty($posted['products_show_names']) && $posted['products_show_names'] === 'true' ? 'true' : 'false';
                $mode = $posted['products_card_color_mode'] ?? ((isset($posted['products_card_color']) && strtolower($posted['products_card_color']) !== '#ffffff') ? 'custom' : 'auto');
                $values['products_card_color_mode'] = $mode === 'custom' ? 'custom' : 'auto';
                if ($values['products_card_color_mode'] === 'auto') $values['products_card_color'] = self::product_card_color($values['color_preset']);
                $result[$type][$theme] = array_merge($values, \ITFreeGift\classes\admin\catalog\Appearance_Typography::sanitize($posted));
            }
        }
        return $result;
    }

    private static function migrate_legacy_progress_popup($saved, $new_defaults)
    {
        $legacy_defaults = [
            'background_color' => '#17141f', 'background_color_2' => '#17141f',
            'accent_color' => '#ffcc33', 'text_color' => '#ffffff', 'border_color' => '#17141f',
            'icon_color' => '#ffcc33', 'shadow_color' => '#23184d', 'shadow_opacity' => 16,
            'border_width' => 1, 'border_radius' => 4, 'padding_y' => 28, 'padding_x' => 30,
            'max_width' => 560, 'max_width_unit' => 'px', 'font_size' => 17, 'icon_size' => 28,
            'icon' => '1', 'custom_icon_id' => 0, 'icon_gap' => 12, 'icon_position' => 'left',
            'alignment' => 'left', 'show_icon' => 'true', 'animation' => 'fade',
            'popup_overlay_opacity' => 55, 'progress_height' => 10,
        ];
        foreach ($saved as $field => $value) {
            if (array_key_exists($field, $legacy_defaults) && (string) $value === (string) $legacy_defaults[$field] && array_key_exists($field, $new_defaults)) {
                $saved[$field] = $new_defaults[$field];
            }
        }
        return $saved;
    }
}
