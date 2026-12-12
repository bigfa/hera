<?php

class heraSetting
{
    public $config;

    public function __construct($config = [])
    {
        $this->config = $config;
        add_action('admin_menu', [$this, 'setting_menu']);
        add_action('admin_enqueue_scripts', [$this, 'setting_scripts']);
        add_action('wp_ajax_hera_setting', array($this, 'setting_callback'));
    }

    public function get_config()
    {
        if (!empty($this->config)) {
            return $this->config;
        }

        $this->config = [
            "header" => [
                [
                    'id' => 'basic',
                    'title' => __('Basic Setting', 'Hera'),
                    'icon' => 'basic'
                ],
                [
                    'id' => 'feature',
                    'title' => __('Feature Setting', 'Hera'),
                    'icon' => 'slider'
                ],
                [
                    'id' => 'singular',
                    'title' => __('Singular Setting', 'Hera'),
                    'icon' => 'feature'
                ],
                [
                    'id' => 'meta',
                    'title' => __('SNS Setting', 'Hera'),
                    'icon' => 'social-contact'
                ],
                [
                    'id' => 'custom',
                    'title' => __('Custom Setting', 'Hera'),
                    'icon' => 'interface'
                ]
            ],
            "body" => [
                [
                    'id' => 'basic',
                    'content' => [
                        [
                            'type' => 'textarea',
                            'name' => 'description',
                            'label' => __('Description', 'Hera'),
                            'description' => __('Site description', 'Hera'),
                        ],
                        [
                            'type' => 'textarea',
                            'name' => 'headcode',
                            'label' => __('Headcode', 'Hera'),
                            'description' => __('You can add content to the head tag, such as site verification tags, and so on.', 'Hera'),
                        ],
                        [
                            'type' => 'input',
                            'name' => 'logo',
                            'label' => __('Logo', 'Hera'),
                            'description' => __('Logo address, preferably in a square shape.', 'Hera'),
                        ],
                        [
                            'type' => 'input',
                            'name' => 'sitename',
                            'label' => __('Site Name', 'Hera'),
                            'description' => __('sitename, replace default value.', 'Hera'),
                        ],
                        [
                            'type' => 'input',
                            'name' => 'sitedescription',
                            'label' => __('Site Description', 'Hera'),
                            'description' => __('Description, replace default value.', 'Hera'),
                        ],
                        [
                            'type' => 'input',
                            'name' => 'og_default_thumb',
                            'label' => __('Og default thumb', 'Hera'),
                            'description' => __('Og meta default thumb address.', 'Hera'),
                        ],
                        [
                            'type' => 'input',
                            'name' => 'favicon',
                            'label' => __('Favicon', 'Hera'),
                            'description' => __('Favicon address', 'Hera'),
                        ],
                        [
                            'type' => 'input',
                            'name' => 'title_sep',
                            'label' => __('Title sep', 'Hera'),
                            'description' => __('Default is', 'Hera') . ' <code>-</code>',
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'disable_block_css',
                            'label' => __('Disable block css', 'Hera'),
                            'description' => __('Do not load block-style files.', 'Hera')
                        ],
                        [
                            'type' => 'input',
                            'name' => 'gravatar_proxy',
                            'label' => __('Gravatar proxy', 'Hera'),
                            'description' => __('Gravatar proxy domain,like <code>cravatar.cn</code>', 'Hera'),
                        ],
                        [
                            'type' => 'textarea',
                            'name' => 'rss_tag',
                            'label' => __('RSS Tag', 'Hera'),
                            'description' => __('You can add tag in rss to verify follow.', 'Hera'),
                        ],
                    ]
                ],
                [
                    'id' => 'feature',
                    'docs' => 'https://docs.wpista.com/config/feature.html',
                    'content' => [
                        [
                            'type' => 'switch',
                            'name' => 'auto_update',
                            'label' => __('Update notice', 'Hera'),
                            'description' => __('Get theme update notice.', 'Hera')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'upyun',
                            'label' => __('Upyun CDN', 'Hera'),
                            'description' => __('Make sure all images are uploaded to Upyun, otherwise thumbnails may not display properly.', 'Hera')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'oss',
                            'label' => __('Aliyun OSS CDN', 'Hera'),
                            'description' => __('Make sure all images are uploaded to Aliyun OSS, otherwise thumbnails may not display properly.', 'Hera')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'qiniu',
                            'label' => __('Qiniu OSS CDN', 'Hera'),
                            'description' => __('Make sure all images are uploaded to Qiniu OSS, otherwise thumbnails may not display properly.', 'Hera')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'darkmode',
                            'label' => __('Dark Mode', 'Hera'),
                            'description' => __('Enable dark mode', 'Hera')
                        ],
                        [
                            'type' => 'input',
                            'name' => 'default_thumbnail',
                            'label' => __('Default thumbnail', 'Hera'),
                            'description' => __('Default thumbnail address', 'Hera')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'back2top',
                            'label' => __('Back to top', 'Hera'),
                            'description' => __('Enable back to top', 'Hera')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'single_column',
                            'label' => __('Single column', 'Hera'),
                            'description' => __('Enable single column layout', 'Hera')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'home_image_count',
                            'label' => __('Image count', 'Hera'),
                            'description' => __('Enable image count in homepage', 'Hera')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'home_views',
                            'label' => __('View info', 'Hera'),
                            'description' => __('Enable view info in homepage', 'Hera')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'hide_home_cover',
                            'label' => __('Hide home cover', 'Hera'),
                            'description' => __('Hide home cover', 'Hera')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'exclude_status',
                            'label' => __('Exclude status', 'Hera'),
                            'description' => __('Exclude post type status in homepage', 'Hera')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'disable_block_editor',
                            'label' => __('Disable block editor', 'Hera'),
                            'description' => __('Use the classic editor instead of the block editor.', 'Hera')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'hide_admin_bar',
                            'label' => __('Hide admin bar', 'Hera'),
                            'description' => __('Hide the WordPress admin bar on the frontend.', 'Hera')
                        ],
                    ]
                ],
                [
                    'id' => 'singular',
                    'content' => [
                        [
                            'type' => 'switch',
                            'name' => 'bio',
                            'label' => __('Author bio', 'Hera'),
                            'description' => __('Enable author bio', 'Hera')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'reading_mode',
                            'label' => __('Reading mode', 'Hera'),
                            'description' => __('Enable reading mode', 'Hera')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'update_time',
                            'label' => __('Update time', 'Hera'),
                            'description' => __('Show post last updated time.', 'Hera')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'related',
                            'label' => __('Related posts', 'Hera'),
                            'description' => __('Enable related posts', 'Hera')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'postlike',
                            'label' => __('Post like', 'Hera'),
                            'description' => __('Enable post like', 'Hera')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'post_navigation',
                            'label' => __('Post navigation', 'Hera'),
                            'description' => __('Enable post navigation', 'Hera')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'show_copylink',
                            'label' => __('Copy link', 'Hera'),
                            'description' => __('Enable copy link', 'Hera')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'back2home',
                            'label' => __('Back to home', 'Hera'),
                            'description' => __('Show back to home link after post.', 'Hera')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'show_parent',
                            'label' => __('Show parent comment', 'Hera'),
                            'description' => __('Enable show parent comment', 'Hera')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'toc',
                            'label' => __('Table of content', 'Hera'),
                            'description' => __('Enable table of content', 'Hera')
                        ],
                        [
                            'type' => 'input',
                            'name' => 'toc_start',
                            'label' => __('Start heading', 'Hera'),
                            'description' => __('Start heading level (2-6), default is 3 (h3).', 'Hera')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'show_author',
                            'label' => __('Post Author', 'Hera'),
                            'description' => __('Show post author tip in comment', 'Hera')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'disable_comment_link',
                            'label' => __('Disable comment link', 'Hera'),
                            'description' => __('Disable comment author url', 'Hera')
                        ],
                        [
                            'type' => 'input',
                            'name' => 'no_reply_text',
                            'label' => __('No reply text', 'Hera'),
                            'description' => __('Text display when no comment in current post.', 'Hera')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'friend_icon',
                            'label' => __('Friend icon', 'Hera'),
                            'description' => __('Show icon when comment author url is in blogroll.', 'Hera')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'image_zoom',
                            'label' => __('Post image zoom', 'Hera'),
                            'description' => __('Zoom image when a tag link to image url.', 'Hera')
                        ],
                    ]
                ],
                [
                    'id' => 'meta',
                    'docs' => 'https://docs.wpista.com/config/sns.html',
                    'content' => [
                        [
                            'type' => 'switch',
                            'name' => 'footer_sns',
                            'label' => __('Footer SNS Icons', 'Hera'),
                            'description' => __("Show sns icons in footer, if this setting is on, the footer menu won't be displayed.", 'Hera')
                        ],
                        [
                            'type' => 'input',
                            'name' => 'telegram',
                            'label' => __('Telegram', 'Hera'),
                            'description' => __('Telegram link', 'Hera')
                        ],
                        [
                            'type' => 'input',
                            'name' => 'email',
                            'label' => __('Email', 'Hera'),
                            'description' => __('Your email address', 'Hera')
                        ],
                        [
                            'type' => 'input',
                            'name' => 'instagram',
                            'label' => __('Instagram', 'Hera'),
                            'description' => __('Instagram link', 'Hera')
                        ],
                        [
                            'type' => 'input',
                            'name' => 'twitter',
                            'label' => __('Twitter', 'Hera'),
                            'description' => __('Twitter link', 'Hera')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'rss',
                            'label' => __('RSS', 'Hera'),
                            'description' => __('RSS link', 'Hera')
                        ],
                        [
                            'type' => 'input',
                            'name' => 'github',
                            'label' => __('Github', 'Hera'),
                            'description' => __('Github link', 'Hera')
                        ],
                        [
                            'type' => 'input',
                            'name' => 'discord',
                            'label' => __('Discord', 'Hera'),
                            'description' => __('Discord link', 'Hera')
                        ],
                        [
                            'type' => 'input',
                            'name' => 'mastodon',
                            'label' => __('Mastodon', 'Hera'),
                            'description' => __('Mastodon link', 'Hera')
                        ],
                        [
                            'type' => 'input',
                            'name' => 'threads',
                            'label' => __('Threads', 'Hera'),
                            'description' => __('Threads link', 'Hera')
                        ],
                        [
                            'type' => 'textarea',
                            'name' => 'custom_sns',
                            'label' => __('Custom', 'Hera'),
                            'description' => __('Custom sns link,use html.', 'Hera')
                        ],
                    ]
                ],
                [
                    'id' => 'custom',
                    'content' => [
                        [
                            'type' => 'textarea',
                            'name' => 'css',
                            'label' => __('CSS', 'Hera'),
                            'description' => __('Custom CSS', 'Hera')
                        ],
                        [
                            'type' => 'textarea',
                            'name' => 'javascript',
                            'label' => __('Javascript', 'Hera'),
                            'description' => __('Custom Javascript', 'Hera')
                        ],
                        [
                            'type' => 'textarea',
                            'name' => 'copyright',
                            'label' => __('Copyright', 'Hera'),
                            'description' => __('Custom footer content', 'Hera')
                        ],
                    ]
                ],
            ]
        ];

        return $this->config;
    }

