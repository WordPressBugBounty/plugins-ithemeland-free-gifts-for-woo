<?php
namespace ITFreeGift\classes\admin\catalog;

defined('ABSPATH') || exit;

/** Shared typography controls. Empty values retain each design's original typography. */
class Appearance_Typography
{
    public static function defaults()
    {
        return array_fill_keys(['typography_family', 'typography_size', 'typography_weight', 'typography_line', 'typography_spacing', 'typography_transform'], '');
    }

    public static function families()
    {
        return ['system'=>'system-ui, sans-serif', 'arial'=>'Arial, sans-serif', 'helvetica'=>'Helvetica, Arial, sans-serif', 'verdana'=>'Verdana, sans-serif', 'tahoma'=>'Tahoma, sans-serif', 'georgia'=>'Georgia, serif', 'times'=>'"Times New Roman", serif'];
    }

    public static function sanitize($input)
    {
        $input = is_array($input) ? $input : [];
        $out = self::defaults();
        foreach (['family'=>array_keys(self::families()), 'weight'=>['300','400','500','600','700','800','900'], 'transform'=>['none','uppercase','lowercase','capitalize']] as $key=>$allowed) {
            $value = $input['typography_'.$key] ?? '';
            if (is_scalar($value) && in_array((string) $value, $allowed, true)) $out['typography_'.$key] = (string) $value;
        }
        foreach (['size'=>[8,72], 'line'=>[1,3], 'spacing'=>[-5,20]] as $key=>$range) {
            $value = $input['typography_'.$key] ?? '';
            if (is_scalar($value) && is_numeric($value)) $out['typography_'.$key] = max($range[0], min($range[1], (float) $value));
        }
        return $out;
    }

    public static function style($input)
    {
        $values = self::sanitize($input);
        $style = '';
        foreach ($values as $key=>$value) {
            if ($value === '') continue;
            $key = substr($key, 11);
            if ($key === 'family') $value = self::families()[$value];
            if ($key === 'size' || $key === 'spacing') $value .= 'px';
            $style .= '--wgb-type-'.$key.':'.$value.';';
        }
        if ($style !== '') self::enqueue();
        return $style;
    }

    public static function enqueue()
    {
        // Editor sample data never loads storefront assets.
    }

    /** Display Offer and Badge already supply normalized typography values. */
    public static function offer_style($design)
    {
        self::enqueue();
        $style = ';';
        foreach (['family'=>'font_family','size'=>'font_size','weight'=>'font_weight','line'=>'line_height','spacing'=>'letter_spacing','transform'=>'text_transform'] as $key=>$field) {
            $style .= '--wgb-type-'.$key.':'.$design[$field].(in_array($key, ['size','spacing'], true) ? 'px' : '').';';
        }
        return $style;
    }

    public static function fields($prefix, $values)
    {
        $values = self::sanitize($values);
        $labels = ['family'=>'Font Family', 'size'=>'Font Size', 'weight'=>'Font Weight', 'line'=>'Line Height', 'spacing'=>'Letter Spacing', 'transform'=>'Text Transform'];
        $choices = ['family'=>[''=>'Inherit from theme', 'system'=>'System', 'arial'=>'Arial', 'helvetica'=>'Helvetica', 'verdana'=>'Verdana', 'tahoma'=>'Tahoma', 'georgia'=>'Georgia', 'times'=>'Times New Roman'], 'weight'=>[''=>'Theme default','300'=>'300','400'=>'400','500'=>'500','600'=>'600','700'=>'700','800'=>'800','900'=>'900'], 'transform'=>[''=>'Theme default','none'=>'Normal','uppercase'=>'Uppercase','lowercase'=>'Lowercase','capitalize'=>'Capitalize']];
        echo '<fieldset class="wgb-typography-fields"><details class="wgb-settings-accordion" open><summary><span class="dashicons dashicons-editor-textcolor" aria-hidden="true"></span><span>'.esc_html__('Typography', 'ithemeland-free-gifts-for-woo').'</span></summary><div class="wgb-settings-accordion-body"><div class="wgb-typography-grid">';
        foreach ($labels as $key=>$label) {
            $name = $prefix.'[typography_'.$key.']';
            echo '<label><span>'.esc_html__($label, 'ithemeland-free-gifts-for-woo').'</span>';
            if (isset($choices[$key])) {
                echo '<select data-typography="'.esc_attr($key).'" name="'.esc_attr($name).'">';
                foreach ($choices[$key] as $value=>$text) echo '<option value="'.esc_attr($value).'" '.selected((string) $values['typography_'.$key], (string) $value, false).'>'.esc_html__($text, 'ithemeland-free-gifts-for-woo').'</option>';
                echo '</select>';
            } else {
                $min = $key === 'size' ? 8 : ($key === 'line' ? 1 : -5);
                $max = $key === 'size' ? 72 : ($key === 'line' ? 3 : 20);
                echo '<span class="wgb-typography-unit"><input data-typography="'.esc_attr($key).'" type="number" min="'.esc_attr($min).'" max="'.esc_attr($max).'" step="'.($key === 'size' ? '1' : '0.1').'" name="'.esc_attr($name).'" value="'.esc_attr($values['typography_'.$key]).'" placeholder="'.esc_attr__('Theme default', 'ithemeland-free-gifts-for-woo').'">';
                if ($key !== 'line') echo '<b>px</b>';
                echo '</span>';
            }
            echo '</label>';
        }
        echo '</div></div></details></fieldset>';
    }
}
