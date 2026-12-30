<?php

namespace ITFreeGift\classes\admin\catalog;

defined('ABSPATH') || exit;

class Gift_Layout_Registry
{
    public static function all()
    {
        $layouts = [
            'grid' => ['label' => __('Grid', 'ithemeland-free-gifts-for-woo'), 'template' => 'grid-layout.php', 'legacy' => true],
            'carousel' => ['label' => __('Carousel', 'ithemeland-free-gifts-for-woo'), 'template' => 'carousel-layout.php', 'legacy' => true],
            'datatable' => ['label' => __('Datatable', 'ithemeland-free-gifts-for-woo'), 'template' => 'datatable-layout.php', 'legacy' => true],
            'dropdown' => ['label' => __('Dropdown', 'ithemeland-free-gifts-for-woo'), 'template' => 'dropdown-layout.php', 'legacy' => true],
            'modern-card-grid' => [
                'label' => __('Modern Card Grid', 'ithemeland-free-gifts-for-woo'),
                'template' => 'layouts/modern-card-grid.php',
                'legacy' => false,
                'style' => 'modern-card-grid.css',
                'script' => 'modern-card-grid.js',
            ],
            'horizontal-gift-selector' => [
                'label' => __('Horizontal Gift', 'ithemeland-free-gifts-for-woo'),
                'template' => 'layouts/horizontal-gift-selector.php',
                'legacy' => false,
                'style' => 'horizontal-gift-selector.css',
                'script' => 'horizontal-gift-selector.js',
            ],
            'gift-table' => [
                'label' => __('Gift Table', 'ithemeland-free-gifts-for-woo'),
                'template' => 'layouts/gift-table.php',
                'legacy' => false,
                'style' => 'gift-table.css',
                'script' => 'gift-table.js',
            ],
        ];

        return apply_filters('itfreegift_gift_layout_registry', $layouts);
    }

    public static function get($layout)
    {
        $layouts = self::all();
        return isset($layouts[$layout]) ? $layouts[$layout] : null;
    }

    public static function normalize($layout, $fallback = 'grid')
    {
        $layout = sanitize_key((string) $layout);
        return self::get($layout) ? $layout : $fallback;
    }

    public static function slugs($include_dropdown = true)
    {
        $slugs = array_keys(self::all());
        return $include_dropdown ? $slugs : array_values(array_diff($slugs, ['dropdown']));
    }

    public static function customizable_slugs()
    {
        return ['modern-card-grid', 'horizontal-gift-selector', 'gift-table'];
    }

    public static function is_customizable($layout)
    {
        return in_array($layout, self::customizable_slugs(), true);
    }

    public static function supported_appearance_fields($layout)
    {
        $fields = array_keys(self::defaults($layout));

        if ($layout === 'modern-card-grid') {
            $fields = array_values(array_diff($fields, ['accent_color']));
        }

        if ($layout === 'gift-table') {
            $fields = array_values(array_diff($fields, [
                'desktop_columns',
                'tablet_columns',
                'mobile_columns',
            ]));
        }

        return apply_filters('itfreegift_layout_supported_appearance_fields', $fields, $layout);
    }

