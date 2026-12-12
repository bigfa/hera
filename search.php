<?php

/**
 * The template for displaying search results pages
 *
 * Used to display pages for posts in a search result.
 *
 * @package Bigfa
 * @subpackage Hera
 * @since Hera 0.0.4
 */
get_header(); ?>
<?php get_template_part('template-parts/search-bar'); ?>

<div class="post--list">
    <h1 class="search--title"><?php echo esc_html__('Search results for: ', 'Hera') . esc_html(get_search_query()); ?></h1>
    <?php if (have_posts()) : ?>
        <div class="hBlock--list">
            <?php while (have_posts()) : the_post();
                get_template_part('template-parts/content', get_post_format());
            endwhile; ?>
        </div>
    <?php get_template_part('template-parts/pagination');
    else : ?>
        <div class="hComment--placeholder"><?php esc_html_e('No results found.', 'Hera'); ?></div>
    <?php endif; ?>
</div>
<?php get_footer(); ?>
