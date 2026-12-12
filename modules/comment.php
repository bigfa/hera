<?php

class heraComment
{
    /** @var array<string, bool>|null */
    private $friend_hosts = null;

    public function __construct()
    {
        global $heraSetting;
        add_action('rest_api_init', array($this, 'register_routes'));

        if ($heraSetting->get_setting('show_parent')) {
            add_filter('get_comment_text', array($this, 'hack_get_comment_text'), 0, 2);
        }
        if ($heraSetting->get_setting('disable_comment_link')) {
            add_filter('get_comment_author_link', array($this, 'get_comment_author_link_hack'), 10, 3);
        }
        if ($heraSetting->get_setting('friend_icon') && !is_admin()) {
            add_filter('get_comment_author', array($this, 'show_friend_icon'), 10, 3);
        }
    }

    private function normalize_host($host)
    {
        $host = strtolower(trim((string) $host));
        if (strpos($host, 'www.') === 0) {
            $host = substr($host, 4);
        }
        return $host;
    }

    public function is_friend($host = '')
    {
        $normalized = $this->normalize_host($host);
        if ($normalized === '') {
            return false;
        }

        if ($this->friend_hosts === null) {
            $this->friend_hosts = [];
            $bookmarks = get_bookmarks();
            if (is_array($bookmarks)) {
                foreach ($bookmarks as $bookmark) {
                    $bookmark_host = parse_url((string) $bookmark->link_url, PHP_URL_HOST);
                    if ($bookmark_host) {
                        $this->friend_hosts[$this->normalize_host($bookmark_host)] = true;
                    }
                }
            }
        }

        return isset($this->friend_hosts[$normalized]);
    }

    public function show_friend_icon($comment_author, $comment_id, $comment)
    {
        $comment_author_url = isset($comment->comment_author_url) ? (string) $comment->comment_author_url : '';
        $host = $comment_author_url ? parse_url($comment_author_url, PHP_URL_HOST) : '';

        if (!$host || !$this->is_friend($host)) {
            return $comment_author;
        }

        return $comment_author . '<svg viewBox="0 0 64 64" width="16" height="16" fill="none" role="img" aria-label="' . esc_attr__('Friend of author.', 'Hera') . '" focusable="false" class="friend--icon"><title>' . esc_html__('Friend of author.', 'Hera') . '</title><path fill-rule="evenodd" clip-rule="evenodd" d="M56.48 38.3C58.13 36.58 60 34.6 60 32c0-2.6-1.88-4.57-3.52-6.3-.95-.97-1.98-2.05-2.3-2.88-.33-.82-.35-2.17-.38-3.49-.02-2.43-.07-5.2-2-7.13-1.92-1.92-4.7-1.97-7.13-2h-.43c-1.17-.02-2.29-.04-3.07-.38-.87-.37-1.9-1.35-2.87-2.3C36.58 5.89 34.6 4 32 4c-2.6 0-4.57 1.88-6.3 3.53-.97.94-2.05 1.97-2.88 2.3-.82.32-2.17.34-3.49.37-2.43.03-5.2.08-7.13 2-1.92 1.93-1.97 4.7-2 7.13v.43c-.02 1.17-.04 2.29-.38 3.06-.37.88-1.35 1.9-2.3 2.88C5.89 27.43 4 29.4 4 32c0 2.6 1.88 4.58 3.53 6.3.94.98 1.97 2.05 2.3 2.88.32.82.34 2.17.37 3.49.03 2.43.08 5.2 2 7.13 1.93 1.93 4.7 1.98 7.13 2h.43c1.17.02 2.29.04 3.06.38.88.37 1.9 1.34 2.88 2.3C27.43 58.13 29.4 60 32 60c2.6 0 4.58-1.88 6.3-3.52.98-.95 2.05-1.98 2.88-2.3.82-.33 2.17-.35 3.49-.38 2.43-.02 5.2-.07 7.13-2 1.93-1.92 1.98-4.7 2-7.13v-.43c.02-1.17.04-2.29.38-3.07.37-.87 1.34-1.9 2.3-2.87zM33.1 45.15c-.66.47-1.55.47-2.22 0C27.57 42.8 18 35.76 18 28.9c0-6.85 6.5-10.25 13.26-4.45.43.37 1.05.37 1.48 0 6.76-5.8 13.27-2.4 13.26 4.45 0 6.56-9.57 13.9-12.89 16.24z" fill="#FFC017"></path></svg>';
    }

