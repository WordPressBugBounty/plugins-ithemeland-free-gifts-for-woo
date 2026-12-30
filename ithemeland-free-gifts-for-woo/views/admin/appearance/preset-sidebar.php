<?php defined('ABSPATH') || exit;
$wgb_template_base = WGBL_MAIN_PAGE . '&tab=settings&sub-tab=appearance&template-type=' . $wgb_shortcode_subtab;
$wgb_picker_id = 'wgb-template-options-' . $wgb_shortcode_subtab;
$wgb_picker_name = $wgb_shortcode_presets[$wgb_selected_preset_slug]['name'] ?? __('New Template', 'ithemeland-free-gifts-for-woo');
$wgb_picker_icon = '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M10 9v11"/></svg>';
?>
<div class="wgb-template-toolbar-anchor" aria-hidden="true"></div>
<nav class="wgb-template-toolbar" aria-label="<?php esc_attr_e('Appearance templates', 'ithemeland-free-gifts-for-woo'); ?>">
<div class="wgb-template-picker">
<div class="wgb-template-switcher">
<button type="button" class="wgb-template-trigger" aria-expanded="false" aria-controls="<?php echo esc_attr($wgb_picker_id); ?>">
<?php echo $wgb_picker_icon; ?><span><?php echo esc_html($wgb_picker_name); ?></span><svg class="wgb-template-chevron" width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="m4 6 4 4 4-4"/></svg>
</button>
<div class="wgb-template-popover" id="<?php echo esc_attr($wgb_picker_id); ?>" hidden>
<div class="wgb-template-search"><svg width="16" height="16" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="8" cy="8" r="5"/><path d="m12 12 5 5"/></svg><input type="search" autocomplete="off" aria-label="<?php esc_attr_e('Search templates', 'ithemeland-free-gifts-for-woo'); ?>" placeholder="<?php esc_attr_e('Search templates...', 'ithemeland-free-gifts-for-woo'); ?>"></div>
<div class="wgb-template-results">
<?php foreach ($wgb_shortcode_presets as $wgb_preset_slug => $wgb_preset_item) :
    $wgb_picker_usage = ($wgb_preset_item['usage'] ?? []);
    $wgb_picker_usage_text = $wgb_picker_usage ? implode(' • ', $wgb_picker_usage) : __('Not assigned', 'ithemeland-free-gifts-for-woo');
    $wgb_picker_active = $wgb_selected_preset_slug === $wgb_preset_slug;
?>
<a class="wgb-template-option<?php echo $wgb_picker_active ? ' is-active' : ''; ?>" href="<?php echo esc_url($wgb_template_base . '&context=' . rawurlencode($wgb_preset_slug)); ?>" <?php if ($wgb_picker_active) : ?>aria-current="true"<?php endif; ?>>
<span class="wgb-template-option-icon"><?php echo $wgb_picker_icon; ?></span><span class="wgb-template-option-copy"><b><?php echo esc_html($wgb_preset_item['name']); ?></b><small><?php esc_html_e('Used in:', 'ithemeland-free-gifts-for-woo'); ?> <?php echo esc_html($wgb_picker_usage_text); ?></small></span>
<?php if ($wgb_picker_active) : ?><span class="wgb-template-selected" aria-hidden="true">✓</span><?php endif; ?>
</a>
<?php endforeach; ?>
<p class="wgb-template-no-results" role="status" hidden><?php esc_html_e('No templates found.', 'ithemeland-free-gifts-for-woo'); ?></p>
</div></div></div></div>
<span class="wgb-template-count"><?php echo esc_html(sprintf(_n('%s template', '%s templates', count($wgb_shortcode_presets), 'ithemeland-free-gifts-for-woo'), number_format_i18n(count($wgb_shortcode_presets)))); ?></span>
<button type="button" class="wgb-button wgb-button-white wgb-template-new" disabled>+ <?php esc_html_e('New Template', 'ithemeland-free-gifts-for-woo'); ?></button>
<div class="wgb-preset-actions">

<?php if ($wgb_selected_preset || $wgb_is_new_preset) : ?>

<?php if ($wgb_selected_preset) : ?>
<button type="button" disabled title="In Pro Version" data-operation="duplicate" class="wgb-button wgb-button-white"><svg class="wgb-template-action-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true" focusable="false"><rect x="8" y="8" width="12" height="12" rx="2"/><path d="M16 8V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h3"/></svg><?php esc_html_e('Duplicate','ithemeland-free-gifts-for-woo'); ?></button>
<button type="button" disabled title="In Pro Version" data-operation="delete" class="wgb-button wgb-button-white wgb-preset-delete"><svg class="wgb-template-action-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true" focusable="false"><path d="M3 6h18M9 6V4h6v2M5 6l1 14h12l1-14M10 10v6M14 10v6"/></svg><?php esc_html_e('Delete','ithemeland-free-gifts-for-woo'); ?></button>
<?php endif; ?>
<button <?php if (!$wgbl_classic_editable) echo 'disabled title="In Pro Version"'; ?> data-wgb-save type="submit" form="<?php echo esc_attr('wgb-template-editor-' . $wgb_shortcode_subtab); ?>" class="wgb-button wgb-button-blue"><svg class="wgb-template-action-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true" focusable="false"><path d="M4 3h13l4 4v14H3V3h1Z"/><path d="M7 3v6h10V3M7 21v-8h10v8M14 3v4"/></svg><?php esc_html_e('Save Template','ithemeland-free-gifts-for-woo'); ?></button>

<?php endif; ?>
</div>
</nav>
