<?php defined('ABSPATH') || exit;
$wgb_usage = $wgb_selected_preset ? ($wgb_preset['usage'] ?? []) : [];
?>
<div class="wgb-template-meta-row">
    <section class="wgb-preset-card wgb-preset-identity">
        <label><span><?php esc_html_e('Template Name', 'ithemeland-free-gifts-for-woo'); ?></span><input type="text" form="wgbl-pro-preview-sandbox" data-preview-name="preset[name]" value="<?php echo esc_attr($wgb_preset['name']); ?>" required></label>
        <?php if (!empty($wgb_preset['id'])) : ?>
            <small class="wgb-template-key-text"><?php esc_html_e('Template Key:', 'ithemeland-free-gifts-for-woo'); ?> <span><?php echo esc_html($wgb_preset['slug']); ?></span></small>
        <?php else : ?>
            <label class="wgb-template-key-create"><span><?php esc_html_e('Template Key', 'ithemeland-free-gifts-for-woo'); ?></span><input type="text" name="preset[slug]" value="<?php echo esc_attr($wgb_preset['slug']); ?>" placeholder="homepage-template" required></label>
        <?php endif; ?>
    </section>
    <section class="wgb-preset-card wgb-preset-usage">
        <h3><?php esc_html_e('Used In', 'ithemeland-free-gifts-for-woo'); ?></h3>
        <p><?php echo $wgb_usage ? esc_html(implode(' • ', $wgb_usage)) : esc_html__('This template is not currently assigned.', 'ithemeland-free-gifts-for-woo'); ?></p>
        <small><?php esc_html_e('Changes to this template immediately affect every assigned location.', 'ithemeland-free-gifts-for-woo'); ?></small>
    </section>
</div>
