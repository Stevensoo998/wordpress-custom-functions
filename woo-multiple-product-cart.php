<?php
function custom_add_multiple_products_to_cart() {
    if (isset($_GET['add_multiple_to_cart'])) {
        $product_ids = explode(',', sanitize_text_field($_GET['add_multiple_to_cart']));
        foreach ($product_ids as $product_id) {
            $product_id = absint($product_id);
            if ($product_id > 0 && wc_get_product($product_id)) {
                WC()->cart->add_to_cart($product_id);
            }
        }
        wp_safe_redirect(wc_get_cart_url());
        exit;
    }
}
add_action('template_redirect', 'custom_add_multiple_products_to_cart');
