<?php

/**
 * The Header template for our theme
 *
 * Displays all of the <head> section and everything up till <div class="content">
 *
 * @package Bigfa
 * @subpackage Hera
 * @since Hera 0.0.1
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<?php global $heraSetting; ?>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
    <?php $favicon = $heraSetting->get_setting('favicon') ? $heraSetting->get_setting('favicon') : get_template_directory_uri() . '/build/images/favicon.png'; ?>
    <link href="<?php echo esc_url($favicon); ?>" rel="icon">
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <?php if ($heraSetting->get_setting('darkmode')) : ?>
        <script>
            window.DEFAULT_THEME = "auto";
            if (localStorage.getItem("theme") == null) {
                localStorage.setItem("theme", window.DEFAULT_THEME);
            }
            if (localStorage.getItem("theme") == "dark") {
                document.body.classList.add("dark");
            }
            if (localStorage.getItem("theme") == "auto") {
                document.body.classList.add("auto");
            }
        </script>
    <?php endif; ?>
    <div class="mask"></div>
    <main class="layout">
        <div class="navbar">
            <div class="moblie--icon">
                <button type="button" class="search--icon" aria-label="<?php esc_attr_e('Toggle search', 'Hera'); ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="currentColor" fill-rule="evenodd" d="M4.092 11.06a6.95 6.95 0 1 1 13.9 0 6.95 6.95 0 0 1-13.9 0m6.95-8.05a8.05 8.05 0 1 0 5.13 14.26l3.75 3.75a.56.56 0 1 0 .79-.79l-3.73-3.73A8.05 8.05 0 0 0 11.042 3z" clip-rule="evenodd"></path>
                    </svg>
                </button>
                <button type="button" class="menu--icon" aria-label="<?php esc_attr_e('Toggle menu', 'Hera'); ?>">
                    <svg width="1em" height="1em" viewBox="0 0 24 14" fill="currentColor" aria-hidden="true">
                        <line x1="24" y1="1" y2="1" stroke="currentColor" stroke-width="2"></line>
                        <line x1="24" y1="7" x2="4" y2="7" stroke="currentColor" stroke-width="2"></line>
                        <line x1="24" y1="13" x2="8" y2="13" stroke="currentColor" stroke-width="2"></line>
                    </svg>
                </button>
            </div>
            <div class="js-contentFixed">
                <div class="site--info">
                    <?php if ($heraSetting->get_setting('logo')) : ?>
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="avatar--wrapper">
                            <img src="<?php echo esc_url($heraSetting->get_setting('logo')); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" class="avatar">
                        </a>
                    <?php endif; ?>
                    <div class="site--info__content">
                        <?php $title_tag = (is_front_page() || is_home()) ? 'h1' : 'div'; ?>
                        <<?php echo $title_tag; ?> class="site--title">
                            <a href="<?php echo esc_url(home_url('/')); ?>">
                                <?php if ($heraSetting->get_setting('sitename')) {
                                    echo esc_html($heraSetting->get_setting('sitename'));
                                } else {
                                    bloginfo('name');
                                } ?>
                            </a>
                        </<?php echo $title_tag; ?>>
                        <div class="site--description">
                            <?php if ($heraSetting->get_setting('sitedescription')) {
                                echo esc_html($heraSetting->get_setting('sitedescription'));
                            } else {
                                bloginfo('description');
                            } ?>
                        </div>
                    </div>
                </div>
                <nav class="site--nav" aria-label="<?php esc_attr_e('Primary Navigation', 'Hera'); ?>">
                    <?php wp_nav_menu(array('theme_location' => 'hera', 'menu_class' => 'widget--links', 'container' => 'ul', 'fallback_cb' => false)); ?>
                </nav>

                <?php if ($heraSetting->get_setting('footer_sns')) : ?>
                    <div class="site--icons">
                        <?php get_template_part('template-parts/sns'); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="content">
