<?php
/*
Template Name: Archive
Template Post Type: page
*/
get_header();
?>
<?php get_template_part('template-parts/search-bar'); ?>
<div class="articleContainer">
    <?php if (have_posts()) :
        while (have_posts()) : the_post(); ?>
            <article class="hArticle" itemscope="itemscope" itemtype="http://schema.org/Article">
                <header class="hArticle--header">
                    <h1 class="hArticle--headline" itemprop="headline"><?php the_title(); ?></h1>
                </header>
            </article>
    <?php endwhile;
    endif; ?>
    <?php
    $args = [
        'posts_per_page'         => -1,
        'post_type'              => ['post'],
        'ignore_sticky_posts'    => 1,
        'no_found_rows'          => true,
        'update_post_meta_cache' => false,
        'update_post_term_cache' => false,
        'tax_query'              => array(
            array(
                'taxonomy' => 'post_format',
                'field'    => 'slug',
                'terms'    => array('post-format-aside', 'post-format-audio', 'post-format-chat', 'post-format-gallery', 'post-format-image', 'post-format-link', 'post-format-quote', 'post-format-status', 'post-format-video'),
                'operator' => 'NOT IN',
            ),
        ),
    ];
    $the_query = new WP_Query($args);
    $arr = [];
    while ($the_query->have_posts()) : $the_query->the_post();
        $year_tmp = get_the_time('Y');
        $mon_tmp  = get_the_time('n');
        if (!array_key_exists($year_tmp, $arr)) {
            $arr[$year_tmp] = [];
        }

        if (!array_key_exists($mon_tmp, $arr[$year_tmp])) {
            $arr[$year_tmp][$mon_tmp] = [];
        }

        $arr[$year_tmp][$mon_tmp][] = [
            'title'    => get_the_title(),
            'link'     => get_permalink(),
            'date'     => get_the_time('m-d'),
            'readtime' => hera_get_post_read_time_text(get_the_ID()),
        ];

    endwhile;
    wp_reset_postdata();
    $output = '';
    foreach ($arr as $year => $year_post) {
        $output .= '<div class="archive--list__year"><h2 class="archive--title__year">' . esc_html($year) . '</h2>';
        foreach ($year_post as $month => $month_post) {
            $output .= '<ul class="archive--list" data-year="' . esc_attr($year . ' - ' . $month) . '">';
            foreach ($month_post as $value) {
                $output .= '<li class="archive--item"><div class="archive--title"><a href="' . esc_url($value['link']) . '">' . esc_html($value['title']) . '</a></div><div class="archive--meta">' . esc_html($value['date']) . '<span class="sep"></span>' . $value['readtime'] . '</div></li>';
            }
            $output .= '</ul>';
        }
        $output .= '</div>';
    }
    echo $output;
    ?>
</div>

<?php get_footer(); ?>
