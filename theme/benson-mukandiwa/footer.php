<?php
/**
 * Site footer.
 *
 * @package BensonMukandiwa
 */

?>
	<?php $bm_footer_settings = array( 'email' => get_theme_mod( 'bm_utility_email', 'info@bensonmukandiwa.com' ), 'phone' => get_theme_mod( 'bm_utility_phone', '+263 71 319 7100' ) ); ?>
	<?php if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'footer' ) ) : ?>
	<section class="footer-invitation">
		<div class="bm-container footer-invitation__inner">
			<div><p class="bm-eyebrow"><span></span><?php esc_html_e( 'Begin the conversation', 'benson-mukandiwa' ); ?></p><h2><?php esc_html_e( 'Create an experience people will carry forward.', 'benson-mukandiwa' ); ?></h2></div>
			<a class="bm-button bm-button--light" href="<?php echo esc_url( home_url( '/book-benson/' ) ); ?>"><?php esc_html_e( 'Book Benson', 'benson-mukandiwa' ); ?> <span aria-hidden="true">&rarr;</span></a>
		</div>
	</section>
	<footer id="colophon" class="site-footer">
		<div class="bm-container site-footer__grid">
			<div class="site-footer__identity" id="footer-contact">
				<a class="brand brand--inverse" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<span class="brand__monogram" aria-hidden="true">BM</span>
					<span class="brand__name"><?php bloginfo( 'name' ); ?></span>
				</a>
				<p><?php echo esc_html( get_bloginfo( 'description' ) ); ?></p>
				<p class="site-footer__contact"><a href="mailto:<?php echo esc_attr( antispambot( $bm_footer_settings['email'] ) ); ?>"><?php echo esc_html( antispambot( $bm_footer_settings['email'] ) ); ?></a><br><a href="tel:<?php echo esc_attr( preg_replace( '/[^+0-9]/', '', $bm_footer_settings['phone'] ) ); ?>"><?php echo esc_html( $bm_footer_settings['phone'] ); ?></a></p>
			</div>
			<div>
				<h2 class="site-footer__title"><?php esc_html_e( 'Explore', 'benson-mukandiwa' ); ?></h2>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'menu_class'     => 'footer-menu',
						'container'      => false,
						'fallback_cb'    => false,
					)
				);
				?>
			</div>
			<?php if ( is_active_sidebar( 'footer-1' ) ) : ?><div class="footer-widgets"><?php dynamic_sidebar( 'footer-1' ); ?></div><?php endif; ?>
			<?php if ( is_active_sidebar( 'footer-2' ) ) : ?><div class="footer-widgets"><?php dynamic_sidebar( 'footer-2' ); ?></div><?php endif; ?>
		</div>
		<div class="bm-container site-footer__bottom">
			<p>
				<?php
				printf(
					/* translators: %1$s is the year; %2$s is the site name. */
					esc_html__( 'Copyright %1$s %2$s. All rights reserved.', 'benson-mukandiwa' ),
					esc_html( wp_date( 'Y' ) ),
					esc_html( get_bloginfo( 'name' ) )
				);
				?>
			</p>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'legal',
					'menu_class'     => 'legal-menu',
					'container'      => false,
					'fallback_cb'    => false,
				)
			);
			?>
			<p class="site-footer__credit"><?php esc_html_e( 'An Infinity Lines of Code theme.', 'benson-mukandiwa' ); ?> <a href="https://infinitylinesofcode.com" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Website by Infinity Lines of Code', 'benson-mukandiwa' ); ?></a></p>
		</div>
	</footer>
	<?php endif; ?>
	<?php if ( get_theme_mod( 'bm_show_back_to_top', true ) ) : ?>
		<a class="back-to-top" href="#page"><span class="screen-reader-text"><?php esc_html_e( 'Back to top', 'benson-mukandiwa' ); ?></span><span aria-hidden="true">↑</span></a>
	<?php endif; ?>
</div>
<?php wp_footer(); ?>
</body>
</html>
