<?php
if (!defined('ABSPATH')) { exit; }

/** Contact form: validated, nonce-protected, rate-limited and stored in a private inbox. */
function td_contact_email() {
    $email = get_theme_mod('td_contact_email', get_option('admin_email'));
    return is_email($email) ? $email : get_option('admin_email');
}

/**
 * Keep the public form usable in local XAMPP installs, where PHP mail() has no
 * sendmail binary. Mail is written to disk by XAMPP's mailtodisk utility.
 * On a normal host only the valid sender is applied.
 */
function td_contact_mail_from() { return 'no-reply@taroudant-discovery.test'; }
function td_contact_mail_from_name() { return wp_strip_all_tags(get_bloginfo('name')); }
function td_contact_phpmailer($phpmailer) {
    $from = td_contact_mail_from();
    $name = td_contact_mail_from_name();
    try { $phpmailer->setFrom($from, $name, false); } catch (Exception $e) { $phpmailer->From = $from; $phpmailer->FromName = $name; }
    $mailtodisk = 'C:/xampp/mailtodisk/mailtodisk.exe';
    if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN' && is_file($mailtodisk)) {
        $phpmailer->isSendmail();
        $phpmailer->Sendmail = '"' . $mailtodisk . '" -t';
    }
}
add_filter('wp_mail_from', 'td_contact_mail_from');
add_filter('wp_mail_from_name', 'td_contact_mail_from_name');
add_action('phpmailer_init', 'td_contact_phpmailer');

function td_contact_subjects() {
    return array(
        'question' => __('Question sur un lieu ou un itinéraire', 'taroudant-discovery'),
        'correction' => __('Signaler une information inexacte', 'taroudant-discovery'),
        'suggestion' => __('Proposer une adresse ou une activité', 'taroudant-discovery'),
        'partnership' => __('Collaboration avec la rédaction', 'taroudant-discovery'),
        'other' => __('Autre demande', 'taroudant-discovery'),
    );
}

function td_contact_notice() {
    $status = isset($_GET['td_contact']) ? sanitize_key(wp_unslash($_GET['td_contact'])) : '';
    if (!$status) return '';
    $messages = array(
        'sent' => __('Merci. Votre message a bien été envoyé à la rédaction.', 'taroudant-discovery'),
        'fields' => __('Veuillez renseigner votre nom, une adresse e-mail valide, un sujet et un message.', 'taroudant-discovery'),
        'nonce' => __('Le formulaire a expiré. Rechargez la page et réessayez.', 'taroudant-discovery'),
        'rate' => __('Merci d’espacer vos messages. Réessayez dans quelques minutes.', 'taroudant-discovery'),
        'failed' => __('Le message n’a pas pu être envoyé. Réessayez plus tard ou utilisez le formulaire de proposition.', 'taroudant-discovery'),
    );
    if (!isset($messages[$status])) return '';
    $class = $status === 'sent' ? 'is-success' : 'is-error';
    return '<p class="form-notice ' . $class . '" role="status">' . esc_html($messages[$status]) . '</p>';
}

function td_contact_shortcode() {
    $subjects = td_contact_subjects();
    $current = isset($_GET['subject']) ? sanitize_key(wp_unslash($_GET['subject'])) : '';
    $loaded = time();
    ob_start();
    echo wp_kses_post(td_contact_notice());
    ?>
    <form class="contact-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
      <input type="hidden" name="action" value="td_contact">
      <input type="hidden" name="td_loaded" value="<?php echo esc_attr((string) $loaded); ?>">
      <div class="contact-honeypot" aria-hidden="true">
        <label for="td-website"><?php esc_html_e('Ne remplissez pas ce champ', 'taroudant-discovery'); ?></label>
        <input id="td-website" type="text" name="website" tabindex="-1" autocomplete="off">
      </div>
      <?php wp_nonce_field('td_contact', 'td_nonce'); ?>
      <div class="form-row">
        <label><?php esc_html_e('Nom', 'taroudant-discovery'); ?><span class="required" aria-hidden="true">*</span><input name="name" type="text" required maxlength="100" autocomplete="name"></label>
        <label><?php esc_html_e('E-mail', 'taroudant-discovery'); ?><span class="required" aria-hidden="true">*</span><input name="email" type="email" required maxlength="190" autocomplete="email"></label>
      </div>
      <label><?php esc_html_e('Sujet', 'taroudant-discovery'); ?><span class="required" aria-hidden="true">*</span>
        <select name="subject" required>
          <option value=""><?php esc_html_e('Choisir un sujet', 'taroudant-discovery'); ?></option>
          <?php foreach ($subjects as $slug => $label) : ?><option value="<?php echo esc_attr($slug); ?>" <?php selected($current, $slug); ?>><?php echo esc_html($label); ?></option><?php endforeach; ?>
        </select>
      </label>
      <label><?php esc_html_e('Message', 'taroudant-discovery'); ?><span class="required" aria-hidden="true">*</span><textarea name="message" rows="7" required maxlength="5000" placeholder="<?php esc_attr_e('Décrivez votre demande en quelques phrases.', 'taroudant-discovery'); ?>"></textarea></label>
      <p class="form-note"><?php esc_html_e('Vos coordonnées servent uniquement à répondre à ce message. Les champs marqués d’un astérisque sont obligatoires.', 'taroudant-discovery'); ?></p>
      <button class="button" type="submit"><?php esc_html_e('Envoyer le message', 'taroudant-discovery'); ?></button>
    </form>
    <?php
    return ob_get_clean();
}
add_shortcode('td_contact_form', 'td_contact_shortcode');

