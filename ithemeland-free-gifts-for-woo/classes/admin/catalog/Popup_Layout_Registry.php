<?php

namespace ITFreeGift\classes\admin\catalog;

defined('ABSPATH') || exit;

/**
 * Popup-only layout registry. Cart, checkout and shortcode layouts intentionally
 * do not pass through this class.
 */
class Popup_Layout_Registry
{
    public static function all()
    {
        $layouts = [
            'carousel' => ['label' => __('Carousel', 'ithemeland-free-gifts-for-woo'), 'legacy' => true, 'shell' => 'carousel-layout.php', 'items' => 'carousel-items.php'],
            'list' => ['label' => __('List', 'ithemeland-free-gifts-for-woo'), 'legacy' => true, 'shell' => 'list-layout.php', 'items' => 'list-items.php'],
            'grid' => ['label' => __('Grid', 'ithemeland-free-gifts-for-woo'), 'legacy' => true, 'shell' => 'grid-layout.php', 'items' => 'grid-items.php'],
            'carousel_new_1' => ['label' => __('Modern Carousel', 'ithemeland-free-gifts-for-woo'), 'legacy' => false, 'shell' => 'layouts/modern-carousel.php', 'items' => 'layouts/modern-carousel-items.php', 'style' => 'modern-carousel.css', 'script' => 'modern-carousel.js'],
            'grid_new_1' => ['label' => __('Modern Grid', 'ithemeland-free-gifts-for-woo'), 'legacy' => false, 'shell' => 'layouts/modern-grid.php', 'items' => 'layouts/modern-grid-items.php', 'style' => 'modern-grid.css', 'script' => 'modern-grid.js'],
            'list_new_1' => ['label' => __('Modern List', 'ithemeland-free-gifts-for-woo'), 'legacy' => false, 'shell' => 'layouts/modern-list.php', 'items' => 'layouts/modern-list-items.php', 'style' => 'modern-list.css', 'script' => 'modern-list.js'],
        ];
        return apply_filters('itfreegift_popup_layout_registry', $layouts);
    }

    public static function get($layout)
    {
        $layouts = self::all();
        return $layouts[$layout] ?? null;
    }

    public static function normalize($layout, $fallback = 'carousel')
    {
        $layout = sanitize_key((string) $layout);
        return self::get($layout) ? $layout : $fallback;
    }

    public static function customizable_slugs()
    {
        return ['carousel_new_1', 'grid_new_1', 'list_new_1'];
    }

    public static function is_customizable($layout)
    {
        return in_array($layout, self::customizable_slugs(), true);
    }

    public static function defaults($layout)
    {
        $common = [
            'color_preset' => 'signature',
            'heading_text' => __('Choose Your Free Gift', 'ithemeland-free-gifts-for-woo'),
            'description_text' => __('Pick your favorite gift. This offer is available for a limited time!', 'ithemeland-free-gifts-for-woo'),
            'no_thanks_text' => __('No thanks, continue without a gift', 'ithemeland-free-gifts-for-woo'),
            'overlay_color' => '#211638',
            'overlay_opacity' => 40,
            'modal_background' => '#fbf9ff',
            'card_background' => '#ffffff',
            'text_color' => '#302044',
            'muted_color' => '#81738f',
            'accent_color' => '#6842ff',
            'soft_color' => '#eee7ff',
            'border_color' => '#e2d9f5',
            'free_text_color' => '#ffffff',
            'button_background' => '#6842ff',
            'button_text_color' => '#ffffff',
            'button_border_color' => '#6842ff',
            'disabled_background' => '#eeeaf3',
            'disabled_text_color' => '#9a90a8',
            'shadow_color' => '#302044',
            'shadow_opacity' => 12,
            'modal_radius' => 14,
            'card_radius' => 12,
            'image_radius' => 10,
            'content_padding' => 38,
            'item_gap' => 12,
            'heading_size' => 25,
            'title_size' => 16,
            'description_size' => 12,
            'price_size' => 12,
            'icon' => '1',
            'custom_icon_id' => 0,
            'icon_size' => 55,
            'icon_container_size' => 72,
            'desktop_columns' => 3,
            'tablet_columns' => 2,
            'mobile_columns' => 1,
            'button_style' => 'filled',
            'hover_effect' => 'lift',
            'entrance_animation' => 'scale',
            'show_description' => 'true',
        ];
        $common = array_merge($common, \ITFreeGift\classes\admin\catalog\Appearance_Typography::defaults());
        if ($layout === 'carousel_new_1') {
            return array_merge($common, [
                'carousel_nav_hover_background' => '#6842ff',
                'carousel_nav_hover_icon_color' => '#ffffff',
            ]);
        }
        if ($layout === 'grid_new_1') {
            return $common;
        }
        if ($layout === 'list_new_1') {
            return array_merge($common, ['desktop_columns' => 1, 'tablet_columns' => 1, 'mobile_columns' => 1, 'item_gap' => 10]);
        }
        return $common;
    }

