<?php
if (!defined('ABSPATH')) { exit; }

/** Public suggestions enter the private review queue and are never public posts. */
function td_suggestion_form() {
    $status = isset($_GET['td_suggestion']) ? sanitize_key(wp_unslash($_GET['td_suggestion'])) : '';
    $notice = '';
    if ($status === 'received') $notice = '<p class="form-notice" role="status">' . esc_html__('Merci. Votre proposition est en attente de relecture par un administrateur. Elle ne sera publiée qu’après vérification.', 'taroudant-discovery') . '</p>';
    elseif ($status === 'error') $notice = '<p class="form-notice" role="alert">' . esc_html__('Veuillez vérifier les champs obligatoires et renvoyer le formulaire.', 'taroudant-discovery') . '</p>';
    ob_start(); echo $notice; ?>
    <form class="contact-form td-suggestion-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
      <input type="hidden" name="action" value="td_submit_suggestion">
      <label class="td-honeypot" aria-hidden="true">Site web<input name="website" tabindex="-1" autocomplete="off"></label>
      <?php wp_nonce_field('td_submit_suggestion', 'td_suggestion_nonce'); ?>
      <label><?php esc_html_e('Nom du lieu', 'taroudant-discovery'); ?><input name="title" required maxlength="160"></label>
      <label><?php esc_html_e('Description et intérêt du lieu', 'taroudant-discovery'); ?><textarea name="description" rows="6" required maxlength="5000"></textarea></label>
      <label><?php esc_html_e('Commune ou localité', 'taroudant-discovery'); ?><input name="locality" required maxlength="160"></label>
      <label><?php esc_html_e('Zone géographique (facultatif)', 'taroudant-discovery'); ?><input name="zone" maxlength="120"></label>
      <label><?php esc_html_e('Coordonnées GPS (facultatif)', 'taroudant-discovery'); ?><input name="coordinates" maxlength="80" placeholder="30.0000, -8.0000"></label>
      <label><?php esc_html_e('Catégorie', 'taroudant-discovery'); ?><input name="category" required maxlength="100"></label>
      <label><?php esc_html_e('Source ou référence cartographique (URL)', 'taroudant-discovery'); ?><input type="url" name="source_url" required maxlength="500"></label>
      <label><?php esc_html_e('Source de la photo ou de l’image (facultatif, URL ; pas d’envoi de fichier)', 'taroudant-discovery'); ?><input type="url" name="photo_url" maxlength="500"></label>
      <p class="description"><?php esc_html_e('Les propositions restent privées jusqu’à ce qu’un administrateur vérifie le lieu, les sources et les droits des images. N’indiquez aucune donnée personnelle sensible.', 'taroudant-discovery'); ?></p>
      <button class="button" type="submit"><?php esc_html_e('Envoyer pour relecture', 'taroudant-discovery'); ?></button>
    </form>
    <?php return ob_get_clean();
}
add_shortcode('td_destination_suggestion_form', 'td_suggestion_form');

function td_submit_suggestion() {
    $back = wp_get_referer() ?: home_url('/');
    if (!isset($_POST['td_suggestion_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['td_suggestion_nonce'])), 'td_submit_suggestion')) wp_die(esc_html__('Le formulaire n’a pas pu être vérifié.', 'taroudant-discovery'));
    if (!empty($_POST['website'])) { wp_safe_redirect(add_query_arg('td_suggestion', 'received', $back)); exit; }
    $rate_key = 'td_suggest_' . hash('sha256', sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'] ?? 'unknown')));
    if (get_transient($rate_key)) { wp_safe_redirect(add_query_arg('td_suggestion', 'error', $back)); exit; }
    $title = sanitize_text_field(wp_unslash($_POST['title'] ?? ''));
    $description = sanitize_textarea_field(wp_unslash($_POST['description'] ?? ''));
    $locality = sanitize_text_field(wp_unslash($_POST['locality'] ?? ''));
    $zone = sanitize_text_field(wp_unslash($_POST['zone'] ?? ''));
    $category = sanitize_text_field(wp_unslash($_POST['category'] ?? ''));
    $coordinates = sanitize_text_field(wp_unslash($_POST['coordinates'] ?? ''));
    $source = esc_url_raw(wp_unslash($_POST['source_url'] ?? ''));
    $photo = esc_url_raw(wp_unslash($_POST['photo_url'] ?? ''));
    if (strlen($title) < 2 || !$description || !$locality || !$category || !wp_http_validate_url($source) || ($photo && !wp_http_validate_url($photo))) { wp_safe_redirect(add_query_arg('td_suggestion', 'error', $back)); exit; }
    $body = "Localité : {$locality}\nZone suggérée (non vérifiée) : {$zone}\nCatégorie : {$category}\nCoordonnées fournies (non vérifiées) : {$coordinates}\nSource : {$source}\nSource photo : {$photo}\n\n{$description}";
    $id = wp_insert_post(array('post_type' => 'td_suggestion', 'post_status' => 'pending', 'post_title' => $title, 'post_content' => $body), true);
    if (is_wp_error($id)) wp_die(esc_html__('La proposition n’a pas pu être enregistrée.', 'taroudant-discovery'));
    update_post_meta($id, 'td_suggestion_source_url', $source);
    update_post_meta($id, 'td_suggestion_photo_url', $photo);
    update_post_meta($id, 'td_suggestion_coordinates_unverified', $coordinates);
    update_post_meta($id, 'td_suggestion_zone_unverified', $zone);
    set_transient($rate_key, 1, 10 * MINUTE_IN_SECONDS);
    $admin = get_option('admin_email');
    if ($admin) wp_mail($admin, __('Une proposition de lieu attend une relecture', 'taroudant-discovery'), sprintf(__("Une nouvelle proposition est en attente de relecture : %s\nÀ relire dans WordPress Admin → Suggestions de lieux.", 'taroudant-discovery'), $title));
    wp_safe_redirect(add_query_arg('td_suggestion', 'received', $back)); exit;
}
add_action('admin_post_td_submit_suggestion', 'td_submit_suggestion');
add_action('admin_post_nopriv_td_submit_suggestion', 'td_submit_suggestion');