    private function sanitize_settings($raw)
    {
        $config = $this->get_config();
        $url_fields = [
            'logo',
            'og_default_thumb',
            'favicon',
            'default_thumbnail',
            'telegram',
            'instagram',
            'twitter',
            'github',
            'discord',
            'mastodon',
            'threads',
        ];
        $raw_html_fields = [
            'headcode',
            'rss_tag',
            'custom_sns',
            'css',
            'javascript',
            'copyright',
        ];

        $sanitized = [];
        foreach ($config['body'] as $section) {
            foreach ($section['content'] as $field) {
                $name = $field['name'];
                $type = $field['type'];
                $val = isset($raw[$name]) ? $raw[$name] : '';

                if ($type === 'switch') {
                    $sanitized[$name] = !empty($val) ? 1 : 0;
                } elseif ($type === 'input') {
                    $val = trim((string) $val);
                    if ($name === 'toc_start') {
                        if ($val === '') {
                            $sanitized[$name] = '';
                        } else {
                            $level = (int) preg_replace('/[^0-9]/', '', $val);
                            $sanitized[$name] = $level > 0 ? max(1, min(6, $level)) : '';
                        }
                    } elseif ($name === 'email') {
                        $sanitized[$name] = sanitize_email($val);
                    } elseif (in_array($name, $url_fields, true)) {
                        $sanitized[$name] = esc_url_raw($val);
                    } else {
                        $sanitized[$name] = sanitize_text_field($val);
                    }
                } elseif ($type === 'textarea') {
                    $val = (string) $val;
                    if (in_array($name, $raw_html_fields, true)) {
                        $sanitized[$name] = current_user_can('unfiltered_html') ? $val : wp_kses_post($val);
                    } else {
                        $sanitized[$name] = sanitize_textarea_field($val);
                    }
                }
            }
        }

        return $sanitized;
    }

