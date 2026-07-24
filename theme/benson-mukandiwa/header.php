<?php
/**
 * Site header.
 *
 * @package BensonMukandiwa
 */

?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to main content', 'benson-mukandiwa' ); ?></a>
<div id="page" class="site">
	<?php if ( get_theme_mod( 'bm_show_utility_bar', true ) ) : ?>
		<?php
		$bm_site_settings = wp_parse_args( (array) get_option( 'bm_site_settings', array() ), array( 'email' => 'info@bensonmukandiwa.com', 'phone' => '+263 71 319 7100', 'linkedin' => '', 'facebook' => '', 'instagram' => '', 'youtube' => '', 'x' => '' ) );
		$bm_utility_email = get_theme_mod( 'bm_utility_email', 'info@bensonmukandiwa.com' );
		$bm_utility_phone = get_theme_mod( 'bm_utility_phone', '+263 71 319 7100' );
		$bm_social_icons = array(
			'linkedin' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5.4 7.9H2V22h3.4V7.9ZM3.7 2A2 2 0 1 0 3.7 6a2 2 0 0 0 0-4Zm9 5.9H9.4V22h3.4v-7c0-1.9.4-3.7 2.7-3.7 2.3 0 2.3 2.1 2.3 3.8V22H21v-7.7c0-3.8-.8-6.7-5.2-6.7-2.1 0-3.5 1.2-4.1 2.3h-.1V7.9Z"/></svg>',
			'facebook' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 8.5V6.7c0-.8.5-1 1-1h2.8V2.1L15 2c-3.4 0-5 2-5 4.5v2H7V12h3v10h4V12h3.2l.5-3.5H14Z"/></svg>',
			'instagram' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 2h10a5 5 0 0 1 5 5v10a5 5 0 0 1-5 5H7a5 5 0 0 1-5-5V7a5 5 0 0 1 5-5Zm0 2a3 3 0 0 0-3 3v10a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3V7a3 3 0 0 0-3-3H7Zm10.5 1.5a1.25 1.25 0 1 1 0 2.5 1.25 1.25 0 0 1 0-2.5ZM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10Zm0 2a3 3 0 1 0 0 6 3 3 0 0 0 0-6Z"/></svg>',
			'youtube' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31 31 0 0 0 0 12a31 31 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31 31 0 0 0 24 12a31 31 0 0 0-.5-5.8ZM9.6 15.6V8.4L15.8 12l-6.2 3.6Z"/></svg>',
			'x' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18.9 2H22l-6.8 7.8L23.2 22h-6.3L12 15.6 6.4 22H3.3l7.3-8.3L2.8 2h6.4l4.4 5.8L18.9 2Zm-1.1 17.9h1.7L8.3 4H6.5l11.3 15.9Z"/></svg>',
		);
		?>
		<div class="utility-bar">
			<div class="bm-container utility-bar__inner">
				<span><?php echo esc_html( get_theme_mod( 'bm_utility_text', __( 'Global leadership and experience enhancement', 'benson-mukandiwa' ) ) ); ?></span>
				<?php if ( get_theme_mod( 'bm_show_utility_contacts', true ) ) : ?><div class="utility-bar__contacts"><a href="mailto:<?php echo esc_attr( antispambot( $bm_utility_email ) ); ?>"><?php echo esc_html( antispambot( $bm_utility_email ) ); ?></a><a href="tel:<?php echo esc_attr( preg_replace( '/[^+0-9]/', '', $bm_utility_phone ) ); ?>"><?php echo esc_html( $bm_utility_phone ); ?></a></div><?php endif; ?>
				<?php if ( get_theme_mod( 'bm_show_utility_social', true ) ) : ?>
				<div class="utility-bar__social" aria-label="<?php esc_attr_e( 'Social media', 'benson-mukandiwa' ); ?>">
					<?php foreach ( $bm_social_icons as $network => $icon ) : $url = get_theme_mod( 'bm_social_' . $network, $bm_site_settings[ $network ] ); if ( ! $url ) { continue; } ?><a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( ucfirst( $network ) ); ?>"><?php echo $icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a><?php endforeach; ?>
				</div>
				<?php endif; ?>
				<a href="#footer-contact"><?php esc_html_e( 'Contact', 'benson-mukandiwa' ); ?> <span aria-hidden="true">→</span></a>
			</div>
		</div>
	<?php endif; ?>
	<?php if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'header' ) ) : ?>
	<header id="masthead" class="site-header">
		<div class="bm-container site-header__inner">
			<div class="site-branding">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
						<span class="brand__monogram" aria-hidden="true">BM</span>
						<span class="brand__text"><span class="brand__name"><?php bloginfo( 'name' ); ?></span><small><?php esc_html_e( 'Leadership & Experience', 'benson-mukandiwa' ); ?></small></span>
					</a>
				<?php endif; ?>
			</div>

			<nav id="site-navigation" class="primary-navigation" aria-label="<?php esc_attr_e( 'Primary navigation', 'benson-mukandiwa' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'menu_id'        => 'primary-menu',
						'menu_class'     => 'primary-menu',
						'container'      => false,
						'fallback_cb'    => false,
					)
				);
				?>
			</nav>

			<?php
			$cta_label = get_theme_mod( 'bm_header_cta_label', __( 'Book Benson', 'benson-mukandiwa' ) );
			$cta_url   = get_theme_mod( 'bm_header_cta_url', '' );
			if ( $cta_label && $cta_url ) :
				?>
				<a class="bm-button bm-button--small header-cta" href="<?php echo esc_url( $cta_url ); ?>"><?php echo esc_html( $cta_label ); ?></a>
			<?php endif; ?>

			<button class="menu-toggle" type="button" aria-controls="mobile-navigation" aria-expanded="false" data-menu-open>
				<span><?php esc_html_e( 'Menu', 'benson-mukandiwa' ); ?></span><span class="menu-toggle__icon" aria-hidden="true"></span>
			</button>
		</div>
	</header>

	<div id="mobile-navigation" class="navigation-drawer" hidden data-navigation-drawer>
		<button class="navigation-drawer__backdrop" type="button" tabindex="-1" aria-label="<?php esc_attr_e( 'Close menu', 'benson-mukandiwa' ); ?>" data-menu-close></button>
		<div class="navigation-drawer__panel" role="dialog" aria-modal="true" aria-labelledby="mobile-navigation-title">
			<div class="navigation-drawer__header">
				<span id="mobile-navigation-title"><?php esc_html_e( 'Navigation', 'benson-mukandiwa' ); ?></span>
				<button class="icon-button" type="button" aria-label="<?php esc_attr_e( 'Close menu', 'benson-mukandiwa' ); ?>" data-menu-close><span aria-hidden="true">×</span></button>
			</div>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_class'     => 'mobile-menu',
					'container'      => 'nav',
					'container_aria_label' => esc_attr__( 'Mobile navigation', 'benson-mukandiwa' ),
					'fallback_cb'    => false,
				)
			);
			?>
			<?php if ( $cta_label && $cta_url ) : ?>
				<a class="bm-button bm-button--light navigation-drawer__cta" href="<?php echo esc_url( $cta_url ); ?>"><?php echo esc_html( $cta_label ); ?></a>
			<?php endif; ?>
		</div>
	</div>
	<?php endif; ?>
