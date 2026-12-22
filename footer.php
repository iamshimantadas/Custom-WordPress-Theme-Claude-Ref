<?php defined( 'ABSPATH' ) || exit; ?>
	<footer class="main-footer">
		<div class="container">
			<div class="row">
				<div class="col-lg-4">
					<div class="about-footer">
						<div class="footer-logo">
							<?php avenix_img( get_field( 'footer_logo', 'option' ), get_bloginfo( 'name' ) ); ?>
						</div>
						<div class="about-footer-content">
							<p><?php avenix_text( get_field( 'footer_text', 'option' ) ); ?></p>
						</div>
						<div class="footer-social-links">
							<?php avenix_part( 'social-links' ); ?>
						</div>
					</div>
				</div>

				<div class="col-lg-2 col-md-3 col-6">
					<div class="footer-links">
						<h3><?php avenix_text( get_field( 'footer_menu_1_title', 'option' ) ); ?></h3>
						<?php wp_nav_menu( array( 'theme_location' => 'footer_1', 'container' => false, 'fallback_cb' => false, 'depth' => 1 ) ); ?>
					</div>
				</div>

				<div class="col-lg-3 col-md-4 col-6">
					<div class="footer-links">
						<h3><?php avenix_text( get_field( 'footer_menu_2_title', 'option' ) ); ?></h3>
						<?php wp_nav_menu( array( 'theme_location' => 'footer_2', 'container' => false, 'fallback_cb' => false, 'depth' => 1 ) ); ?>
					</div>
				</div>

				<div class="col-lg-3 col-md-5">
					<div class="footer-contact">
						<h3><?php avenix_text( get_field( 'footer_contact_title', 'option' ) ); ?></h3>
						<div class="footer-contact-details">
							<?php while ( have_rows( 'footer_contacts', 'option' ) ) : the_row(); ?>
								<div class="footer-info-box">
									<div class="icon-box"><?php avenix_img( get_sub_field( 'icon' ) ); ?></div>
									<div class="footer-info-box-content">
										<p><?php avenix_text( get_sub_field( 'text' ) ); ?></p>
									</div>
								</div>
							<?php endwhile; ?>
						</div>
					</div>
				</div>
			</div>

			<div class="footer-copyright">
				<div class="row align-items-center">
					<div class="col-lg-6 col-md-6">
						<div class="footer-copyright-text">
							<p><?php avenix_text( get_field( 'footer_copyright', 'option' ) ); ?></p>
						</div>
					</div>
					<div class="col-lg-6 col-md-6">
						<div class="footer-privacy-policy">
							<?php wp_nav_menu( array( 'theme_location' => 'footer_3', 'container' => false, 'fallback_cb' => false, 'depth' => 1 ) ); ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</footer>
<?php wp_footer(); ?>
</body>
</html>