    public function setting_callback()
    {
        if (!current_user_can('manage_options')) {
            wp_send_json([
                'code' => 403,
                'message' => __('Permission denied.', 'Hera'),
            ], 403);
        }

        if (!check_ajax_referer('hera_setting_nonce', '_wpnonce', false)) {
            wp_send_json([
                'code' => 403,
                'message' => __('Security check failed.', 'Hera'),
            ], 403);
        }

        if (!isset($_POST[HERA_SETTING_KEY]) || !is_array($_POST[HERA_SETTING_KEY])) {
            wp_send_json([
                'code' => 400,
                'message' => __('Invalid settings data.', 'Hera'),
            ], 400);
        }

        $raw = wp_unslash($_POST[HERA_SETTING_KEY]);
        $data = $this->sanitize_settings($raw);
        $this->update_setting($data);

        wp_send_json([
            'code' => 200,
            'message' => __('Success', 'Hera'),
            'data' => $this->get_setting()
        ]);
    }

    public function setting_scripts($hook = '')
    {
        if ($hook === 'toplevel_page_Hera' || (isset($_GET['page']) && $_GET['page'] === 'Hera')) {
            wp_enqueue_style('hera-setting', get_template_directory_uri() . '/build/css/setting.css', array(), HERA_VERSION, 'all');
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
                ]
            );
        }
    }

    public function setting_menu()
    {
        add_menu_page(__('Theme Setting', 'Hera'), __('Theme Setting', 'Hera'), 'manage_options', 'Hera', [$this, 'setting_page'], '', 59);
    }

    public function setting_page()
    {
        $config = $this->get_config();
?>
        <div class="wrap">
            <h2><?php esc_html_e('Theme Setting', 'Hera'); ?>
                <a href="https://docs.wpista.com/" target="_blank" rel="noopener noreferrer" class="page-title-action"><?php esc_html_e('Documentation', 'Hera'); ?></a>
            </h2>
            <div class="pure-wrap">
                <div class="leftpanel">
                    <ul class="nav">
                        <?php foreach ($config['header'] as $val) {
                            $id = $val['id'];
                            $title = $val['title'];
                            $icon = $val['icon'];
                            $class = ($id === 'basic') ? 'active' : '';
                            printf(
                                '<li class="%s"><span id="tab-title-%s"><i class="dashicons-before dashicons-%s"></i>%s</span></li>',
                                esc_attr($class),
                                esc_attr($id),
                                esc_attr($icon),
                                esc_html($title)
                            );
                        } ?>
                    </ul>
                </div>
                <form id="pure-form" method="POST" action="options.php">
                    <?php wp_nonce_field('hera_setting_nonce', '_wpnonce'); ?>
                    <?php
                    foreach ($config['body'] as $val) {
                        $id = $val['id'];
                        $class = ($id === 'basic') ? 'div-tab' : 'div-tab hidden';
                    ?>
                        <div id="tab-<?php echo esc_attr($id); ?>" class="<?php echo esc_attr($class); ?>">
                            <?php if (isset($val['docs'])) : ?>
                                <div class="pure-docs">
                                    <a href="<?php echo esc_url($val['docs']); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Documentation', 'Hera'); ?></a>
                                </div>
                            <?php endif; ?>
                            <table class="form-table">
                                <tbody>
                                    <?php
                                    foreach ($val['content'] as $row) {
                                        switch ($row['type']) {
                                            case 'textarea':
                                                $this->setting_textarea($row);
                                                break;

                                            case 'switch':
                                                $this->setting_switch($row);
                                                break;

                                            case 'input':
                                                $this->setting_input($row);
                                                break;
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    <?php } ?>
                    <div class="pure-save"><button type="button" id="pure-save" class="button--save"><?php esc_html_e('Save', 'Hera'); ?></button></div>
                </form>
            </div>
        </div>
    <?php }

    public function get_setting($key = null)
    {
        $setting = get_option(HERA_SETTING_KEY);

        if (!$setting || !is_array($setting)) {
            return false;
        }

        if ($key) {
            if (array_key_exists($key, $setting)) {
                return $setting[$key];
            } else {
                return false;
            }
        } else {
            return $setting;
        }
    }

    public function update_setting($setting)
    {
        update_option(HERA_SETTING_KEY, $setting);
    }

    public function empty_setting()
    {
        delete_option(HERA_SETTING_KEY);
    }

    public function setting_input($params)
    {
        $default = $this->get_setting($params['name']);
        $default = $default !== false ? (string) $default : '';
    ?>
        <tr>
            <th scope="row">
                <label for="pure-setting-<?php echo esc_attr($params['name']); ?>"><?php echo esc_html($params['label']); ?></label>
            </th>
            <td>
                <input type="text" id="pure-setting-<?php echo esc_attr($params['name']); ?>" name="<?php echo esc_attr(sprintf('%s[%s]', HERA_SETTING_KEY, $params['name'])); ?>" value="<?php echo esc_attr($default); ?>" class="regular-text">
                <?php printf('<br /><br />%s', wp_kses_post($params['description'])); ?>
            </td>
        </tr>
    <?php }

    public function setting_textarea($params)
    {
        $val = $this->get_setting($params['name']);
        $val = $val !== false ? (string) $val : '';
    ?>
        <tr>
            <th scope="row">
                <label for="pure-setting-<?php echo esc_attr($params['name']); ?>"><?php echo esc_html($params['label']); ?></label>
            </th>
            <td>
                <textarea name="<?php echo esc_attr(sprintf('%s[%s]', HERA_SETTING_KEY, $params['name'])); ?>" id="pure-setting-<?php echo esc_attr($params['name']); ?>" class="large-text code" rows="5" cols="50"><?php echo esc_textarea($val); ?></textarea>
                <?php printf('<br />%s', wp_kses_post($params['description'])); ?>
            </td>
        </tr>
    <?php }

    public function setting_switch($params)
    {
        $val = $this->get_setting($params['name']);
        $val = $val ? 1 : 0;
    ?>
        <tr>
            <th scope="row">
                <label for="pure-setting-<?php echo esc_attr($params['name']); ?>"><?php echo esc_html($params['label']); ?></label>
            </th>
            <td>
                <button type="button" role="switch" aria-checked="<?php echo $val ? 'true' : 'false'; ?>" class="pure-setting-switch<?php if ($val) echo ' active'; ?>" data-id="pure-setting-<?php echo esc_attr($params['name']); ?>">
                    <i></i>
                </button>
                <br />
                <input type="hidden" id="pure-setting-<?php echo esc_attr($params['name']); ?>" name="<?php echo esc_attr(sprintf('%s[%s]', HERA_SETTING_KEY, $params['name'])); ?>" value="<?php echo esc_attr((string) $val); ?>" class="regular-text">
                <?php printf('<br />%s', wp_kses_post($params['description'])); ?>
            </td>
        </tr>
<?php }
}

global $heraSetting;
$heraSetting = new heraSetting();
