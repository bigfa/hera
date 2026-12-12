<?php

/**
 * The template for displaying Category pages with card style.
 *
 * Used to display archive-type pages for posts in a category with card style.
 *
 * @package Bigfa
 * @subpackage Hera
 * @since Hera 0.0.1
 */
get_header(); ?>
<?php get_template_part('template-parts/search-bar'); ?>

<div class="articleContainer">
    <header class="hTerm--header">
        <?php $thumb = get_term_meta(get_queried_object_id(), '_thumb', true); ?>
        <?php if ($thumb) : ?>
            <img src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr(single_term_title('', false)); ?>" class="hTerm--image">
        <?php endif; ?>
        <div class="hTerm--content">
            <h1 class="hTerm--title"><?php single_term_title('', true); ?></h1>
            <?php the_archive_description('<div class="hTerm--description">', '</div>'); ?>
        </div>
    </header>
    <?php if (have_posts()) : ?>
        <div class="hCard--list">
            <?php while (have_posts()) : the_post();
                get_template_part('template-parts/content', 'card');
            endwhile; ?>
        </div>
    <?php get_template_part('template-parts/pagination');
    endif; ?>
</div>
<?php get_footer(); ?>
