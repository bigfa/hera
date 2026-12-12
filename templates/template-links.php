<?php
/*
Template Name: Links
Template Post Type: page

 * The Template for displaying blog links
 *
 * @package Bigfa
 * @subpackage Hera
 * @since Hera 0.0.2
*/
get_header();
?>

<?php get_template_part('template-parts/search-bar'); ?>
<div class="articleContainer">
    <article class="hArticle" itemscope="itemscope" itemtype="http://schema.org/Article">
        <?php while (have_posts()) : the_post(); ?>
            <header class="hArticle--header">
                <h1 class="hArticle--headline" itemprop="headline"><?php the_title(); ?></h1>
            </header>
            <?php echo get_link_items(); ?>
        <?php endwhile; ?>
    </article>
</div>

<?php get_footer(); ?>
