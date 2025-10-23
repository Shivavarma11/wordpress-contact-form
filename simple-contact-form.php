<?php
/*
Plugin Name: Simple Contact Form
Description: Adds a contact form using shortcode [simple_contact_form].
Version: 1.0
Author: Shiva Varma
*/

if (!defined('ABSPATH')) exit;

// Enqueue scripts and styles
function scf_enqueue_assets() {
    wp_enqueue_script('scf-js', plugin_dir_url(__FILE__) . 'scf.js', array('jquery'), '1.0', true);
    wp_enqueue_style('scf-css', plugin_dir_url(__FILE__) . 'style.css');
    wp_localize_script('scf-js', 'scf_ajax_obj', array('ajaxurl' => admin_url('admin-ajax.php')));
}
add_action('wp_enqueue_scripts', 'scf_enqueue_assets');

// Shortcode to display form
function scf_render_form() {
    ob_start(); ?>
    <form id="scf-form">
        <label>Name</label>
        <input type="text" name="scf_name" required />
        <label>Email</label>
        <input type="email" name="scf_email" required />
        <label>Message</label>
        <textarea name="scf_message" required></textarea>
        <button type="submit">Send</button>
        <div id="scf-response"></div>
    </form>
    <?php
    return ob_get_clean();
}
add_shortcode('simple_contact_form', 'scf_render_form');

// AJAX handler
function scf_handle_submit() {
    $name = sanitize_text_field($_POST['name']);
    $email = sanitize_email($_POST['email']);
    $message = sanitize_textarea_field($_POST['message']);

    if (empty($name) || empty($email) || empty($message)) {
        wp_send_json_error('Please fill in all fields.');
    }

    $to = get_option('admin_email');
    $subject = "Contact form message from {$name}";
    $body = "Name: $name\nEmail: $email\nMessage:\n$message";

    wp_mail($to, $subject, $body);
    wp_send_json_success('Message sent successfully!');
}
add_action('wp_ajax_scf_submit', 'scf_handle_submit');
add_action('wp_ajax_nopriv_scf_submit', 'scf_handle_submit');
