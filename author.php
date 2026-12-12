<?php

/**
 * The template for displaying Author Archive pages
 *
 * Used to display archive-type pages for posts by an author.
 *
 * @package Bigfa
 * @subpackage Hera
 * @since Hera 0.0.1
 */
get_header(); ?>
<?php get_template_part('template-parts/search-bar'); ?>

<div class="post--list">
    <?php
    $author = get_queried_object();
    if ($author instanceof WP_User) :
        $author_bio = get_the_author_meta('description', $author->ID);
    ?>
        <header class="hTerm--header">
            <div class="author--avatar">
                <?php echo get_avatar($author->ID); ?>
            </div>
            <div class="author--bio">
                <h1><?php echo esc_html($author->display_name); ?></h1>
                <?php if ($author_bio) : ?>
                    <p><?php echo esc_html($author_bio); ?></p>
                <?php endif; ?>
            </div>
        </header>
    <?php endif; ?>
    <?php if (have_posts()) : ?>
        <div class="hBlock--list">
            <?php while (have_posts()) : the_post();
                get_template_part('template-parts/content', get_post_format());
            endwhile; ?>
        </div>
    <?php get_template_part('template-parts/pagination');
    endif; ?>
</div>
<?php get_footer(); ?>
