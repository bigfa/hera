<?php

/**
 * The default template for displaying content
 *
 * Used for both index/archive/search.
 *
 * @package Bigfa
 * @subpackage Hera
 * @since Hera 0.0.1
 */
global $heraSetting;
$post_id    = get_the_ID();
$hide_cover = (bool) $heraSetting->get_setting('hide_home_cover');
$has_image  = hera_is_has_image($post_id);
$title_attr = the_title_attribute('echo=0');
?>
<article class="hBlock--item<?php if ($hide_cover) echo ' hBlock--item__text'; ?>" itemtype="http://schema.org/Article" itemscope="itemscope">
    <?php if (is_sticky()) : ?>
        <span class="sticky--post">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16" aria-hidden="true">
                <path fill="currentColor" fill-rule="evenodd" d="M9.788 1.027a.5.5 0 1 0-.707.707l.59.589-3.32 3.319a2.17 2.17 0 0 1-1.346.626l-2.442.21a.833.833 0 0 0-.518 1.42l2.676 2.675-3.418 3.417a.5.5 0 1 0 .707.707l3.418-3.417 2.675 2.675a.833.833 0 0 0 1.42-.518l.209-2.441c.044-.51.266-.986.627-1.347l3.318-3.32.59.59a.5.5 0 0 0 .707-.707l-.943-.943-3.3-3.3zm-3.653 9.546 2.422 2.422.179-2.085c.063-.743.388-1.44.916-1.968l3.318-3.32-2.593-2.592L7.06 6.349a3.17 3.17 0 0 1-1.969.916l-2.084.178 2.422 2.422z" clip-rule="evenodd"></path>
            </svg>
            <?php esc_html_e('Sticky', 'Hera'); ?>
        </span>
    <?php endif; ?>
    <h2 class="hBlock--title" itemprop="headline">
        <a href="<?php the_permalink(); ?>" title="<?php echo esc_attr($title_attr); ?>" rel="bookmark" itemprop="url">
            <?php the_title(); ?>
        </a>
    </h2>
    <div class="hBlock--addon">
        <div class="hBlock--content">
            <div class="hBlock--snippet" itemprop="about">
                <?php if (has_excerpt()) : ?>
                    <?php the_excerpt(); ?>
                <?php else : ?>
                    <?php echo esc_html(hera_get_post_snippet($post_id, ($has_image && !$hide_cover) ? 150 : 240)); ?>
                <?php endif; ?>
            </div>
            <div class="hBlock--meta">
                <time itemprop="datePublished" datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(human_time_diff(get_the_time('U'), current_time('U')) . __(' ago', 'Hera')); ?></time>
                <span class="sep"></span>
                <?php the_category(','); ?>
                <?php if ($heraSetting->get_setting('home_image_count')) echo hera_get_post_image_count_text($post_id, '<span class="sep"></span>'); ?>
                <?php echo hera_get_post_read_time_text($post_id, '<span class="sep"></span>'); ?>
                <?php if ($heraSetting->get_setting('home_views')) echo hera_get_post_views_text(false, false, false, $post_id, '<span class="sep"></span>'); ?>
            </div>
        </div>
        <?php if ($has_image && !$hide_cover) : ?>
            <a href="<?php the_permalink(); ?>" class="hBlock--cover" title="<?php echo esc_attr($title_attr); ?>">
                <img src="<?php echo esc_url(hera_get_background_image($post_id, 184, 184)); ?>" alt="<?php echo esc_attr($title_attr); ?>" class="hBlock--coverImage" itemprop="image" />
            </a>
        <?php endif; ?>
    </div>
</article>
