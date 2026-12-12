<?php

/**
 * Get link items by category id
 *
 * @since Hera 0.0.1
 *
 * @param int|null $id Term ID.
 * @return string Link item list HTML.
 */
function get_the_link_items($id = null)
{
    $args = array(
        'orderby' => 'id',
        'order' => 'DESC',
    );
    if ($id !== null) {
        $args['category'] = (int) $id;
    }

    $bookmarks = get_bookmarks($args);
    $output    = '';
    if (!empty($bookmarks)) {
        $output .= '<ul class="link-items">';
        foreach ($bookmarks as $bookmark) {
            $image = $bookmark->link_image
                ? '<img src="' . esc_url($bookmark->link_image) . '" alt="' . esc_attr($bookmark->link_name) . '" class="avatar">'
                : get_avatar($bookmark->link_notes, 64);
            $output .= '<li class="link-item"><a class="link-item-inner" href="' . esc_url($bookmark->link_url) . '" title="' . esc_attr($bookmark->link_description) . '" target="_blank" rel="noopener noreferrer"><span class="sitename">'
                . $image
                . '<strong>' . esc_html($bookmark->link_name) . '</strong>'
                . esc_html($bookmark->link_description)
                . '<i class="btn">' . esc_html__('visit', 'Hera') . '</i></span></a></li>';
        }
        $output .= '</ul>';
    } else {
        $output = esc_html__('No links yet', 'Hera');
    }
    return $output;
}

/**
 * Get link items
 *
 * @since Hera 0.0.1
 *
 * @return string Link items HTML.
 */
function get_link_items()
{
    $linkcats = get_terms(array(
        'taxonomy' => 'link_category',
    ));
    $result = '';
    if (!empty($linkcats) && !is_wp_error($linkcats)) {
        foreach ($linkcats as $linkcat) {
            $result .= '<h3 class="link-title">' . esc_html($linkcat->name) . '</h3>';
            if ($linkcat->description) {
                $result .= '<div class="link-description">' . esc_html($linkcat->description) . '</div>';
            }
            $result .= get_the_link_items($linkcat->term_id);
        }
    } else {
        $result = get_the_link_items();
    }
    return $result;
}

function hera_get_post_views($post_id = 0)
{
    $post_id      = $post_id ? (int) $post_id : (int) get_the_ID();
    $views_number = (int) get_post_meta($post_id, HERA_POST_VIEW_KEY, true);

    /**
     * Filters the returned views for a post.
     *
     * @since Hera 0.2.4
     */
    return apply_filters('hera_get_post_views', $views_number, $post_id);
}

/**
 * Get post views text
 *
 * @since Hera 0.2.4
 *
 * @param string|false $zero   Text for 0 views.
 * @param string|false $one    Text for 1 view.
 * @param string|false $more   Text for >1 views.
 * @param int          $post   Post ID.
 * @param string       $before Before HTML.
 * @param string       $after  After HTML.
 * @return string
 */
function hera_get_post_views_text($zero = false, $one = false, $more = false, $post = 0, $before = '', $after = '')
{
    $views = hera_get_post_views($post);
    if ($views === 0) {
        return $before . ($zero ? $zero : esc_html__('No views yet', 'Hera')) . $after;
    } elseif ($views === 1) {
        return $before . ($one ? $one : esc_html__('1 View', 'Hera')) . $after;
    } else {
        $formatted = number_format_i18n($views);
        return $before . ($more ? $more : esc_html(sprintf(__('%s Views', 'Hera'), $formatted))) . $after;
    }
}

function hera_get_post_read_time($post_id)
{
    $post_id = $post_id ? (int) $post_id : (int) get_the_ID();
    $content = wp_strip_all_tags(strip_shortcodes((string) get_post_field('post_content', $post_id)));

    // Count CJK characters (Han, Hiragana, Katakana, Hangul)
    preg_match_all('/[\x{4e00}-\x{9fff}\x{3400}-\x{4dbf}\x{3040}-\x{30ff}\x{ac00}-\x{d7af}]/u', $content, $cjk_matches);
    $cjk_count = count($cjk_matches[0]);

    // Count remaining Latin/alphanumeric words
    $non_cjk    = (string) preg_replace('/[\x{4e00}-\x{9fff}\x{3400}-\x{4dbf}\x{3040}-\x{30ff}\x{ac00}-\x{d7af}]/u', ' ', $content);
    $word_count = str_word_count($non_cjk);

    // ~300 CJK chars/min, ~200 Latin words/min
    $minutes = ($cjk_count / 300) + ($word_count / 200);

    $image_count = hera_get_post_image_count($post_id);
    if ($image_count > 0) {
        $minutes += $image_count / 10;
    }

    return max(1, (int) ceil($minutes));
}

function hera_get_post_read_time_text($post_id, $before = '', $after = '')
{
    $reading_time = hera_get_post_read_time($post_id);
    if ($reading_time <= 1) {
        return $before . esc_html__('1 min read', 'Hera') . $after;
    } else {
        return $before . esc_html(sprintf(__('%d min read', 'Hera'), $reading_time)) . $after;
    }
}