    public static function defaults($layout)
    {
        $common = [
            'color_preset' => 'signature',
            'heading_text' => __('Choose your free gift', 'ithemeland-free-gifts-for-woo'),
            'heading_icon' => 'none',
            'heading_custom_icon_id' => 0,
            'heading_icon_background' => '#dff6e5',
            'container_background' => '#ffffff',
            'item_background' => '#ffffff',
            'text_color' => '#171a21',
            'muted_color' => '#6f7580',
            'accent_color' => '#ff514b',
            'free_text_color' => '#21813d',
            'free_background_color' => '#dff6e5',
            'border_color' => '#e4e6ea',
            'button_background' => '#ff514b',
            'button_text_color' => '#ffffff',
            'button_border_color' => '#ff514b',
            'disabled_background' => '#e5e7eb',
            'disabled_text_color' => '#8a9099',
            'shadow_color' => '#141820',
            'shadow_opacity' => 8,
            'container_radius' => 20,
            'item_radius' => 15,
            'image_radius' => 13,
            'item_gap' => 16,
            'item_padding' => 16,
            'heading_size' => 29,
            'title_size' => 17,
            'price_size' => 15,
            'desktop_columns' => 4,
            'tablet_columns' => 2,
            'mobile_columns' => 1,
            'button_style' => 'outline',
            'hover_effect' => 'lift',
            'show_description' => 'false',
        ];

        $common = array_merge($common, \ITFreeGift\classes\admin\catalog\Appearance_Typography::defaults());
        if ($layout === 'horizontal-gift-selector') {
            return \ITFreeGift\classes\admin\catalog\Signature_Palette::apply(array_merge($common, [
                'heading_icon' => 'default',
                'container_background' => '#fbfaf7',
                'accent_color' => '#1859df',
                'button_background' => '#1859df',
                'button_text_color' => '#ffffff',
                'button_border_color' => '#1859df',
                'desktop_columns' => 2,
                'tablet_columns' => 1,
                'button_style' => 'filled',
                'show_description' => 'true',
            ]), 'gift');
        }

        if ($layout === 'gift-table') {
            return \ITFreeGift\classes\admin\catalog\Signature_Palette::apply(array_merge($common, [
                'heading_icon' => 'default',
                'item_radius' => 14,
                'image_radius' => 10,
                'item_gap' => 9,
                'item_padding' => 12,
                'desktop_columns' => 1,
                'tablet_columns' => 1,
                'mobile_columns' => 1,
                'button_style' => 'filled',
                'button_background' => '#ff514b',
                'button_text_color' => '#ffffff',
            ]), 'gift');
        }

        return \ITFreeGift\classes\admin\catalog\Signature_Palette::apply($common, 'gift');
    }

    public static function appearance($settings, $context, $layout)
    {
        $defaults = self::defaults($layout);
        $saved = $settings['gift_layout_appearance'][$context][$layout] ?? [];
        $appearance = is_array($saved) ? array_merge($defaults, $saved) : $defaults;
        if (is_array($saved) && !empty($saved) && !array_key_exists('color_preset', $saved)) {
            $appearance['color_preset'] = 'custom';
        }
        if (!is_array($saved) || !array_key_exists('heading_icon_background', $saved)) {
            $appearance['heading_icon_background'] = $appearance['free_background_color'];
        }
        if (($appearance['color_preset'] ?? '') === 'ocean') {
            $appearance['free_text_color'] = '#0b5e99';
            $appearance['free_background_color'] = '#dff2ff';
        }
        if (($appearance['color_preset'] ?? '') === 'sunset') {
            $appearance['free_text_color'] = '#a63e20';
            $appearance['free_background_color'] = '#ffebe5';
        }
        return \ITFreeGift\classes\admin\catalog\Signature_Palette::apply($appearance, 'gift');
    }

