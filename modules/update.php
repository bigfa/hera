<?php

function hera_is_valid_version($version)
{
    return is_string($version) && (bool) preg_match('/^\d+\.\d+\.\d+(?:-[0-9A-Za-z.-]+)?$/', $version);
}

function hera_is_get_new()
{
    $latest = get_transient('hera_latest');
    if ($latest === 'error') {
        return false;
    }

    if (!hera_is_valid_version($latest)) {
        delete_transient('hera_latest');
        $response = wp_remote_get('https://v.wpista.com/latest?theme=hera', array(
            'timeout' => 5,
            'sslverify' => true,
        ));
        if (is_wp_error($response) || (int) wp_remote_retrieve_response_code($response) !== 200) {
            set_transient('hera_latest', 'error', HOUR_IN_SECONDS);
            return false;
        }
        $data = json_decode(wp_remote_retrieve_body($response), true);
        if (!is_array($data) || empty($data['version']) || !hera_is_valid_version($data['version'])) {
            set_transient('hera_latest', 'error', HOUR_IN_SECONDS);
            return false;
        }
        $latest = $data['version'];
        set_transient('hera_latest', $latest, DAY_IN_SECONDS);
    }

    return version_compare(HERA_VERSION, $latest, '<');
}

function hera_maybe_show_update_notice()
{
    global $heraSetting;

    if (!is_admin() || !current_user_can('update_themes')) {
        return;
    }

    if (!$heraSetting->get_setting('auto_update') || !hera_is_get_new()) {
        return;
    }

    $latest = get_transient('hera_latest');
    if (!hera_is_valid_version($latest)) {
        return;
    }

    add_thickbox();
    $update_url = wp_nonce_url(
        admin_url('admin-ajax.php?action=hera_theme_update&TB_iframe=true&width=772&height=312'),
        'hera_theme_update'
    );

    printf(
        '<div class="notice notice-info"><p>%s <a class="thickbox" href="%s">%s</a></p></div>',
        esc_html(
            sprintf(
                __('A new version of Hera (%1$s) is available. Current version: %2$s. Please back up your files before updating.', 'Hera'),
                $latest,
                HERA_VERSION
            )
        ),
        esc_url($update_url),
        esc_html__('Update now', 'Hera')
    );
}
add_action('admin_notices', 'hera_maybe_show_update_notice');

function hera_fix_github_update_source($source, $remote_source, $upgrader, $hook_extra)
{
    global $wp_filesystem;

    $slug = get_stylesheet();
    if (empty($hook_extra['theme']) || $hook_extra['theme'] !== $slug) {
        return $source;
    }

    $corrected_source = trailingslashit($remote_source) . $slug . '/';
    if ($source !== $corrected_source && $wp_filesystem && $wp_filesystem->move($source, $corrected_source, true)) {
        return $corrected_source;
    }

    return $source;
}

add_action('wp_ajax_hera_theme_update', 'hera_theme_update_callback');
function hera_theme_update_callback()
{
    if (!current_user_can('update_themes')) {
        wp_die(esc_html__('Permission denied.', 'Hera'), 403);
    }

    check_admin_referer('hera_theme_update');

    $version = get_transient('hera_latest');
    if (!hera_is_valid_version($version)) {
        wp_die(esc_html__('Invalid theme version.', 'Hera'), 400);
    }

    include_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';

    $slug          = get_stylesheet();
    $theme         = $slug;
    $download_link = 'https://github.com/bigfa/hera/archive/refs/tags/v' . rawurlencode($version) . '.zip';

    delete_site_transient('update_themes');

    $themes = wp_get_themes();
    $current = (object) array(
        'last_checked' => time(),
        'checked' => array(),
        'response' => array(),
        'translations' => array(),
    );

    foreach ($themes as $installed_theme) {
        $current->checked[$installed_theme->get_stylesheet()] = $installed_theme->get('Version');
    }

    $current->response[$slug] = array(
        'theme' => $slug,
        'new_version' => $version,
        'url' => 'https://github.com/bigfa/hera',
        'package' => $download_link,
    );

    set_site_transient('update_themes', $current);

    $title = __('Update Theme', 'Hera');
    $nonce = 'upgrade-theme_' . $slug;
    $url   = 'update.php?action=upgrade-theme&theme=' . urlencode($slug);

    add_filter('upgrader_source_selection', 'hera_fix_github_update_source', 10, 4);
    $upgrader = new Theme_Upgrader(new Theme_Upgrader_Skin(compact('title', 'nonce', 'url', 'theme')));
    $upgrader->upgrade($slug);
    remove_filter('upgrader_source_selection', 'hera_fix_github_update_source', 10);

    exit;
}
