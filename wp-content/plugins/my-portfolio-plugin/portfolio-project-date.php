<?php

/**
 * Plugin Name: Portfolio Project Date
 * Description: Adds a Project Date meta box for Portfolio post type & displays it on the single portfolio page.
 * Version: 1.0
 * Author: Your Name
 */

// ===============================
// 1. ADD META BOX
// ===============================
function ppd_add_project_date_metabox()
{
    add_meta_box(
        'ppd_project_date_box',
        'Project Date',
        'ppd_project_date_callback',
        'portfolio',
        'side',
        'high'
    );
}
add_action('add_meta_boxes', 'ppd_add_project_date_metabox');

// -------------------------------
// META BOX HTML
// -------------------------------
function ppd_project_date_callback($post)
{
    wp_nonce_field('ppd_save_project_date', 'ppd_project_date_nonce');

    $value = get_post_meta($post->ID, '_ppd_project_date', true);

    echo '<label for="ppd_project_date">Select Project Date:</label>';
    echo '<input style="margin-top:10px;" type="date" id="ppd_project_date" name="ppd_project_date" value="' . esc_attr($value) . '" class="widefat">';
}

// ===============================
// 2. SAVE META BOX DATA
// ===============================
function ppd_save_project_date($post_id)
{

    if (!isset($_POST['ppd_project_date_nonce'])) return;
    if (!wp_verify_nonce($_POST['ppd_project_date_nonce'], 'ppd_save_project_date')) return;

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

    if (isset($_POST['ppd_project_date'])) {
        update_post_meta($post_id, '_ppd_project_date', sanitize_text_field($_POST['ppd_project_date']));
    }
}
add_action('save_post', 'ppd_save_project_date');

// ===============================
// 3. DISPLAY PROJECT DATE ON FRONTEND
// ===============================
function ppd_display_project_date($content)
{

    if (is_singular('portfolio')) {

        $date = get_post_meta(get_the_ID(), '_ppd_project_date', true);

        if ($date) {
            $formatted_date = date('F j, Y', strtotime($date));

            $html = "<p><strong>Project Date:</strong> $formatted_date</p>";

            return $html . $content;
        }
    }

    return $content;
}
add_filter('the_content', 'ppd_display_project_date');
