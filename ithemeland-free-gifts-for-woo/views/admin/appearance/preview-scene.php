<?php defined('ABSPATH') || exit;
$wgb_scene_overlay = in_array($wgb_scene_kind, ['popup','widget'], true);
?>
<div class="wgb-preview-canvas"><div class="wgb-preview-device-viewport"><div class="wgb-preview-scene wgb-preview-scene--<?php echo esc_attr($wgb_scene_kind); ?><?php echo $wgb_scene_overlay ? ' has-overlay' : ''; ?>" data-device="desktop" data-notice-context="<?php echo $wgb_scene_checkout ? 'checkout' : 'cart'; ?>">
    <div class="wgb-preview-context" <?php echo $wgb_scene_kind === 'offer' ? '' : 'aria-hidden="true"'; ?>>
        <div class="wgb-scene-nav wgb-preview-backdrop"><b>STUDIO<span>STORE</span></b><span><?php esc_html_e('Shop · Collections · About', 'ithemeland-free-gifts-for-woo'); ?></span><i><?php esc_html_e('Bag (2)', 'ithemeland-free-gifts-for-woo'); ?></i></div>
        <?php if ($wgb_scene_kind === 'offer'): ?>
            <div class="wgb-scene-product"><i class="wgb-scene-photo wgb-preview-backdrop"></i><div><small class="wgb-preview-backdrop"><?php esc_html_e('THE EVERYDAY COLLECTION', 'ithemeland-free-gifts-for-woo'); ?></small><h2 class="wgb-preview-backdrop"><?php esc_html_e('Ceramic Coffee Mug', 'ithemeland-free-gifts-for-woo'); ?></h2><b class="wgb-preview-backdrop">$32.00</b><p class="wgb-preview-backdrop"><?php esc_html_e('Thoughtful design. Made for everyday moments.', 'ithemeland-free-gifts-for-woo'); ?></p>
            <?php echo $wgb_scene_stage; // Trusted HTML captured from the editor's own PHP template. ?>
            <span class="wgb-scene-buy wgb-preview-backdrop"><?php esc_html_e('Add to cart', 'ithemeland-free-gifts-for-woo'); ?></span></div></div>
        <?php elseif (in_array($wgb_scene_kind, ['widget','popup'], true)): ?>
            <div class="wgb-scene-heading wgb-preview-backdrop"><small><?php esc_html_e('THE EVERYDAY COLLECTION', 'ithemeland-free-gifts-for-woo'); ?></small><h2><?php esc_html_e('Little things. Better days.', 'ithemeland-free-gifts-for-woo'); ?></h2><p><?php esc_html_e('Discover your new favorites.', 'ithemeland-free-gifts-for-woo'); ?></p></div>
            <div class="wgb-scene-products wgb-preview-backdrop"><?php foreach (['Ceramic Coffee Mug','Wireless Headphones','Leather Wallet'] as $wgb_scene_index=>$wgb_scene_name): ?><div><i class="wgb-scene-photo wgb-scene-photo--<?php echo (int) $wgb_scene_index; ?>"></i><b><?php echo esc_html__($wgb_scene_name, 'ithemeland-free-gifts-for-woo'); ?></b><small>$<?php echo [32,89,48][$wgb_scene_index]; ?>.00</small></div><?php endforeach; ?></div>
        <?php else: ?>
            <div class="wgb-scene-heading wgb-preview-backdrop"><small><?php esc_html_e('THE EVERYDAY COLLECTION', 'ithemeland-free-gifts-for-woo'); ?></small><h2><?php echo $wgb_scene_checkout ? esc_html__('Checkout', 'ithemeland-free-gifts-for-woo') : esc_html__('Your shopping bag', 'ithemeland-free-gifts-for-woo'); ?></h2></div>
            <?php if ($wgb_scene_kind === 'gift'): ?><div class="wgb-scene-cart wgb-preview-backdrop"><i class="wgb-scene-photo"></i><div><b><?php esc_html_e('Ceramic Coffee Mug', 'ithemeland-free-gifts-for-woo'); ?></b><small><?php esc_html_e('Sand / Quantity: 2', 'ithemeland-free-gifts-for-woo'); ?></small></div><strong>$64.00</strong></div><?php endif; ?>
        <?php endif; ?>
    </div>
    <?php if (!in_array($wgb_scene_kind, ['offer','widget'], true)) echo $wgb_scene_stage; ?>
    <?php if (in_array($wgb_scene_kind, ['notice','promotion'], true)): ?>
        <div class="wgb-preview-context wgb-scene-order-layout wgb-preview-backdrop" aria-hidden="true">
            <?php if ($wgb_scene_checkout): ?>
                <div class="wgb-scene-billing"><h3><?php esc_html_e('Billing details', 'ithemeland-free-gifts-for-woo'); ?></h3><div class="wgb-scene-billing-grid">
                <?php foreach (['First name'=>'Alex','Last name'=>'Morgan','Country / Region'=>'United States','Street address'=>'123 Market Street','Town / City'=>'San Francisco','Postcode / ZIP'=>'94103','Email address'=>'alex@example.com'] as $wgb_scene_field=>$wgb_scene_value): ?><div class="wgb-scene-billing-field"><span><?php echo esc_html__($wgb_scene_field, 'ithemeland-free-gifts-for-woo'); ?></span><i><?php echo esc_html($wgb_scene_value); ?></i></div><?php endforeach; ?>
                </div></div>
            <?php else: ?>
                <div class="wgb-scene-cart-items"><div class="wgb-scene-cart-columns"><span><?php esc_html_e('Product', 'ithemeland-free-gifts-for-woo'); ?></span><span><?php esc_html_e('Subtotal', 'ithemeland-free-gifts-for-woo'); ?></span></div><div class="wgb-scene-cart"><i class="wgb-scene-photo"></i><div><b><?php esc_html_e('Ceramic Coffee Mug', 'ithemeland-free-gifts-for-woo'); ?></b><small><?php esc_html_e('Sand / Quantity: 2', 'ithemeland-free-gifts-for-woo'); ?></small></div><strong>$64.00</strong></div><div class="wgb-scene-coupon"><span><?php esc_html_e('Coupon code', 'ithemeland-free-gifts-for-woo'); ?></span><b><?php esc_html_e('Apply coupon', 'ithemeland-free-gifts-for-woo'); ?></b></div></div>
            <?php endif; ?>
            <aside class="wgb-scene-summary"><h3><?php echo $wgb_scene_checkout ? esc_html__('Your order', 'ithemeland-free-gifts-for-woo') : esc_html__('Cart totals', 'ithemeland-free-gifts-for-woo'); ?></h3>
            <?php if ($wgb_scene_checkout): ?><div class="wgb-scene-summary-line"><span><?php esc_html_e('Ceramic Coffee Mug', 'ithemeland-free-gifts-for-woo'); ?> × 2</span><b>$64.00</b></div><?php endif; ?>
            <div class="wgb-scene-summary-line"><span><?php esc_html_e('Subtotal', 'ithemeland-free-gifts-for-woo'); ?></span><b>$64.00</b></div><div class="wgb-scene-summary-line"><span><?php esc_html_e('Shipping', 'ithemeland-free-gifts-for-woo'); ?></span><span><?php esc_html_e('Free shipping', 'ithemeland-free-gifts-for-woo'); ?></span></div><div class="wgb-scene-summary-line"><b><?php esc_html_e('Total', 'ithemeland-free-gifts-for-woo'); ?></b><b>$64.00</b></div><span class="wgb-scene-order-button"><?php echo $wgb_scene_checkout ? esc_html__('Place order', 'ithemeland-free-gifts-for-woo') : esc_html__('Proceed to checkout', 'ithemeland-free-gifts-for-woo'); ?></span></aside>
        </div>
    <?php endif; ?>
</div><?php if ($wgb_scene_kind === 'widget') echo $wgb_scene_stage; ?></div></div>
