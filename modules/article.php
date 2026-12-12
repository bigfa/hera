<?php

/**
 * Extract image URLs from raw post content with per-request static caching.
 *
 * @param int $post_id Post ID.
 * @return array<string>
 */
function hera_extract_post_images($post_id)
{
    static $cache = [];

    $post_id = $post_id ? (int) $post_id : (int) get_the_ID();
    if (!$post_id) {
        return [];
    }

    if (array_key_exists($post_id, $cache)) {
        return $cache[$post_id];
    }

    $content = (string) get_post_field('post_content', $post_id);
    preg_match_all('/<img[^>]+src=[\'"]([^\'"]+)[\'"][^>]*>/i', $content, $matches);
    $cache[$post_id] = !empty($matches[1]) ? $matches[1] : [];

    return $cache[$post_id];
}

function hera_get_background_image($post_id, $width = null, $height = null)
{
    global $heraSetting;

    $post_id = $post_id ? (int) $post_id : (int) get_the_ID();
    $output  = '';

    if (has_post_thumbnail($post_id)) {
        $thumb = wp_get_attachment_image_src(get_post_thumbnail_id($post_id), 'full');
        if (is_array($thumb) && !empty($thumb[0])) {
            $output = $thumb[0];
        }
    }

    if (!$output && get_post_meta($post_id, '_banner', true)) {
        $output = (string) get_post_meta($post_id, '_banner', true);
    }

    if (!$output) {
        $images = hera_extract_post_images($post_id);
        if (!empty($images)) {
            $output = $images[0];
        } else {
            $default_thumb = $heraSetting->get_setting('default_thumbnail');
            $output = $default_thumb ? (string) $default_thumb : '';
        }
    }

    if ($output && $height && $width) {
        $w = (int) $width;
        $h = (int) $height;
        if ($heraSetting->get_setting('upyun')) {
            $output = $output . "!/both/{$w}x{$h}";
        } elseif ($heraSetting->get_setting('oss')) {
            $output = $output . "?x-oss-process=image/crop,w_{$w},h_{$h}";
        } elseif ($heraSetting->get_setting('qiniu')) {
            $output = $output . "?imageView2/1/w/{$w}/h/{$h}";
        }
    }

    return $output;
}

function hera_is_has_image($post_id)
{
    static $cache = [];

    $post_id = $post_id ? (int) $post_id : (int) get_the_ID();
    if (!$post_id) {
        return false;
    }

    if (array_key_exists($post_id, $cache)) {
        return $cache[$post_id];
    }

    if (has_post_thumbnail($post_id) || get_post_meta($post_id, '_banner', true)) {
        $cache[$post_id] = true;
    } else {
        $cache[$post_id] = count(hera_extract_post_images($post_id)) > 0;
    }

    return $cache[$post_id];
}

/**
 * Get post snippet without invoking the_content filters.
 *
 * @param int $post_id Post ID.
 * @param int $length  Max display width.
 * @return string
 */
function hera_get_post_snippet($post_id = 0, $length = 150)
{
    $post_id = $post_id ? (int) $post_id : (int) get_the_ID();
    if (!$post_id) {
        return '';
    }

    $custom = get_post_meta($post_id, '_description', true);
    if (!$custom) {
        $custom = get_post_meta($post_id, '_desription', true);
    }
    if ($custom) {
        return (string) $custom;
    }

    $content = (string) get_post_field('post_content', $post_id);
    $text = wp_strip_all_tags(strip_shortcodes($content), true);
    $text = trim((string) preg_replace('/\s+/u', ' ', $text));

    return mb_strimwidth($text, 0, (int) $length, '...', 'UTF-8');
}

/**
 * Get post image count
 *
 * @since Hera 0.0.9
 */
function hera_get_post_image_count($post_id)
{
    return count(hera_extract_post_images($post_id));
}

function hera_get_post_image_count_text($post_id, $before = '', $after = '')
{
    $count = hera_get_post_image_count($post_id);

    if ($count === 0) {
        return '';
    }

    return $before . sprintf(_n('%d pic', '%d pics', $count, 'Hera'), $count) . $after;
}

/**
 * Get post images
 *
 * @since Hera 0.2.0
 */
function hera_get_post_images($post_id, $count = 3)
{
    $images = hera_extract_post_images($post_id);
    if (empty($images)) {
        return array();
    }

    return array_slice($images, 0, (int) $count);
}
