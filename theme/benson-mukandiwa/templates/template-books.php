<?php
/** Template Name: Books and Publications @package BensonMukandiwa */
get_header();
while ( have_posts() ) : the_post();
?>
<main id="primary" class="site-main">
	<?php \BensonMukandiwa\Theme\page_hero( __( 'Books and publications', 'benson-mukandiwa' ), get_the_title(), has_excerpt() ? get_the_excerpt() : __( 'Practical ideas for leaders, experience professionals, entrepreneurs and people committed to growth.', 'benson-mukandiwa' ) ); ?>
	<section class="bm-section"><div class="bm-container bm-split"><div><p class="bm-eyebrow"><span></span><?php esc_html_e( 'Published thinking', 'benson-mukandiwa' ); ?></p><h2><?php esc_html_e( 'Ideas become useful when people can carry them into action.', 'benson-mukandiwa' ); ?></h2></div><div class="bm-prose"><p><?php esc_html_e( 'Benson’s 29 published titles explore Customer Experience, Employee Experience, leadership, service, entrepreneurship, workplace motivation and personal excellence.', 'benson-mukandiwa' ); ?></p><p><?php esc_html_e( 'The books are written for leaders, teams and individuals seeking a practical way to understand experience and create meaningful progress.', 'benson-mukandiwa' ); ?></p><a class="bm-text-link" href="https://www.amazon.com/stores/Benson-Mukandiwa/author/B0D6LYWWJX/allbooks?ccs_id=902138e0-239b-48f4-91db-0f21c1fc6abb" target="_blank" rel="noopener noreferrer sponsored"><?php esc_html_e( 'Browse 28 titles on Amazon', 'benson-mukandiwa' ); ?> <span aria-hidden="true">&nearr;</span></a><br><a class="bm-text-link" href="https://www.morebooks.shop/shop-ui/shop/search?q=mukandiwa%20&page=1" target="_blank" rel="noopener noreferrer sponsored"><?php esc_html_e( 'Find the additional title on MoreBooks', 'benson-mukandiwa' ); ?> <span aria-hidden="true">&nearr;</span></a></div></div></section>
	<section class="bm-section bm-section--navy"><div class="bm-container">
		<?php \BensonMukandiwa\Theme\section_heading( __( 'Reading pathways', 'benson-mukandiwa' ), __( 'Find a useful starting point for the challenge in front of you.', 'benson-mukandiwa' ) ); ?>
		<div class="bm-reading-pathways">
			<article><span>01</span><h3><?php esc_html_e( 'Experience and service', 'benson-mukandiwa' ); ?></h3><p><?php esc_html_e( 'Explore how employee experience, customer experience and service culture work together.', 'benson-mukandiwa' ); ?></p></article>
			<article><span>02</span><h3><?php esc_html_e( 'Leadership and workplaces', 'benson-mukandiwa' ); ?></h3><p><?php esc_html_e( 'Consider the leadership behaviours and workplace conditions that help organisations perform.', 'benson-mukandiwa' ); ?></p></article>
			<article><span>03</span><h3><?php esc_html_e( 'Entrepreneurship and growth', 'benson-mukandiwa' ); ?></h3><p><?php esc_html_e( 'Move from aspiration to action through personal excellence, enterprise and deliberate development.', 'benson-mukandiwa' ); ?></p></article>
		</div>
	</div></section>
	<?php \BensonMukandiwa\Theme\page_editor_content(); ?>
	<section class="bm-section bm-section--cool bm-books-catalogue"><div class="bm-container"><?php \BensonMukandiwa\Theme\section_heading( __( 'Publication catalogue', 'benson-mukandiwa' ), __( 'Explore 28 titles with approved information.', 'benson-mukandiwa' ), __( 'Use the retailer links above to browse all 29 published titles and check current formats, pricing and availability.', 'benson-mukandiwa' ) ); \BensonMukandiwa\Theme\core_grid( 'bm_book', 28, false, 4 ); ?></div></section>
	<section class="bm-section"><div class="bm-container bm-form-section"><div><?php \BensonMukandiwa\Theme\section_heading( __( 'Organisational reading', 'benson-mukandiwa' ), __( 'Considering books for a team or programme?', 'benson-mukandiwa' ), __( ' ', 'benson-mukandiwa' ) ); ?></div><?php \BensonMukandiwa\Theme\form_embed_message( __( 'Book or Bulk Order Enquiry form', 'benson-mukandiwa' ), 'book-bulk-order-enquiry' ); ?></div></section>
</main>
<?php endwhile; get_footer(); ?>
