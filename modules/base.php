<?php

class heraBase
{
    public function __construct()
    {
        global $heraSetting;

        add_action('after_setup_theme', array($this, 'theme_setup'));

        remove_action('rest_api_init', 'wp_oembed_register_route');
        remove_action('wp_head', 'wp_oembed_add_discovery_links');
        remove_action('wp_head', 'wp_oembed_add_host_js');
        remove_action('wp_head', 'rest_output_link_wp_head');
        remove_action('template_redirect', 'rest_output_link_header', 11, 0);
        remove_action('wp_head', 'wp_generator');
        remove_action('wp_head', 'wlwmanifest_link');
        remove_action('wp_head', 'feed_links', 2);
        remove_action('wp_head', 'feed_links_extra', 3);
        remove_action('wp_head', 'rsd_link');
        remove_action('wp_head', 'wp_shortlink_wp_head');
        remove_action('wp_head', 'parent_post_rel_link');
        remove_action('wp_head', 'adjacent_posts_rel_link_wp_head');
        remove_action('wp_enqueue_scripts', 'wp_common_block_scripts_and_styles');

        remove_filter('oembed_dataparse', 'wp_filter_oembed_result', 10);

        add_filter('pre_option_link_manager_enabled', '__return_true');
        add_filter('embed_oembed_discover', '__return_false');

        if ($heraSetting->get_setting('disable_block_editor')) {
            add_filter('use_block_editor_for_post', '__return_false', 999);
        }

        if ($heraSetting->get_setting('hide_admin_bar')) {
            add_filter('show_admin_bar', '__return_false');
        }

        add_action('edit_category_form_fields', array($this, 'add_category_cover_form_item'));
        add_action('edited_terms', array($this, 'update_my_category_fields'));
        add_filter('template_include', array($this, 'category_card_template'), 1);

        add_action('wp_enqueue_scripts', array($this, 'enqueue_styles'));
        add_action('admin_enqueue_scripts', array($this, 'admin_enqueue_scripts'));

        add_filter('the_content', array($this, 'hera_image_zoom'), 99);
        add_action('wp_head', array($this, 'head_output'));
        add_action('wp_head', array($this, 'custom_headcode'), 99);
        add_action('wp_footer', array($this, 'custom_javascript'), 99);
        add_action('rss2_head', array($this, 'custom_rss_tag'));

        if ($heraSetting->get_setting('title_sep')) {
            add_filter('document_title_separator', array($this, 'custom_title_separator'));
        }

        add_filter('body_class', array($this, 'hack_body_class'));

        if ($heraSetting->get_setting('gravatar_proxy')) {
            add_filter('get_avatar_url', array($this, 'gravatar_proxy'), 10, 3);
        }

        if ($heraSetting->get_setting('exclude_status')) {
            add_filter('pre_get_posts', array($this, 'exclude_post_format'));
        }

        if ($heraSetting->get_setting('toc')) {
            add_filter('the_content', array($this, 'hera_toc'));
        }
    }