    public static function supported_appearance_fields($layout)
    {
        $fields = array_keys(self::defaults($layout));
        if ($layout === 'list_new_1') {
            $fields = array_values(array_diff($fields, ['desktop_columns', 'tablet_columns', 'mobile_columns']));
        }
        return apply_filters('itfreegift_popup_supported_appearance_fields', $fields, $layout);
    }

    /**
     * Sizing constants shared by the frontend renderer and the admin preview.
     * The modal width is derived from the selected column count and the ideal
     * card width; its height remains content-driven and viewport constrained.
     */
    public static function automatic_size_config($layout)
    {
        $layout = self::normalize($layout);
        if ($layout === 'carousel_new_1') return ['card_width' => 200, 'width_extra' => 112];
        if ($layout === 'grid_new_1') return ['card_width' => 220, 'width_extra' => 28];
        return ['card_width' => 720, 'width_extra' => 0];
    }

    public static function automatic_widths($layout, $appearance)
    {
        $config = self::automatic_size_config($layout);
        $padding = max(8, min(80, (int) ($appearance['content_padding'] ?? 38)));
        $gap = max(0, min(60, (int) ($appearance['item_gap'] ?? 12)));
        $widths = [];
        foreach (['desktop', 'tablet', 'mobile'] as $device) {
            $columns = self::is_customizable($layout) && $layout !== 'list_new_1'
                ? max(1, (int) ($appearance[$device . '_columns'] ?? 1))
                : 1;
            $widths[$device] = max(320, min(1400,
                ($config['card_width'] * $columns)
                + ($gap * max(0, $columns - 1))
                + ($padding * 2)
                + $config['width_extra']
            ));
        }
        return $widths;
    }

    public static function appearance($settings, $layout)
    {
        $defaults = self::defaults($layout);
        $saved = $settings['popup_layout_appearance'][$layout] ?? [];
        $appearance = is_array($saved) ? array_merge($defaults, $saved) : $defaults;
        if (is_array($saved) && !empty($saved) && !array_key_exists('color_preset', $saved)) {
            $appearance['color_preset'] = 'custom';
        }
        // Named Signature uses the current palette, including previously saved selections.
        if (($appearance['color_preset'] ?? '') === 'signature') {
            foreach ($defaults as $key => $value) {
                if (is_string($value) && preg_match('/^#[0-9a-f]{6}$/i', $value)) $appearance[$key] = $value;
            }
        }
        return $appearance;
    }

