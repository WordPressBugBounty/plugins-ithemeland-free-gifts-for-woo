<?php defined('ABSPATH') || exit; ?>
<div class="wgb-appearance-heading">
    <div><h3><?php esc_html_e('Theme Appearance', 'ithemeland-free-gifts-for-woo'); ?></h3><p><?php echo esc_html($wgb_editor_description); ?></p></div>
    <button type="button" class="wgb-button wgb-button-white wgb-editor-reset" data-editor-defaults="<?php echo esc_attr(wp_json_encode($wgb_editor_defaults)); ?>" data-field-prefix="<?php echo esc_attr($wgb_editor_field_prefix); ?>"><?php esc_html_e('Reset theme defaults', 'ithemeland-free-gifts-for-woo'); ?></button>
</div>