    public function theme_setup()
    {
        add_theme_support('html5', array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
        ));
        add_theme_support('post-formats', array('status'));
        add_theme_support('title-tag');
        add_theme_support('post-thumbnails');
        register_nav_menu('hera', 'hera');
    }

    public function custom_title_separator($sep)
    {
        global $heraSetting;
        $custom = $heraSetting->get_setting('title_sep');
        return $custom ? $custom : $sep;
    }

    public function custom_headcode()
    {
        global $heraSetting;
        $headcode = $heraSetting->get_setting('headcode');
        if ($headcode) {
            echo $headcode . "\n";
        }
    }

    public function custom_javascript()
    {
        global $heraSetting;
        $js = $heraSetting->get_setting('javascript');
        if ($js) {
            $trimmed = trim((string) $js);
            if (stripos($trimmed, '<script') !== false) {
                echo $trimmed . "\n";
            } else {
                echo '<script>' . $trimmed . "</script>\n";
            }
        }
    }

    public function custom_rss_tag()
    {
        global $heraSetting;
        $rss_tag = $heraSetting->get_setting('rss_tag');
        if ($rss_tag) {
            echo $rss_tag . "\n";
        }
    }

    public function hack_body_class($classes)
    {
        global $heraSetting;
        if ($heraSetting->get_setting('single_column')) {
            $classes[] = 'is-singleColumn';
        }
        return $classes;
    }

    public function gravatar_proxy($url, $id_or_email, $args)
    {
        global $heraSetting;
        $proxy = trim((string) $heraSetting->get_setting('gravatar_proxy'));
        if (!$proxy) {
            return $url;
        }
        return str_replace(
            array('www.gravatar.com', 'cn.gravatar.com', '0.gravatar.com', '1.gravatar.com', '2.gravatar.com', 'secure.gravatar.com'),
            $proxy,
            $url
        );
    }

    public function hera_toc($content)
    {
        global $heraSetting;

        if (!is_singular() || !in_the_loop() || !is_main_query()) {
            return $content;
        }

        $raw_start = $heraSetting->get_setting('toc_start');
        $toc_start = (int) preg_replace('/[^0-9]/', '', (string) $raw_start);
        if ($toc_start < 1 || $toc_start > 6) {
            $toc_start = 3;
        }

        $items = [];
        $count = 0;
        $pattern = '/<h([' . $toc_start . '-6])(\b[^>]*)>(.*?)<\/h\1>/is';

        $updated_content = preg_replace_callback($pattern, function ($match) use (&$items, &$count) {
            $count++;
            $level = (int) $match[1];
            $attrs = $match[2];
            $inner = $match[3];

            if (preg_match('/\bid=(["\'])([^"\']+)\1/i', $attrs, $id_match)) {
                $id = $id_match[2];
            } else {
                $id = 'toc-' . $count;
                $attrs = ' id="' . esc_attr($id) . '"' . $attrs;
            }

            $items[] = [
                'level' => $level,
                'id'    => $id,
                'title' => trim(wp_strip_all_tags($inner)),
            ];

            return sprintf('<h%d%s>%s</h%d>', $level, $attrs, $inner, $level);
        }, $content);

        if (empty($items) || $updated_content === null) {
            return $content;
        }

        $toc = '<ul>';
        $stack = [$items[0]['level']];

        foreach ($items as $index => $item) {
            $level = $item['level'];
            $current_top = end($stack);

            if ($index === 0) {
                $toc .= sprintf('<li><a href="#%s">%s</a>', esc_attr($item['id']), esc_html($item['title']));
                continue;
            }

            if ($level > $current_top) {
                $toc .= '<ul>';
                $stack[] = $level;
                $toc .= sprintf('<li><a href="#%s">%s</a>', esc_attr($item['id']), esc_html($item['title']));
            } elseif ($level < $current_top) {
                while (count($stack) > 1 && end($stack) > $level) {
                    $toc .= '</li></ul>';
                    array_pop($stack);
                }
                $toc .= '</li>';
                $toc .= sprintf('<li><a href="#%s">%s</a>', esc_attr($item['id']), esc_html($item['title']));
            } else {
                $toc .= '</li>';
                $toc .= sprintf('<li><a href="#%s">%s</a>', esc_attr($item['id']), esc_html($item['title']));
            }
        }

        while (count($stack) > 1) {
            $toc .= '</li></ul>';
            array_pop($stack);
        }
        $toc .= '</li></ul>';

        return '<details class="hArticle--toc" open><summary>' . esc_html__('Table of content', 'Hera') . '</summary>' . $toc . '</details>' . $updated_content;
    }

    public function exclude_post_format($query)
    {
        if ($query->is_home() && $query->is_main_query()) {
            $tax_query = $query->get('tax_query');
            if (!is_array($tax_query)) {
                $tax_query = array();
            }
            $tax_query[] = array(
                'taxonomy' => 'post_format',
                'field' => 'slug',
                'terms' => array('post-format-status'),
                'operator' => 'NOT IN',
            );
            $query->set('tax_query', $tax_query);
        }
    }

    public function head_output()
    {
        global $wp, $post, $heraSetting;

        $current_url = home_url($wp->request);
        $og_title    = wp_get_document_title();

        $ogmeta  = '<meta property="og:title" content="' . esc_attr($og_title) . '">' . "\n";
        $ogmeta .= '<meta property="og:url" content="' . esc_url($current_url) . '">' . "\n";

        $description = '';
        $blog_name   = get_bloginfo('name');

        if (is_singular() && $post instanceof WP_Post) {
            $ID         = $post->ID;
            $author     = $post->post_author;
            $post_image = hera_get_background_image($ID);

            if ($post_image) {
                $ogmeta .= '<meta property="og:image" content="' . esc_url($post_image) . '">' . "\n";
            }

            $custom_desc = get_post_meta($ID, '_description', true);
            if (!$custom_desc) {
                $custom_desc = get_post_meta($ID, '_desription', true);
            }

            if ($custom_desc) {
                $description = (string) $custom_desc;
            } else {
                $description = sprintf(
                    __('%1$s, by %2$s, published on %3$s', 'Hera'),
                    $post->post_title,
                    get_the_author_meta('nickname', $author),
                    get_the_date('Y-m-d', $ID)
                );
            }

            echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
            $ogmeta .= '<meta property="og:description" content="' . esc_attr($description) . '">' . "\n";
            $ogmeta .= '<meta property="og:type" content="article">' . "\n";
            echo $ogmeta;

            $twitter_meta = '<meta name="twitter:card" content="summary_large_image">' . "\n";
            if ($post_image) {
                $twitter_meta .= '<meta name="twitter:image:src" content="' . esc_url($post_image) . '">' . "\n";
            }
            $twitter_meta .= '<meta name="twitter:title" content="' . esc_attr($post->post_title) . '">' . "\n";
            $twitter_meta .= '<meta name="twitter:description" content="' . esc_attr($description) . '">' . "\n";
            echo $twitter_meta;
        } else {
            $image = '';
            if (is_home()) {
                $description = (string) $heraSetting->get_setting('description');
                $image       = (string) $heraSetting->get_setting('og_default_thumb');
            } elseif (is_category()) {
                $cat_desc    = trim(wp_strip_all_tags((string) category_description()));
                $description = single_cat_title('', false) . ($cat_desc ? ' - ' . $cat_desc : '');
                $tax         = get_queried_object();
                if ($tax instanceof WP_Term) {
                    $image = (string) get_term_meta($tax->term_id, '_thumb', true);
                }
            } elseif (is_tag()) {
                $description = trim(wp_strip_all_tags((string) tag_description()));
                $tax         = get_queried_object();
                if ($tax instanceof WP_Term) {
                    $image = (string) get_term_meta($tax->term_id, '_thumb', true);
                }
            } elseif (is_search()) {
                $description = sprintf(
                    __('%1$s: Search results for "%2$s"', 'Hera'),
                    $blog_name,
                    get_search_query(false)
                );
                $image = (string) $heraSetting->get_setting('og_default_thumb');
            } else {
                $description = (string) $heraSetting->get_setting('description');
                $image       = (string) $heraSetting->get_setting('og_default_thumb');
            }

            $description = mb_substr((string) $description, 0, 220, 'utf-8');
            echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
            if ($image) {
                $ogmeta .= '<meta property="og:image" content="' . esc_url($image) . '">' . "\n";
            }
            $ogmeta .= '<meta property="og:description" content="' . esc_attr($description) . '">' . "\n";
            $ogmeta .= '<meta property="og:type" content="website">' . "\n";
            echo $ogmeta;
        }
    }

    public function hera_image_zoom($content)
    {
        global $heraSetting;

        if (!$heraSetting->get_setting('image_zoom')) {
            return $content;
        }

        $pattern     = '/<a(?![^>]*\bdata-action=)([^>]*?)href=(["\'])([^"\']+\.(?:bmp|gif|jpeg|jpg|png|webp|avif)(?:\?[^"\']*)?)\2([^>]*)>(.*?)<\/a>/i';
        $replacement = '<a$1href=$2$3$2 data-action="imageZoomIn"$4>$5</a>';
        $result      = preg_replace($pattern, $replacement, $content);

        return $result !== null ? $result : $content;
    }

    public function admin_enqueue_scripts($hook = '')
    {
        if (in_array($hook, ['term.php', 'edit-tags.php'], true) && isset($_GET['taxonomy']) && $_GET['taxonomy'] === 'category') {
            wp_enqueue_media();
            wp_enqueue_script('hera-setting', get_template_directory_uri() . '/build/js/setting.min.js', ['jquery'], HERA_VERSION, true);
            wp_localize_script(
                'hera-setting',
                'obvInit',
                [
                    'is_single' => is_singular(),
                    'post_id' => get_the_ID(),
                    'restfulBase' => esc_url_raw(rest_url()),
                    'nonce' => wp_create_nonce('wp_rest'),
                    'ajaxurl' => admin_url('admin-ajax.php'),
                    'success_message' => __('Setting saved success!', 'Hera'),
                    'error_message' => __('Failed to save settings.', 'Hera'),
                    'upload_title' => __('Upload Image', 'Hera'),
                    'upload_button' => __('Set Category Image', 'Hera'),
                ]
            );
        }
    }

    public function enqueue_styles()
    {
        global $heraSetting;

        wp_dequeue_style('global-styles');
        wp_enqueue_style('hera-style', get_template_directory_uri() . '/build/css/misc.css', array(), HERA_VERSION, 'all');
        wp_enqueue_script('hera-script', get_template_directory_uri() . '/build/js/misc.js', array(), HERA_VERSION, true);
        wp_localize_script(
            'hera-script',
            'obvInit',
            [
                'is_single' => is_singular(),
                'post_id' => get_the_ID(),
                'restfulBase' => esc_url_raw(rest_url()),
                'nonce' => wp_create_nonce('wp_rest'),
                'darkmode' => (bool) $heraSetting->get_setting('darkmode'),
                'image_zoom' => (bool) $heraSetting->get_setting('image_zoom'),
                'version' => HERA_VERSION,
                'is_archive' => is_archive(),
                'archive_id' => get_queried_object_id(),
                'hide_home_cover' => (bool) $heraSetting->get_setting('hide_home_cover'),
                'comment_success_text' => __('Comment submitted successfully!', 'Hera'),
                'comment_moderation_text' => __('Your comment is awaiting moderation.', 'Hera'),
                'comment_error_text' => __('Failed to submit comment. Please try again.', 'Hera'),
                'now_text' => __('Just now', 'Hera'),
                'copy_success_text' => __('Link copied to clipboard!', 'Hera'),
                'copy_error_text' => __('Failed to copy link.', 'Hera'),
                'like_success_text' => __('Thanks for your like!', 'Hera'),
                'like_error_text' => __('Action failed. Please try again.', 'Hera'),
                'theme_dark_label' => __('Dark mode', 'Hera'),
                'theme_light_label' => __('Light mode', 'Hera'),
                'theme_auto_label' => __('System theme', 'Hera'),
            ]
        );
        if ($heraSetting->get_setting('css')) {
            wp_add_inline_style('hera-style', $heraSetting->get_setting('css'));
        }
        if ($heraSetting->get_setting('disable_block_css')) {
            wp_dequeue_style('wp-block-library');
            wp_dequeue_style('wp-block-library-theme');
            wp_dequeue_style('wc-blocks-style');
        }
        if (is_singular()) {
            wp_enqueue_script('comment-reply');
        }
    }

    public function category_card_template($template_path)
    {
        if (is_category()) {
            $category_id = get_queried_object_id();
            $card        = get_term_meta($category_id, '_card', true);
            if ($card) {
                $template_path = get_template_directory() . '/category-travel.php';
            }
        }
        return $template_path;
    }

    public function update_my_category_fields($term_id)
    {
        if (!current_user_can('manage_categories')) {
            return;
        }

        if (
            !isset($_POST['hera_category_meta_nonce']) ||
            !wp_verify_nonce(wp_unslash($_POST['hera_category_meta_nonce']), 'hera_category_meta')
        ) {
            return;
        }

        if (isset($_POST['taxonomy']) && $_POST['taxonomy'] === 'category') {
            $cover = isset($_POST['_category_cover']) ? esc_url_raw(trim(wp_unslash($_POST['_category_cover']))) : '';
            if ($cover) {
                update_term_meta($term_id, '_thumb', $cover);
            } else {
                delete_term_meta($term_id, '_thumb');
            }

            if (!empty($_POST['_category_card'])) {
                update_term_meta($term_id, '_card', 1);
            } else {
                delete_term_meta($term_id, '_card');
            }
        }
    }

    public function add_category_cover_form_item($category)
    {
        $cover = (string) get_term_meta($category->term_id, '_thumb', true);
        $card  = (int) get_term_meta($category->term_id, '_card', true);
        wp_nonce_field('hera_category_meta', 'hera_category_meta_nonce');
?>
        <table class="form-table">
            <tr class="form-field">
                <th scope="row" valign="top"><label for="_category_cover"><?php esc_html_e('Cover', 'Hera'); ?></label></th>
                <td><input name="_category_cover" id="_category_cover" type="text" size="40" aria-required="false" value="<?php echo esc_attr($cover); ?>" class="regular-text ltr" />
                    <p class="description"><button type="button" id="upload-categoryCover" class="button"><?php esc_html_e('Upload', 'Hera'); ?></button></p>
                    <p class="description"><?php esc_html_e('Category cover url.', 'Hera'); ?></p>
                </td>
            </tr>
            <tr class="form-field">
                <th scope="row"><?php esc_html_e('Card Template', 'Hera'); ?></th>
                <td>
                    <fieldset>
                        <legend class="screen-reader-text"><span>
                                <?php esc_html_e('Card Template', 'Hera'); ?></span></legend><label for="_category_card">
                            <input name="_category_card" type="checkbox" id="_category_card" value="1" <?php checked($card, 1); ?>>
                            <?php esc_html_e('Use Card Template', 'Hera'); ?></label>
                    </fieldset>
                </td>
            </tr>
        </table>
<?php }
}

class_alias('heraBase', 'heraBass');
new heraBase();
