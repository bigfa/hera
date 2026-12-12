<?php
/*
Template Name: Map
*/
get_header(); ?>
<div class="map--container">
    <?php if (have_posts()) :
        while (have_posts()) : the_post(); ?>
            <article class="hArticle" itemscope="itemscope" itemtype="http://schema.org/Article">
                <header class="hArticle--header">
                    <h1 class="hArticle--headline" itemprop="headline"><?php the_title(); ?></h1>
                </header>
                <div class="hGraph hArticle--body">
                    <?php the_content(); ?>
                </div>
            </article>
    <?php endwhile;
    endif; ?>
    <div class="back">
        <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Back to homepage', 'Hera'); ?></a>
    </div>
</div>
<?php get_footer(); ?>
