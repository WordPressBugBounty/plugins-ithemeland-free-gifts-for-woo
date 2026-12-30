<?php
defined('ABSPATH') || exit;
preg_match_all('/<a\b([^>]*)>(.*?)<\/a>/si', $wgb_nav_links, $wgb_nav_matches, PREG_SET_ORDER);
?>
<div class="wgb-mobile-nav-select"><span class="dashicons dashicons-menu" aria-hidden="true"></span><select aria-label="<?php echo esc_attr($wgb_nav_label); ?>">
<?php foreach ($wgb_nav_matches as $wgb_nav_index => $wgb_nav_match) :
    $wgb_nav_selected = preg_match('/class="[^"]*\b(selected|active)\b/', $wgb_nav_match[1]); ?>
<option value="<?php echo esc_attr($wgb_nav_index); ?>" <?php echo $wgb_nav_selected ? 'selected' : ''; ?>><?php echo esc_html(trim(wp_strip_all_tags($wgb_nav_match[2]))); ?></option>
<?php endforeach; ?>
</select></div>
