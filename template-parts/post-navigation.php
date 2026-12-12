<?php

/**
 * The template part for displaying previous/next post navigation
 *
 * @package Bigfa
 * @subpackage Hera
 * @since Hera 0.0.1
 */

$previous_post = get_previous_post();
$next_post     = get_next_post();

if (!$previous_post && !$next_post) {
    return;
}
?>
<nav class="navigation post-navigation is-active" aria-label="<?php esc_attr_e('Post', 'Hera'); ?>">
    <div class="nav-links">
        <?php if ($previous_post) :
            $prev_title = get_the_title($previous_post->ID);
            $prev_link  = get_permalink($previous_post->ID);
        ?>
            <div class="nav-previous">
                <a href="<?php echo esc_url($prev_link); ?>" rel="prev">
                    <span class="meta-nav"><?php esc_html_e('Previous', 'Hera'); ?></span>
                    <span class="post-title">
                        <?php echo esc_html($prev_title); ?>
                    </span>
                </a>
                <?php if (hera_is_has_image($previous_post->ID)) : ?>
                    <a href="<?php echo esc_url($prev_link); ?>" aria-label="<?php echo esc_attr($prev_title); ?>" class="cover--link">
                        <img alt="<?php echo esc_attr($prev_title); ?>" src="<?php echo esc_url(hera_get_background_image($previous_post->ID, 400, 120)); ?>" class="cover" />
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        <?php if ($next_post) :
            $next_title = get_the_title($next_post->ID);
            $next_link  = get_permalink($next_post->ID);
        ?>
            <div class="nav-next">
                <a href="<?php echo esc_url($next_link); ?>" rel="next">
                    <span class="meta-nav"><?php esc_html_e('Next', 'Hera'); ?></span>
                    <span class="post-title">
                        <?php echo esc_html($next_title); ?>
                    </span>
                </a>
                <?php if (hera_is_has_image($next_post->ID)) : ?>
                    <a href="<?php echo esc_url($next_link); ?>" aria-label="<?php echo esc_attr($next_title); ?>" class="cover--link">
                        <img src="<?php echo esc_url(hera_get_background_image($next_post->ID, 400, 120)); ?>" class="cover" alt="<?php echo esc_attr($next_title); ?>" />
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</nav>
