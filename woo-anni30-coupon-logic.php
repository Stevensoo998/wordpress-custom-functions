<?php
add_filter('woocommerce_coupon_get_discount_amount', 'apply_anni30_mixed_logic', 10, 5);
function apply_anni30_mixed_logic($discount, $discounting_amount, $cart_item, $single, $coupon) {
    if ($coupon->get_code() === 'anni30') {
        $product_price = $cart_item['data']->get_price();
        $quantity = $cart_item['quantity'];
        $line_total = $product_price * $quantity;
        if ($product_price >= 100) {
            return 30 * $quantity;
        } elseif ($line_total >= 100) {
            return 30;
        } else {
            return 0;
        }
    }
    return $discount;
}
