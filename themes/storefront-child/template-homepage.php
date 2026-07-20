<?php

/**
 * The template for displaying the homepage.
 *
 * This page template will display any functions hooked into the `homepage` action.
 * By default this includes a variety of product displays and the page content itself. To change the order or toggle these components
 * use the Homepage Control plugin.
 * https://wordpress.org/plugins/homepage-control/
 *
 * Template name: Homepage
 *
 * @package storefront
 */

get_header(); ?>

<div class="home-header-section" style="background-image: url('<?php the_field("header_background_image"); ?>');">
    <div class="home-header-description">
        <div class="container">
            <div class="row">
                <div class="col-md-7 home-header-left-section">
                    <div class="home-header-left-bg">
                        <div class="home-header-title">
                            <?php the_field("header_left_title"); ?>
                        </div>
                        <div class="row home-left-repeater">
                            <?php if (have_rows('header_left_repeater')) : ?>
                                <?php while (have_rows('header_left_repeater')) : the_row(); ?>
                                    <div class="col-md-4 home-left-repeater-image">
                                        <a href="<?php the_sub_field("header_left_repeater_url"); ?>">
                                            <img src="<?php the_sub_field("header_left_repeater_image"); ?>" alt="">
                                        </a>
                                    </div>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </div>

                        <?php
                        $link = get_field('header_left_button');
                        if ($link) :
                            $link_url = $link['url'];
                            $link_title = $link['title'];
                            $link_target = $link['target'] ? $link['target'] : '_self';
                        ?>
                            <div class="header-button-section">
                                <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                                    <?php echo esc_html($link_title); ?>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-5 home-header-right-section">
                    <div class="home-header-right-bg">
                        <div>
                            <div class="home-header-right-heading">
                                <?php the_field("header_right_title"); ?>
                            </div>
                            <div class="home-header-title">
                                <p><?php the_field("header_right_heading"); ?></p>
                            </div>
                            <?php the_field("header_right_content"); ?>
                        </div>

                        <form id="myForm" action="<?php echo get_home_url(); ?>" method="POST">
                            <div class="track-id">
                                <input type="text" id="name" name="name" placeholder="Enter Cert ID">
                            </div>
                            <div class="home-submit-button">
                                <input type="submit" value="Track Grading">
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="Home-bg-color">
    <div class="container">
        <div class="row boomtown-sections home-UFC-champions-section">
            <div class="col-md-12 home-UFC-champions-content">
                <div class="home-UFC-champions-description" style="background-image: url('<?php the_field("home_ufc_background_image"); ?>');">
                    <img src="<?php the_field("home_ufc_background_image"); ?>" alt="" style="visibility: hidden; width: 100%;">
                    <div class="home-UFC-champions-desc">
                        <div class="container">
                            <div class="row home-UFC-champions-content">
                                <div class="col-md-6 px-0">
                                    <h2><?php the_field("home_ufc_title"); ?></h2>
                                    <?php the_field("home_ufc_content"); ?>
                                    <?php
                                    $link = get_field('home_ufc_button');
                                    if ($link) :
                                        $link_url = $link['url'];
                                        $link_title = $link['title'];
                                        $link_target = $link['target'] ? $link['target'] : '_self';
                                    ?>
                                        <div class="header-button-section">
                                            <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                                                <?php echo esc_html($link_title); ?>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="row boomtown-sections home-facebook-section">
            <div class="col-md-12 home-facebook-content">
                <div class="home-facebook-description" style="background-image: url('<?php the_field("home_facebook_background_image"); ?>');">
                    <img src="<?php the_field("home_facebook_background_image"); ?>" alt="" style="visibility: hidden; width: 100%;">
                    <div class="home-facebook-desc">
                        <h2><?php the_field("home_facebook_title"); ?></h2>
                        <?php
                        $link = get_field('home_facebook_button');
                        if ($link) :
                            $link_url = $link['url'];
                            $link_title = $link['title'];
                            $link_target = $link['target'] ? $link['target'] : '_self';
                        ?>
                            <div class="home-section-6-button header-button-section">
                                <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                                    <?php echo esc_html($link_title); ?>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<?php
get_footer();
