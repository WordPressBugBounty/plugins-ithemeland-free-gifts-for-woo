<?php
namespace ITFreeGift\classes\admin\catalog;
defined('ABSPATH') || exit;

/** Shared purple colors for the named Signature preset only. */
class Signature_Palette
{
    public static function colors($component, $variant = '')
    {
        $palettes = [
            'gift' => ['heading_icon_background' => '#eee7ff', 'container_background' => '#fbf9ff', 'item_background' => '#ffffff', 'text_color' => '#302044', 'muted_color' => '#81738f', 'accent_color' => '#6842ff', 'free_text_color' => '#6842ff', 'free_background_color' => '#eee7ff', 'border_color' => '#e2d9f5', 'button_background' => '#6842ff', 'button_text_color' => '#ffffff', 'button_border_color' => '#6842ff', 'disabled_background' => '#eeeaf3', 'disabled_text_color' => '#9a90a8', 'shadow_color' => '#302044'],
            'promotion' => ['background_color' => '#fbf9ff', 'background_color_2' => '#eee7ff', 'accent_color' => '#6842ff', 'text_color' => '#302044', 'border_color' => '#e2d9f5', 'icon_color' => '#6842ff', 'shadow_color' => '#302044'],
            'notice' => ['background' => '#eee7ff', 'text_color' => '#302044', 'link_color' => '#6842ff', 'link_hover_color' => '#5129d6', 'border_color' => '#d8c7fc', 'icon_color' => '#6842ff', 'shadow_color' => '#302044'],
            'component' => ['bg_color' => '#eee7ff', 'text_color' => '#302044', 'border_color' => '#d8c7fc'],
            'widget' => ['floating_gift_widget_background_color' => '#6842ff', 'floating_gift_widget_background_color_2' => '#5129d6', 'floating_gift_widget_icon_color' => '#ffffff', 'floating_gift_widget_badge_background_color' => '#ff0080', 'floating_gift_widget_badge_text_color' => '#ffffff', 'floating_gift_widget_hover_icon_color' => '#ffffff', 'floating_gift_widget_shadow_color' => '#5129d6'],
            'panel' => ['floating_gift_panel_background_color' => '#fbf9ff', 'floating_gift_panel_title_color' => '#302044', 'floating_gift_panel_text_color' => '#81738f', 'floating_gift_panel_accent_color' => '#6842ff', 'floating_gift_panel_border_color' => '#e2d9f5', 'floating_gift_panel_separator_color' => '#eee7ff', 'floating_gift_panel_button_background_color' => '#6842ff', 'floating_gift_panel_button_text_color' => '#ffffff', 'floating_gift_panel_button_border_color' => '#6842ff', 'floating_gift_panel_shadow_color' => '#302044'],
        ];
        $colors = $palettes[$component] ?? [];
        if ($component === 'promotion' && $variant === 'gradient') {
            $colors = array_merge($colors, ['background_color'=>'#6842ff', 'background_color_2'=>'#5129d6', 'text_color'=>'#ffffff', 'icon_color'=>'#ffffff', 'accent_color'=>'#cbb8ff', 'border_color'=>'#6842ff']);
        } elseif ($component === 'promotion' && $variant === 'bold') {
            $colors = array_merge($colors, ['background_color'=>'#211638', 'background_color_2'=>'#302044', 'text_color'=>'#ffffff', 'icon_color'=>'#cbb8ff', 'accent_color'=>'#b59aff', 'border_color'=>'#5129d6']);
        }
        return $colors;
    }

    public static function apply($values, $component, $variant = '')
    {
        return is_array($values) && ($values['color_preset'] ?? '') === 'signature'
            ? array_merge($values, self::colors($component, $variant)) : $values;
    }

    public static function floating($settings)
    {
        if (!is_array($settings)) return $settings;
        foreach (['widget', 'panel'] as $scope) {
            if (($settings['floating_gift_' . $scope . '_color_preset'] ?? '') === 'signature') {
                $settings = array_merge($settings, self::colors($scope));
            }
        }
        return $settings;
    }
}
