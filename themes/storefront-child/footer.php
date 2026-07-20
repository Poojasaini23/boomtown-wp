<?php

/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after
 *
 * @package storefront
 */

?>
</div><!-- .col-md-12 -->
</div><!-- .row -->
</div><!-- .container -->
</div><!-- #content -->

<?php do_action('storefront_before_footer'); ?> 

<footer id="colophon" class="site-footer" role="contentinfo">
	<div class="container">
		<div class="row">
			<div class="col-md-6 footer-left-section">
				<div class="footer-logo footer-section">
					<a href="<?php echo get_home_url(); ?>">
						<img src="<?php the_field("footer_logo", "option"); ?>" alt="">
					</a>
				</div>
				<div class="footer-left-content footer-section">
					<?php the_field("footer_address", "option"); ?>
				</div>
				<div class="socia-site-icons row mx-0 footer-section">
					<?php $Case = get_field('social_media_repeater', "options");
					if (is_array($Case)) {
						foreach ($Case as $Case_list) { ?>
							<div class="social-icon-app">
								<a target="_blank" href="<?php echo $Case_list['social_media_repeater_url']; ?>">
									<?php echo $Case_list['social_media_repeater_text']; ?>
								</a>
							</div>
					<?php }
					} ?>
				</div>
			</div>
			<div class="col-md-6 footer-right-section">
				<h2 class="footer-section"><?php the_field("footer_title", "option"); ?></h2>
				<div class="row footer-menu footer-section">
					<div class="col-md-4 footer-left-menu">
						<?php
						$defaults = array(
							'menu' => 'footer menu',
							'menu_class' => 'nav navbar-nav'
						);
						wp_nav_menu($defaults);
						?>
					</div>
					<div class="col-md-4 footer-center-menu">
                        <?php
                          $defaults1 = array(
                               'menu' => 'footer menu 1',
                               'menu_class' => 'nav navbar-nav'
                          );

                          if (has_nav_menu($defaults1['menu'])) { 
                               wp_nav_menu($defaults1);
                          }
                         ?>

					</div>
					<div class="col-md-4 footer-right-menu">
						<?php
						$defaults2 = array(
							'menu' => 'footer menu 2',
							'menu_class' => 'nav navbar-nav'
						);
						 if (has_nav_menu($defaults2['menu'])) {
                               wp_nav_menu($defaults2);
                          }
						?>
					</div>
				</div>
			</div>
		</div>
        
        <div class="row footer-bottom-section">
			<div class="col-md-6">
				<div class="footer-copyright">
					<?php the_field("footer_copyright", "option"); ?>
				</div>
			</div>

			<div class="col-md-6">
				<div class="footer-right-content">
					<?php the_field("footer_right_content", "option"); ?>
				</div>
			</div>
		</div>

		<?php
		/**
		 * Functions hooked in to storefront_footer action
		 *
		 * @hooked storefront_footer_widgets - 10
		 * @hooked storefront_credit         - 20
		 */
		do_action('storefront_footer');
		?>

	</div><!-- .col-full -->
</footer><!-- #colophon -->

<?php do_action('storefront_after_footer'); ?>

</div><!-- #page -->

<?php wp_footer(); ?>

<script type="text/javascript" src="//code.jquery.com/jquery-1.11.0.min.js"></script>
<script type="text/javascript" src="//code.jquery.com/jquery-migrate-1.2.1.min.js"></script>

<script type='text/javascript' src='<?php bloginfo('template_directory'); ?>/js/bootstrap.min.js'></script>
<script type='text/javascript' src='<?php bloginfo('template_directory'); ?>/js/scripts.js' id='waypoints-js'></script>

</body>

</html>