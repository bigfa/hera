<?php

/**
 * The template part for displaying posts in card style
 *
 * @package Bigfa
 * @subpackage Hera
 * @since Hera 0.0.1
 */
$post_id    = get_the_ID();
$title_attr = the_title_attribute('echo=0');
?>
<article class="hCard--item" itemtype="http://schema.org/Article" itemscope="itemscope">
    <?php if (hera_is_has_image($post_id)) : ?>
        <a href="<?php the_permalink(); ?>" title="<?php echo esc_attr($title_attr); ?>" aria-label="<?php echo esc_attr($title_attr); ?>" class="hCard--coverLink" itemprop="url">
            <img src="<?php echo esc_url(hera_get_background_image($post_id, 800, 480)); ?>" class="hCard--cover" alt="<?php echo esc_attr($title_attr); ?>" itemprop="image" />
        </a>
    <?php endif; ?>
    <div class="hCard--content">
        <h2 class="hCard--title" itemprop="headline">
            <a href="<?php the_permalink(); ?>" title="<?php echo esc_attr($title_attr); ?>" aria-label="<?php echo esc_attr($title_attr); ?>"><?php the_title(); ?></a>
        </h2>
        <div class="hCard--snippet" itemprop="about">
            <?php if (has_excerpt()) : ?>
                <?php the_excerpt(); ?>
            <?php else : ?>
                <?php echo esc_html(hera_get_post_snippet($post_id, 90)); ?>
            <?php endif; ?>
        </div>
        <div class="hCard--meta">
            <time itemprop="datePublished" datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                <?php echo esc_html(human_time_diff(get_the_time('U'), current_time('U')) . __(' ago', 'Hera')); ?>
            </time>
            <span class="sep"></span>
            <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>"><?php the_author(); ?></a>
            <?php if (!is_category()) : ?>
                <span class="sep"></span>
                <?php the_category(','); ?>
            <?php endif; ?>
            <?php echo hera_get_post_read_time_text($post_id, '<span class="sep"></span>', ''); ?>
        </div>
    </div>
</article>