    public static function sanitize_context_settings($settings)
    {
        $settings = is_array($settings) ? $settings : [];
        $sanitized = [];
        $color_fields = [
            'container_background', 'item_background', 'text_color', 'muted_color', 'accent_color', 'heading_icon_background',
            'free_text_color', 'free_background_color', 'border_color', 'button_background',
            'button_text_color', 'button_border_color', 'disabled_background', 'disabled_text_color', 'shadow_color',
        ];
        $number_fields = [
            'shadow_opacity' => [0, 100], 'container_radius' => [0, 60], 'item_radius' => [0, 60],
            'image_radius' => [0, 60], 'item_gap' => [0, 80], 'item_padding' => [0, 80],
            'heading_size' => [12, 60], 'title_size' => [10, 40], 'price_size' => [10, 40],
            'desktop_columns' => [1, 6], 'tablet_columns' => [1, 4], 'mobile_columns' => [1, 2],
        ];

        foreach (self::customizable_slugs() as $layout) {
            $defaults = self::defaults($layout);
            $posted = isset($settings[$layout]) && is_array($settings[$layout]) ? $settings[$layout] : [];
            $values = $defaults;
            $preset = isset($posted['color_preset']) ? sanitize_key((string) $posted['color_preset']) : $defaults['color_preset'];
            $values['color_preset'] = in_array($preset, ['signature', 'ocean', 'emerald', 'sunset', 'midnight', 'custom'], true) ? $preset : $defaults['color_preset'];
            foreach ($color_fields as $field) {
                $value = isset($posted[$field]) && is_scalar($posted[$field]) ? sanitize_hex_color((string) $posted[$field]) : '';
                $values[$field] = $values['color_preset'] === 'signature' && isset($posted['color_preset']) ? $defaults[$field] : ($value ?: $defaults[$field]);
            }
            if ($values['color_preset'] === 'ocean') {
                $values['free_text_color'] = '#0b5e99';
                $values['free_background_color'] = '#dff2ff';
            }
            if ($values['color_preset'] === 'sunset') {
                $values['free_text_color'] = '#a63e20';
                $values['free_background_color'] = '#ffebe5';
            }
            foreach ($number_fields as $field => $range) {
                $value = isset($posted[$field]) && is_numeric($posted[$field]) ? (int) $posted[$field] : (int) $defaults[$field];
                $values[$field] = max($range[0], min($range[1], $value));
            }
            $values['button_style'] = isset($posted['button_style']) && in_array($posted['button_style'], ['filled', 'outline'], true) ? $posted['button_style'] : $defaults['button_style'];
            $values['hover_effect'] = isset($posted['hover_effect']) && in_array($posted['hover_effect'], ['none', 'lift', 'shadow'], true) ? $posted['hover_effect'] : $defaults['hover_effect'];
            $values['show_description'] = (!empty($posted['show_description']) && $posted['show_description'] === 'true') ? 'true' : 'false';
            $values['heading_text'] = isset($posted['heading_text']) && is_scalar($posted['heading_text']) ? sanitize_text_field((string) $posted['heading_text']) : $defaults['heading_text'];
            $heading_icon = isset($posted['heading_icon']) && is_scalar($posted['heading_icon']) ? sanitize_key((string) $posted['heading_icon']) : $defaults['heading_icon'];
            $values['heading_icon'] = in_array($heading_icon, array_merge(['none', 'default', 'custom'], array_map('strval', range(1, 12))), true) ? $heading_icon : $defaults['heading_icon'];
            $values['heading_custom_icon_id'] = isset($posted['heading_custom_icon_id']) ? absint($posted['heading_custom_icon_id']) : 0;
            $sanitized[$layout] = array_merge($values, \ITFreeGift\classes\admin\catalog\Appearance_Typography::sanitize($posted));
        }

        return $sanitized;
    }

    public static function heading_icon_html($appearance)
    {
        $choice = isset($appearance['heading_icon']) ? (string) $appearance['heading_icon'] : 'none';
        if ($choice === 'none') {
            return '';
        }
        if ($choice === 'default') {
            return '<span class="wgb-layout-heading-icon__default" aria-hidden="true">🎁</span>';
        }

        $url = '';
        if (preg_match('/^(?:[1-9]|1[0-2])$/', $choice)) {
            $url = WGBL_IMAGES_URL . 'gift_icons/' . $choice . '.png';
        } elseif ($choice === 'custom') {
            $attachment_id = absint($appearance['heading_custom_icon_id'] ?? 0);
            $url = $attachment_id ? wp_get_attachment_image_url($attachment_id, 'thumbnail') : '';
        }

        return $url ? '<img src="' . esc_url($url) . '" alt="">' : '';
    }

    public static function enqueue($layout)
    {
        // Editor sample data never loads storefront assets.
    }
}
