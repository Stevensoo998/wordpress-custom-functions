<?php
function generate_dynamic_form_url() {
    $token = bin2hex(random_bytes(16));
    $expiry_time = time() + 900;
    update_option('current_form_token', $token);
    update_option('current_form_expiry', $expiry_time);
    return home_url('/register-form/?token=' . $token);
}

function redirect_to_dynamic_form() {
    if (is_page('iconcierge-register')) {
        $current_token = get_option('current_form_token');
        $current_expiry = get_option('current_form_expiry');
        $dynamic_url = (!$current_token || time() >= $current_expiry)
            ? generate_dynamic_form_url()
            : home_url('/register-form/?token=' . $current_token);
        wp_redirect($dynamic_url);
        exit;
    }
}
add_action('template_redirect', 'redirect_to_dynamic_form');

function validate_form_token() {
    if (is_page('register-form')) {
        if (!isset($_GET['token'])) {
            wp_die('Access denied. Please use the link with the token to access this form.');
        }
        $current_token = get_option('current_form_token');
        $current_expiry = get_option('current_form_expiry');
        if ($_GET['token'] !== $current_token || time() >= $current_expiry) {
            wp_die('This link has expired or is invalid. Please scan the QR code again.');
        }
    }
}
add_action('template_redirect', 'validate_form_token');