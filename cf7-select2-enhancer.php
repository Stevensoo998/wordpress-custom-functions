<?php
function load_select2_scripts() {
    wp_enqueue_style( 'select2-css', 'https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css' );
    wp_enqueue_script( 'select2-js', 'https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js', array('jquery'), null, true );
    wp_add_inline_script( 'select2-js', 'jQuery(document).ready(function($){ $(".js-example-basic-multiple").select2(); });' );
}
add_action( 'wp_enqueue_scripts', 'load_select2_scripts' );