    public static function sanitize_appearance($settings)
    {
        $settings = is_array($settings) ? $settings : [];
        $sanitized = [];
        $colors = ['overlay_color', 'modal_background', 'card_background', 'text_color', 'muted_color', 'accent_color', 'soft_color', 'border_color', 'free_text_color', 'button_background', 'button_text_color', 'button_border_color', 'disabled_background', 'disabled_text_color', 'shadow_color', 'carousel_nav_hover_background', 'carousel_nav_hover_icon_color'];
        $numbers = [
            'overlay_opacity' => [0, 100],
            'shadow_opacity' => [0, 100],
            'modal_radius' => [0, 80],
            'card_radius' => [0, 60],
            'image_radius' => [0, 60],
            'content_padding' => [8, 80],
            'item_gap' => [0, 60],
            'heading_size' => [14, 60],
            'title_size' => [10, 36],
            'description_size' => [9, 28],
            'price_size' => [9, 28],
            'icon_size' => [12, 120],
            'icon_container_size' => [32, 160],
            'desktop_columns' => [1, 5],
            'tablet_columns' => [1, 4],
            'mobile_columns' => [1, 2],
        ];
        foreach (self::customizable_slugs() as $layout) {
            $defaults = self::defaults($layout);
            $posted = isset($settings[$layout]) && is_array($settings[$layout]) ? $settings[$layout] : [];
            $values = $defaults;
            $preset = isset($posted['color_preset']) ? sanitize_key((string) $posted['color_preset']) : $defaults['color_preset'];
            if ($preset === 'violet') $preset = 'emerald';
            $values['color_preset'] = in_array($preset, ['signature', 'ocean', 'emerald', 'sunset', 'midnight', 'custom'], true) ? $preset : $defaults['color_preset'];
            foreach ($colors as $field) {
                if (!array_key_exists($field, $defaults)) continue;
                $color = isset($posted[$field]) && is_scalar($posted[$field]) ? sanitize_hex_color((string) $posted[$field]) : '';
                $values[$field] = $values['color_preset'] === 'signature' && isset($posted['color_preset']) ? $defaults[$field] : ($color ?: $defaults[$field]);
            }
            foreach ($numbers as $field => $range) {
                $value = isset($posted[$field]) && is_numeric($posted[$field]) ? (int) $posted[$field] : (int) $defaults[$field];
                $values[$field] = max($range[0], min($range[1], $value));
            }
            foreach (['heading_text', 'description_text', 'no_thanks_text'] as $field) {
                $values[$field] = isset($posted[$field]) && is_scalar($posted[$field]) ? sanitize_text_field((string) $posted[$field]) : $defaults[$field];
            }
            $posted_icon = isset($posted['icon']) && is_scalar($posted['icon']) ? (string) $posted['icon'] : $defaults['icon'];
            $values['icon'] = ($posted_icon === 'none' || $posted_icon === 'custom' || (ctype_digit($posted_icon) && (int) $posted_icon >= 1 && (int) $posted_icon <= 12)) ? $posted_icon : $defaults['icon'];
            $values['custom_icon_id'] = isset($posted['custom_icon_id']) ? absint($posted['custom_icon_id']) : 0;
            $values['button_style'] = isset($posted['button_style']) && in_array($posted['button_style'], ['filled', 'outline'], true) ? $posted['button_style'] : $defaults['button_style'];
            $values['hover_effect'] = isset($posted['hover_effect']) && in_array($posted['hover_effect'], ['none', 'lift', 'shadow'], true) ? $posted['hover_effect'] : $defaults['hover_effect'];
            $values['entrance_animation'] = isset($posted['entrance_animation']) && in_array($posted['entrance_animation'], ['none', 'fade', 'scale', 'slide-up'], true) ? $posted['entrance_animation'] : $defaults['entrance_animation'];
            $values['show_description'] = (!empty($posted['show_description']) && $posted['show_description'] === 'true') ? 'true' : 'false';
            $sanitized[$layout] = array_merge($values, \ITFreeGift\classes\admin\catalog\Appearance_Typography::sanitize($posted));
        }
        return $sanitized;
    }

    public static function enqueue($layout)
    {
        // Editor sample data never loads storefront assets.
    }
}
