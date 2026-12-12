<?php
/*
Template Name: Terms
*/
get_header(); ?>
<?php get_template_part('template-parts/search-bar'); ?>
<div class="template--terms articleContainer">
    <?php while (have_posts()) : the_post(); ?>
        <article class="hArticle" itemscope="itemscope" itemtype="http://schema.org/Article">
            <header class="hArticle--header">
                <h1 class="hArticle--headline" itemprop="headline"><?php the_title(); ?></h1>
            </header>
            <div class="collectionCard">
                <?php
                $categories = get_terms([
                    'taxonomy'   => 'category',
                    'hide_empty' => false,
                    'order'      => 'DESC',
                ]);
                if (!empty($categories) && !is_wp_error($categories)) :
                    foreach ($categories as $category) :
                        $link = get_term_link($category, 'category');
                        if (is_wp_error($link)) {
                            continue;
                        }
                        $thumb = get_term_meta($category->term_id, '_thumb', true);
                        $image_url = $thumb ? $thumb : get_template_directory_uri() . '/build/images/default.jpg';
                ?>
                        <a class="collectionCard--item" title="<?php echo esc_attr($category->name); ?>" aria-label="<?php echo esc_attr($category->name); ?>" href="<?php echo esc_url($link); ?>" data-count="<?php echo esc_attr((string) $category->count); ?>">
                            <img class="collectionCard--image" alt="<?php echo esc_attr($category->name); ?>" src="<?php echo esc_url($image_url); ?>">
                            <div class="collectionCard--meta">
                                <div class="collectionCard--title"><?php echo esc_html($category->name); ?></div>
                                <div class="collectionCard--description"><?php echo esc_html($category->description); ?></div>
                            </div>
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
