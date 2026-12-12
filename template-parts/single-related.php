<?php

/**
 * The template for displaying posts related to the current post
 *
 * @package Bigfa
 * @subpackage Hera
 * @since Hera 0.0.2
 */

$current_id     = get_the_ID();
$current_format = get_post_format($current_id);
$tax_query      = $current_format
    ? array(
        array(
            'taxonomy' => 'post_format',
            'field'    => 'slug',
            'terms'    => array('post-format-' . $current_format),
            'operator' => 'IN',
        ),
    )
    : array(
        array(
            'taxonomy' => 'post_format',
            'field'    => 'slug',
            'terms'    => array('post-format-status'),
            'operator' => 'NOT IN',
        ),
    );

$the_query = new WP_Query(array(
    'post_type'           => 'post',
    'post__not_in'        => array($current_id),
    'posts_per_page'      => 4,
    'category__in'        => wp_get_post_categories($current_id),
    'ignore_sticky_posts' => 1,
    'no_found_rows'       => true,
    'tax_query'           => $tax_query,
));

if ($the_query->have_posts()) : ?>
    <h3 class="hRelated--heroTitle"><?php esc_html_e('Related Posts', 'Hera'); ?></h3>
    <div class="hRelated--list">
        <?php
        while ($the_query->have_posts()) : $the_query->the_post();
            $rel_id     = get_the_ID();
            $title_attr = the_title_attribute('echo=0');
            if (get_post_format($rel_id) === 'status') : ?>
                <div class="hRelated--item__status">
                    <a href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr($title_attr); ?>" class="hRelated--snippet">
                        <?php if (has_excerpt()) : ?>
                            <?php the_excerpt(); ?>
                        <?php else : ?>
                            <?php echo esc_html(hera_get_post_snippet($rel_id, 240)); ?>
                        <?php endif; ?>
                    </a>
                    <div class="hRelated--meta">
                        <time itemprop="datePublished" datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                            <?php echo esc_html(human_time_diff(get_the_time('U'), current_time('U')) . __(' ago', 'Hera')); ?>
                        </time>
                        <span class="sep"></span>
                        <?php the_category(' '); ?>
                        <?php echo hera_get_post_read_time_text($rel_id, '<span class="sep"></span>'); ?>
                    </div>
                </div>
            <?php else : ?>
                <div class="hRelated--item">
                    <?php if (hera_is_has_image($rel_id)) : ?>
                        <a href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr($title_attr); ?>" class="hRelated--image">
                            <img src="<?php echo esc_url(hera_get_background_image($rel_id, 400, 200)); ?>" class="cover" alt="<?php echo esc_attr($title_attr); ?>" />
                        </a>
                    <?php endif; ?>
                    <a href="<?php the_permalink(); ?>" class="hRelated--title" itemprop="headline">
                        <?php the_title(); ?>
                    </a>
                    <div class="hRelated--meta">
                        <time datetime="<?php echo esc_attr(get_the_date('c')); ?>" itemprop="datePublished">
                            <?php echo esc_html(human_time_diff(get_the_time('U'), current_time('U')) . __(' ago', 'Hera')); ?>
                        </time>
                        <span class="sep"></span>
                        <?php the_category(' '); ?>
                        <?php echo hera_get_post_image_count_text($rel_id, '<span class="sep"></span>'); ?>
                        <?php echo hera_get_post_read_time_text($rel_id, '<span class="sep"></span>'); ?>
                    </div>
                </div>
            <?php endif;
        endwhile;
        wp_reset_postdata(); ?>
    </div>
<?php endif; ?>
