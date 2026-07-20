<?php

/**
 * The template for displaying search results pages.
 *
 * @package storefront
 */

get_header(); ?>
<div id="primary" class="content-area">
    <main id="main" class="site-main" role="main">
        <div class="Home-bg-color">
            <div class="container">
                <div class="row search-section">

                    <div class="col-md-12">
                        <?php if (have_posts()) : ?>

                            <header class="page-header">
                                <h1 class="search-section-title">
                                    <?php
                                    /* translators: %s: search term */
                                    printf(esc_attr__('Search Results for: %s', 'storefront'), '<span>' . get_search_query() . '</span>');
                                    ?>
                                </h1>
                            </header><!-- .page-header -->
                            <div class="search-section-description row">
                                <?php
                                $args = array(
                                    'post_type' => 'product',
                                    'order' => 'asc',
                                    'orderby' => 'ID',
                                );
                                $the_query = new WP_Query($args);
                                if ($the_query->have_posts()) {
                                    while ($the_query->have_posts()) {
                                        $the_query->the_post(); ?>

                                        <div class="col-lg-4 col-sm-6 search-section-desc">
                                            <div class="search-section-content">
                                                <a href="<?php the_permalink() ?>">
                                                    <div class="search-section-image">
                                                        <?php the_post_thumbnail(); ?>
                                                    </div>
                                                    <h5 class="search-section-title">
                                                        <?php the_title() ?></h5>
                                                    <div class="search-section-btn">
                                                        Read more
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                            <?php
                                    }
                                } else {

                                    echo "Product Not found!";
                                }
                                wp_reset_postdata();
                            else :
                                get_template_part('content', 'none');

                            endif;
                            ?>
                            </div>
                    </div>
                </div>
            </div>
    </main><!-- #main -->
</div><!-- #primary -->



<?php
do_action('storefront_sidebar');
get_footer();
