<?php
/*
Template Name: Tags
*/
get_header(); ?>
<?php get_template_part('template-parts/search-bar'); ?>
<div class="template--terms articleContainer">
    <?php while (have_posts()) : the_post(); ?>
        <article class="hArticle" itemscope="itemscope" itemtype="http://schema.org/Article">
            <header class="hArticle--header">
                <h1 class="hArticle--headline" itemprop="headline"><?php the_title(); ?></h1>
            </header>
            <div class="archive--tagList">
                <?php
                $tags = get_terms([
                    'taxonomy'   => 'post_tag',
                    'hide_empty' => false,
                    'order'      => 'DESC',
                ]);
                if (!empty($tags) && !is_wp_error($tags)) :
                    foreach ($tags as $tag) :
                        $link = get_term_link($tag, 'post_tag');
                        if (is_wp_error($link)) {
                            continue;
                        }
                ?>
                        <a class="archive--tagItem" title="<?php echo esc_attr($tag->name); ?>" aria-label="<?php echo esc_attr($tag->name); ?>" href="<?php echo esc_url($link); ?>" data-count="<?php echo esc_attr((string) $tag->count); ?>">
                            <?php echo esc_html($tag->name); ?><span>(<?php echo esc_html((string) $tag->count); ?>)</span>
                        </a>
                <?php
                    endforeach;
                endif;
                ?>
            </div>
        </article>
    <?php endwhile; ?>
</div>

<?php get_footer(); ?>
