<?php
defined('ABSPATH') || exit;
ob_start();
include WGBL_VIEWS_DIR . 'layout/tabs_title.php';
$wgb_nav_links = ob_get_clean();
$wgb_nav_label = __('Section', 'ithemeland-free-gifts-for-woo');
include WGBL_VIEWS_DIR . 'layout/responsive-navigation.php';
?>
<ul class="wgb-tabs-list wgb-mobile-nav-source" data-content-id="wgb-main-tabs-contents"><?php echo $wgb_nav_links; ?></ul>
