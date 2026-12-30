<?php
if (!defined('ABSPATH')) exit; // Exit if accessed directly 
?>

<?php if (!empty($settings_tabs_title)) : ?>
    <div class="wgb-setting-page-titles wgb-mobile-nav-host">
        <?php ob_start(); ?>
        <ul class="wgb-mobile-nav-source">
            <?php foreach ($settings_tabs_title as $itfreegift_name => $itfreegift_label) : ?>
                <li><a href="<?php echo esc_url(add_query_arg(["tab" => "settings", "sub-tab" => esc_attr($itfreegift_name)], WGBL_MAIN_PAGE)); ?>" class="<?php echo (!empty($_GET['sub-tab']) && $_GET['sub-tab'] == esc_attr($itfreegift_name)) ? 'active' : ''; //phpcs:ignore 
                                                                                                                                                            ?>"><?php echo esc_html($itfreegift_label); ?></a></li>
            <?php endforeach; ?>
        </ul>
        <?php
        $wgb_settings_links = ob_get_clean();
        $wgb_nav_links = $wgb_settings_links;
        $wgb_nav_label = __('Settings', 'ithemeland-free-gifts-for-woo');
        include WGBL_VIEWS_DIR . 'layout/responsive-navigation.php';
        echo $wgb_settings_links;
        ?>
    </div>
<?php endif; ?>