/** Store and e-mail a validated submission, then redirect (PRG pattern). */
function td_contact_submit() {
    $back = wp_get_referer() ?: td_contact_url();

    if (!isset($_POST['td_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['td_nonce'])), 'td_contact')) {
        wp_safe_redirect(add_query_arg('td_contact', 'nonce', $back)); exit;
    }
    // Honeypot + minimum fill time: silent rejection for automated submissions.
    if (!empty($_POST['website'])) { wp_safe_redirect($back); exit; }
    $loaded = isset($_POST['td_loaded']) ? (int) $_POST['td_loaded'] : 0;
    if ($loaded && time() - $loaded < 3) { wp_safe_redirect($back); exit; }

    // Simple per-IP rate limit (one message every 45 seconds).
    $ip = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : 'unknown';
    $key = 'td_contact_' . md5($ip);
    if (get_transient($key)) { wp_safe_redirect(add_query_arg('td_contact', 'rate', $back)); exit; }

    $name = sanitize_text_field(wp_unslash($_POST['name'] ?? ''));
    $email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
    $subject_key = sanitize_key(wp_unslash($_POST['subject'] ?? ''));
    $message = sanitize_textarea_field(wp_unslash($_POST['message'] ?? ''));
    $subjects = td_contact_subjects();
    if (!$name || !is_email($email) || !isset($subjects[$subject_key]) || strlen($message) < 10) {
        wp_safe_redirect(add_query_arg('td_contact', 'fields', $back)); exit;
    }

    set_transient($key, 1, 45);
    $subject_label = $subjects[$subject_key];
    $post_id = wp_insert_post(array(
        'post_type' => 'td_message', 'post_status' => 'publish', 'post_title' => $subject_label . ' — ' . $name,
        'post_content' => $message,
    ), true);
    if (!is_wp_error($post_id) && $post_id) {
        update_post_meta($post_id, 'td_message_name', $name);
        update_post_meta($post_id, 'td_message_email', $email);
        update_post_meta($post_id, 'td_message_subject', $subject_label);
        update_post_meta($post_id, 'td_message_ip', substr($ip, 0, 45));
    }

    $body = sprintf(
        "%s : %s\n%s : %s\n%s : %s\n\n%s",
        __('Nom', 'taroudant-discovery'), $name,
        __('E-mail', 'taroudant-discovery'), $email,
        __('Sujet', 'taroudant-discovery'), $subject_label,
        $message
    );
    $sent = wp_mail(td_contact_email(), sprintf(__('[%s] %s', 'taroudant-discovery'), wp_strip_all_tags(get_bloginfo('name')), $subject_label), $body, array('Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $name . ' <' . $email . '>'));
    wp_safe_redirect(add_query_arg('td_contact', $sent ? 'sent' : 'failed', $back)); exit;
}
add_action('admin_post_td_contact', 'td_contact_submit');
add_action('admin_post_nopriv_td_contact', 'td_contact_submit');

/** Show submitted fields in the private message editor. */
add_action('add_meta_boxes_td_message', function () {
    add_meta_box('td_message_details', __('Détails du message', 'taroudant-discovery'), function ($post) {
        foreach (array('td_message_name' => __('Nom', 'taroudant-discovery'), 'td_message_email' => __('E-mail', 'taroudant-discovery'), 'td_message_subject' => __('Sujet', 'taroudant-discovery')) as $key => $label) {
            $value = get_post_meta($post->ID, $key, true);
            if ($value) echo '<p><strong>' . esc_html($label) . ' :</strong> ' . esc_html($value) . '</p>';
        }
    }, 'td_message', 'side', 'high');
});
