<?php
if (!defined('ABSPATH')) exit; // Exit if accessed directly 
$wgb_popup_enabled = !empty($itfreegift_settings['popup_auto_load']) && $itfreegift_settings['popup_auto_load'] === 'true';
?>
<form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="POST">
                            <?php wp_nonce_field('wgb_post_nonce'); ?>
                            <input type="hidden" name="action" value="wgb_save_settings_popup">
                            <div id="wgb-settings" class="wgb-col-12">
                                <section class="wgb-feature-enable-card">
                                    <div class="wgb-floating-widget-card-heading">
                                        <div><h3><?php esc_html_e('Gift Popup', 'ithemeland-free-gifts-for-woo'); ?></h3><p><?php esc_html_e('Show the gift popup whenever the customer has selectable gifts.', 'ithemeland-free-gifts-for-woo'); ?></p></div>
                                        <input type="hidden" name="settings[popup_auto_load]" value="false">
                                        <label class="wgb-feature-switch" for="wgb-settings-show-popup">
                                            <input type="checkbox" name="settings[popup_auto_load]" id="wgb-settings-show-popup" value="true" <?php checked($wgb_popup_enabled); ?>>
                                            <span aria-hidden="true"></span><span class="screen-reader-text"><?php esc_html_e('Enable gift popup', 'ithemeland-free-gifts-for-woo'); ?></span>
                                        </label>
                                    </div>
                                </section>

                                <div id="wgb-popup-settings-dependent" class="wgb-popup-settings-dependent" <?php echo $wgb_popup_enabled ? '' : 'hidden'; ?>>
                                    <?php include (WGBL_VIEWS_DIR . 'admin/') . 'settings/partials/popup-page-targeting.php'; ?>

                                    <div class="wgb-form-group wgb-settings-show-popup-dependent wgb-popup-theme-picker-row">
                                        <?php include (WGBL_VIEWS_DIR . 'admin/') . 'settings/partials/popup-layout-themes.php'; ?>
                                    </div>

                                    <div class="wgb-form-group wgb-settings-show-popup-dependent wgb-popup-layout-select-row">
                                        <label for="wgb-settings-layout-popup"><?php esc_html_e('Layout popup', 'ithemeland-free-gifts-for-woo'); ?></label>
                                        <select name="settings[layout_popup]" id="wgb-settings-layout-popup">
                                            <option value="carousel" <?php echo (!empty($itfreegift_settings['layout_popup']) && $itfreegift_settings['layout_popup'] == 'carousel') ? 'selected' : '' ?>>
                                                <?php esc_html_e("Carousel", 'ithemeland-free-gifts-for-woo'); ?>
                                            </option>
                                            <option value="list" <?php echo (!empty($itfreegift_settings['layout_popup']) && $itfreegift_settings['layout_popup'] == 'list') ? 'selected' : '' ?>>
                                                <?php esc_html_e('List', 'ithemeland-free-gifts-for-woo'); ?>
                                            </option>
                                            <option value="grid" <?php echo (!empty($itfreegift_settings['layout_popup']) && $itfreegift_settings['layout_popup'] == 'grid') ? 'selected' : '' ?>>
                                                <?php esc_html_e('Grid', 'ithemeland-free-gifts-for-woo'); ?>
                                            </option>
                                            <option value="carousel_new_1" <?php echo (!empty($itfreegift_settings['layout_popup']) && $itfreegift_settings['layout_popup'] == 'carousel_new_1') ? 'selected' : '' ?>>
                                                <?php esc_html_e("Carousel [New]", 'ithemeland-free-gifts-for-woo'); ?>
                                            </option>
                                            <option value="list_new_1" <?php echo (!empty($itfreegift_settings['layout_popup']) && $itfreegift_settings['layout_popup'] == 'list_new_1') ? 'selected' : '' ?>>
                                                <?php esc_html_e('List [New]', 'ithemeland-free-gifts-for-woo'); ?>
                                            </option>
                                            <option value="grid_new_1" <?php echo (!empty($itfreegift_settings['layout_popup']) && $itfreegift_settings['layout_popup'] == 'grid_new_1') ? 'selected' : '' ?>>
                                                <?php esc_html_e('Grid [New]', 'ithemeland-free-gifts-for-woo'); ?>
                                            </option>
                                        </select>
                                    </div>

                                </div>
                            </div>

                            <div class="wgb-col-12">
                                <div class="wgb-settings-save-anchor"><button data-wgb-save data-wgb-settings-save type="submit" class="wgb-button wgb-button-blue wgb-float-left wgb-mt10"><?php esc_html_e("Save Changes", 'ithemeland-free-gifts-for-woo'); ?></button></div><div class="wgb-settings-save-bar" hidden></div>
                            </div>
                        </form>