    public function get_comment_author_link_hack($comment_author_link, $comment_author, $comment_id)
    {
        return $comment_author;
    }

    public function register_routes()
    {
        $id_arg = array(
            'id' => array(
                'required' => true,
                'validate_callback' => function ($param) {
                    return is_numeric($param) && (int) $param > 0;
                },
                'sanitize_callback' => 'absint',
            ),
        );

        register_rest_route('hera/v1', '/comment', array(
            'methods' => 'POST',
            'callback' => array($this, 'handle_comment_post'),
            'permission_callback' => '__return_true',
        ));

        register_rest_route('hera/v1', '/view', array(
            'methods' => 'POST',
            'callback' => array($this, 'handle_post_view'),
            'permission_callback' => '__return_true',
            'args' => $id_arg,
        ));

        register_rest_route('hera/v1', '/like', array(
            'methods' => 'POST',
            'callback' => array($this, 'handle_post_like'),
            'permission_callback' => '__return_true',
            'args' => $id_arg,
        ));

        register_rest_route('hera/v1', '/archive/(?P<id>\d+)', array(
            'methods' => 'POST',
            'callback' => array($this, 'handle_archive_view'),
            'permission_callback' => '__return_true',
            'args' => $id_arg,
        ));
    }

    public function handle_archive_view($request)
    {
        $term_id = absint($request['id']);
        $term    = get_term($term_id);

        if (!$term || is_wp_error($term)) {
            return new WP_REST_Response([
                'code' => 404,
                'message' => is_wp_error($term) ? $term->get_error_message() : __('Term not found.', 'Hera'),
            ], 404);
        }

        $views = (int) get_term_meta($term_id, HERA_ARCHIVE_VIEW_KEY, true);
        $views++;
        update_term_meta($term_id, HERA_ARCHIVE_VIEW_KEY, $views);

        return [
            'code' => 200,
            'message' => __('Success', 'Hera'),
            'data' => $views,
        ];
    }

    public function hack_get_comment_text($comment_text, $comment)
    {
        if (!is_comment_feed() && $comment && $comment->comment_parent) {
            $parent = get_comment($comment->comment_parent);
            if ($parent) {
                $parent_link = esc_url(get_comment_link($parent));
                $name        = esc_html($parent->comment_author);

                $comment_text = '<a href="' . $parent_link . '" class="hComment--parent">@' . $name . '</a>' . $comment_text;
            }
        }
        return $comment_text;
    }

    public function handle_post_view($request)
    {
        $post_id = absint($request['id']);
        $post    = get_post($post_id);

        if (!$post || $post->post_status !== 'publish') {
            return new WP_REST_Response([
                'code' => 404,
                'message' => __('Post not found.', 'Hera'),
            ], 404);
        }

        $post_views = (int) get_post_meta($post_id, HERA_POST_VIEW_KEY, true);
        $post_views++;
        update_post_meta($post_id, HERA_POST_VIEW_KEY, $post_views);

        return [
            'code' => 200,
            'message' => __('Success', 'Hera'),
            'data' => $post_views,
        ];
    }

