<?php
function send_third_custom_email($contact_form) {
    $form_id = $contact_form->id();
    $target_form_id = 11933;
    if ($form_id == $target_form_id) {
        $submission = WPCF7_Submission::get_instance();
        if ($submission) {
            $posted_data = $submission->get_posted_data();
            if (!empty($posted_data['Name']) && !empty($posted_data['Email']) && !empty($posted_data['Phone'])) {
                $third_email_recipient = 'your-email@example.com';
                $third_email_subject = 'Iconcierge Referral Form - Reference Number -' . sanitize_text_field($posted_data['uacf7_submission_id-276']);
                $third_email_body = "Hi, we have received a new Referral ,<br><br>";
                $third_email_body .= "Here is the form data - <br>";
                $third_email_body .= "Referrer Name: " . sanitize_text_field($posted_data['Name']) . "<br>";
                $third_email_body .= "Referrer Email: " . sanitize_email($posted_data['Email']) . "<br>";
                $third_email_body .= "Referrer Phone: " . sanitize_text_field($posted_data['Phone']) . "<br>";
                $third_email_body .= "Referred Name: " . sanitize_text_field($posted_data['firstNameReferral']) . "<br>";
                $third_email_body .= "Referred Email: " . sanitize_email($posted_data['emailReferral']) . "<br>";
                $third_email_body .= "Referred Phone: " . sanitize_text_field($posted_data['phoneReferral']) . "<br>";
                $third_email_body .= "Product Referred: " . sanitize_text_field($posted_data['chair-model-text']) . "<br>";
                $third_email_body .= "Sales Person: " . sanitize_text_field($posted_data['salesperson']) . "<br>";
                $third_email_body .= "Outlet: " . sanitize_text_field($posted_data['outlet-text']) . "<br>";
                $headers = array('Content-Type: text/html; charset=UTF-8', 'From: Iconcierge Referral <your-email@example.com>');
                wp_mail($third_email_recipient, $third_email_subject, $third_email_body, $headers);
            }
        }
    }
}
add_action('wpcf7_before_send_mail', 'send_third_custom_email');