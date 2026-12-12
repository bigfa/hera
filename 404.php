<?php

/**
 * The template for displaying 404 pages (Not Found)
 *
 * @package Bigfa
 * @subpackage Hera
 * @since Hera 0.0.1
 */
get_header(); ?>
<?php get_template_part('template-parts/search-bar'); ?>
<div class="articleContainer">
    <article class="hArticle">
        <header class="hArticle--header">
            <h1 class="hArticle--headline">404</h1>
        </header>
        <div class="hGraph hArticle--body">
            <p><?php esc_html_e('Sorry, the page you are looking for does not exist.', 'Hera'); ?></p>
        </div>
    </article>
</div>
<?php get_footer(); ?>