    public function handle_post_like($request)
    {
        $post_id = absint($request['id']);
        $post    = get_post($post_id);

        if (!$post || $post->post_status !== 'publish') {
            return new WP_REST_Response([
                'code' => 404,
                'message' => __('Post not found.', 'Hera'),
            ], 404);
        }

        $post_likes = (int) get_post_meta($post_id, HERA_POST_LIKE_KEY, true);
        $post_likes++;
        update_post_meta($post_id, HERA_POST_LIKE_KEY, $post_likes);

        return [
            'code' => 200,
            'message' => __('Success', 'Hera'),
            'data' => $post_likes,
        ];
    }

    public function handle_comment_post($request)
    {
        $params  = wp_unslash($request->get_params());
        $comment = wp_handle_comment_submission($params);

        if (is_wp_error($comment)) {
            $status  = 400;
            $err_data = $comment->get_error_data();
            if (is_int($err_data) && $err_data >= 400 && $err_data < 600) {
                $status = $err_data;
            } elseif (is_array($err_data) && isset($err_data['response'])) {
                $status = (int) $err_data['response'];
            }

            return new WP_REST_Response([
                'code' => $status,
                'message' => wp_strip_all_tags($comment->get_error_message()),
            ], $status);
        }

        $user            = wp_get_current_user();
        $cookies_consent = !empty($params['wp-comment-cookies-consent']);
        do_action('set_comment_cookies', $comment, $user, $cookies_consent);
        $GLOBALS['comment'] = $comment;

        return [
            'code' => 200,
            'message' => __('Success', 'Hera'),
            'data' => [
                'author_avatar_urls' => esc_url_raw(get_avatar_url($comment->comment_author_email, array('size' => 64))),
                'comment_author' => $comment->comment_author,
                'comment_author_url' => esc_url_raw($comment->comment_author_url),
                'comment_content' => get_comment_text($comment->comment_ID),
                'comment_date' => wp_date('Y-m-d', strtotime($comment->comment_date)),
                'comment_date_gmt' => $comment->comment_date_gmt,
                'comment_ID' => (int) $comment->comment_ID,
                'comment_approved' => (string) $comment->comment_approved,
            ],
        ];
    }
}

new heraComment();

