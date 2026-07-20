<?php /* Template Name: about */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>


        <!-- <div class="container">
            <div class="row welcome-section">
                <div class="col-md-6">
                    <div class="welcome-thumb">
                        <img src="<?php the_field("left_thump_image"); ?>" />
                    </div>
                </div>
                <div class="col-md-6 welcome-right">
                    <div class="about-blue-text">
                        <?php the_field("bule_title"); ?>
                    </div>
                    <div class="red-text">
                        <?php the_field("red_title"); ?>
                    </div>
                    <div class="welcome-content">
                        <?php the_field("section_first_content"); ?>
                    </div>


                </div>
            </div>
        </div> -->

        <div class="container">
            <div class="row welcome-section">
                <div class="col-md-12 welcome-right">
                    <div class="about-blue-text text-center">
                        <?php the_field("bule_title"); ?>
                    </div>
                    <div class="red-text text-center">
                        <?php the_field("red_title"); ?>
                    </div>
                    <div class="welcome-content m-auto about-content-section">
                        <?php the_field("section_first_content"); ?>
                    </div>


                </div>
            </div>
        </div>




        <!-- 

<div class="wood-background" style="background-image:url('<?php the_field('wood_background_image'); ?>'); ">

    <div class="container">
        <div class="row">

            <div class="col-12">
                <div class="meet-title">
                    <?php the_field('meet_title'); ?>


                </div>
                <div class="our-staff-title">
                    <?php the_field('our_staff_title'); ?>
                </div>

            </div>




            <?php if (have_rows('staff_repeater')) : ?>

            <?php while (have_rows('staff_repeater')) : the_row(); ?>
            <div class="col-md-4">
                <div class="div">
                    <div class="staff-img">

                        <img src="<?php the_sub_field('photo'); ?>" />
                    </div>

                    <div class="blue-staff-bg">


                        <div class="staff-name">
                            <?php the_sub_field('name'); ?>
                        </div>
                        <div class="staff-postion">
                            <?php the_sub_field('position'); ?>
                        </div>

                    </div>


                </div>
            </div>

            <?php endwhile; ?>

            <?php endif; ?>


        </div>
    </div>

</div>
 -->






        <div class="container">
            <div class="row post-section">

                <div class="col-12">
                    <div class="third-section-first">
                        <?php the_field('third_section_blue_title'); ?>


                    </div>
                    <div class="third-section-second">
                        <?php the_field('third_section_red_title'); ?>
                    </div>


                    <div class="third-section-third">
                        <?php the_field('third_section_subtitle'); ?>
                    </div>

                </div>


                <?php


                $args = array(
                    'post-type' => 'post',
                    'orderby' => 'id',
                    'order' => 'asc',
                    'posts_per_page' => 4,
                );


                $the_query = new WP_Query($args);



                if ($the_query->have_posts()) {

                    while ($the_query->have_posts()) {

                        $the_query->the_post(); ?>


                        <div class="col-md-6 post-card">

                            <a href="<?php the_field('post_url_link'); ?>">
                                <div class="post-thumb-img">
                                    <?php $thum = get_the_post_thumbnail_url(null, 'full'); ?>
                                    <img src="<?php echo $thum ?>" />
                                </div>

                                <div class="post-title">
                                    <a href="<?php the_field('post_url_link'); ?>"> <?php the_title(); ?></a>
                                </div>
                            </a>


                            <div class="post-content">
                                <p>
                                    <?php echo wp_trim_words(get_the_content(), 0, ''); ?> </p>
                            </div>

                            <!-- <div class="read-more">
                <a href="<?php the_permalink(); ?>">Read more</a>
            </div> -->

                        </div>


                <?php

                    }
                } else {

                    //no post found
                }

                wp_reset_postdata();

                ?>







                <!-- <div class="col-md-12 text-center my-5">
                    <a href="http://localhost/bucanero/about-post/" class="base-btn">view more</a>
                </div> -->


            </div>
        </div>





<?php endwhile;
endif; ?>
<?php get_footer() ?>