function hera_comment($comment, $args, $depth)
{
    $GLOBALS['comment'] = $comment;
    switch ($comment->comment_type):
        case 'pingback':
        case 'trackback':
?>
            <li <?php comment_class(); ?> id="comment-<?php comment_ID(); ?>">
                <div class="pingback-content"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M12.5 9.68l.6-.6a5 5 0 0 1 1.02 7.87l-2.83 2.83a5 5 0 0 1-7.07-7.07l2.38-2.38c0 .43.05.86.12 1.3l-1.8 1.79a4 4 0 0 0 5.67 5.65l2.82-2.83a4 4 0 0 0-1.04-6.4l.14-.16zm-1 4.64l-.6.6a5 5 0 0 1-1.02-7.87l2.83-2.83a5 5 0 0 1 7.07 7.07l-2.38 2.39c0-.43-.05-.87-.12-1.3l1.8-1.8a4 4 0 1 0-5.67-5.65L10.6 7.76a4 4 0 0 0 1.04 6.4l-.13.16z" fill="currentColor"></path>
                    </svg><?php comment_author_link(); ?></div>
            <?php
            break;
        default:
            global $post, $heraSetting;
            $post_id     = $post ? (int) $post->ID : (int) $comment->comment_post_ID;
            $max_depth   = isset($args['max_depth']) ? (int) $args['max_depth'] : 0;
            $can_reply   = comments_open($post_id)
                && (!get_option('comment_registration') || is_user_logged_in())
                && ($max_depth === 0 || $depth < $max_depth);
            $is_post_author = !empty($comment->user_id)
                && $post
                && (int) $comment->user_id === (int) $post->post_author
                && $heraSetting->get_setting('show_author')
                && !is_admin();
            ?>
            <li <?php comment_class('hComment--item'); ?> itemtype="http://schema.org/Comment" data-id="<?php comment_ID(); ?>" itemscope="" itemprop="comment" id="comment-<?php comment_ID(); ?>">
                <div class="hComment--body">
                    <header class="hComment--header">
                        <div class="hComment--avatar">
                            <img height="42" width="42" alt="<?php echo esc_attr($comment->comment_author); ?>" src="<?php echo esc_url(get_avatar_url($comment, array('size' => 96))); ?>" class="avatar" />
                        </div>
                        <div class="hComment--meta">
                            <?php echo get_comment_author_link(); ?>
                            <?php if ($is_post_author) : ?>
                                <svg aria-label="<?php esc_attr_e('Post Author', 'Hera'); ?>" role="img" viewBox="0 0 40 40" class="author--icon">
                                    <title><?php esc_html_e('Post Author', 'Hera'); ?></title>
                                    <path d="M19.998 3.094 14.638 0l-2.972 5.15H5.432v6.354L0 14.64 3.094 20 0 25.359l5.432 3.137v5.905h5.975L14.638 40l5.36-3.094L25.358 40l3.232-5.6h6.162v-6.01L40 25.359 36.905 20 40 14.641l-5.248-3.03v-6.46h-6.419L25.358 0l-5.36 3.094Zm7.415 11.225 2.254 2.287-11.43 11.5-6.835-6.93 2.244-2.258 4.587 4.581 9.18-9.18Z"></path>
                                </svg>
                            <?php endif; ?>
                            <?php if ($can_reply) : ?>
                                <button type="button" class="comment-reply-link u-cursorPointer" aria-label="<?php echo esc_attr(sprintf(__('Reply to %s', 'Hera'), $comment->comment_author)); ?>" onclick="return addComment.moveForm('comment-<?php echo (int) $comment->comment_ID; ?>', '<?php echo (int) $comment->comment_ID; ?>', 'respond', '<?php echo $post_id; ?>')"><svg viewBox="0 0 24 24" width="14" height="14" aria-hidden="true"><g><path d="M12 3.786c-4.556 0-8.25 3.694-8.25 8.25s3.694 8.25 8.25 8.25c1.595 0 3.081-.451 4.341-1.233l1.054 1.7c-1.568.972-3.418 1.534-5.395 1.534-5.661 0-10.25-4.589-10.25-10.25S6.339 1.786 12 1.786s10.25 4.589 10.25 10.25c0 .901-.21 1.77-.452 2.477-.592 1.731-2.343 2.477-3.917 2.334-1.242-.113-2.307-.74-3.013-1.647-.961 1.253-2.45 2.011-4.092 1.78-2.581-.363-4.127-2.971-3.76-5.578.366-2.606 2.571-4.688 5.152-4.325 1.019.143 1.877.637 2.519 1.342l1.803.258-.507 3.549c-.187 1.31.761 2.509 2.079 2.629.915.083 1.627-.356 1.843-.99.2-.585.345-1.224.345-1.83 0-4.556-3.694-8.25-8.25-8.25zm-.111 5.274c-1.247-.175-2.645.854-2.893 2.623-.249 1.769.811 3.143 2.058 3.319 1.247.175 2.645-.854 2.893-2.623.249-1.769-.811-3.144-2.058-3.319z"></path></g></svg></button>
                            <?php endif; ?>
                            <time class="hComment--time" itemprop="datePublished" datetime="<?php echo esc_attr(get_comment_date('c')); ?>"><?php echo esc_html(human_time_diff(get_comment_time('U'), current_time('U')) . __(' ago', 'Hera')); ?></time>
                        </div>
                    </header>
                    <div class="hComment--content" itemprop="description">
                        <?php if ($comment->comment_approved === '0') : ?>
                            <p class="hComment--awaiting"><?php esc_html_e('Your comment is awaiting moderation.', 'Hera'); ?></p>
                        <?php endif; ?>
                        <?php comment_text(); ?>
                    </div>
                </div>
    <?php
            break;
    endswitch;
}
