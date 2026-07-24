<?php
namespace BensonMukandiwa\Core\Elementor;
if ( ! defined( 'ABSPATH' ) ) { exit; }
final class Widget_Profile_Hero extends \Elementor\Widget_Base {
	public function get_name(): string { return 'bm-profile-hero'; }
	public function get_title(): string { return __( 'BM Profile Hero', 'bm-core' ); }
	public function get_icon(): string { return 'eicon-banner'; }
	public function get_categories(): array { return array( 'benson-mukandiwa' ); }
	public function get_style_depends(): array { return array( 'bm-core-public' ); }
	protected function register_controls(): void {
		$this->start_controls_section( 'content', array( 'label' => __( 'Content', 'bm-core' ) ) );
		$this->add_control( 'eyebrow', array( 'label' => __( 'Eyebrow', 'bm-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Customer Experience · Leadership · Strategy', 'bm-core' ) ) );
		$this->add_control( 'heading', array( 'label' => __( 'Heading', 'bm-core' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => __( 'Transforming Customer Experience Through Global Leadership', 'bm-core' ) ) );
		$this->add_control( 'description', array( 'label' => __( 'Description', 'bm-core' ), 'type' => \Elementor\Controls_Manager::TEXTAREA ) );
		$this->add_control( 'image', array( 'label' => __( 'Portrait', 'bm-core' ), 'type' => \Elementor\Controls_Manager::MEDIA, 'default' => array( 'url' => \Elementor\Utils::get_placeholder_image_src() ) ) );
		$this->add_control( 'primary_label', array( 'label' => __( 'Primary button label', 'bm-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Book Benson', 'bm-core' ) ) );
		$this->add_control( 'primary_url', array( 'label' => __( 'Primary button link', 'bm-core' ), 'type' => \Elementor\Controls_Manager::URL ) );
		$this->end_controls_section();
	}
	protected function render(): void { $s = $this->get_settings_for_display(); echo '<section class="bm-profile-hero"><div><p class="bm-widget-eyebrow"><span></span>' . esc_html( $s['eyebrow'] ) . '</p><h1>' . esc_html( $s['heading'] ) . '</h1>'; if ( $s['description'] ) { echo '<p class="bm-profile-hero__lead">' . esc_html( $s['description'] ) . '</p>'; } $url = $s['primary_url']['url'] ?? ''; if ( $url ) { echo '<a class="bm-core-button" href="' . esc_url( $url ) . '">' . esc_html( $s['primary_label'] ) . ' <span aria-hidden="true">↗</span></a>'; } echo '</div>'; if ( ! empty( $s['image']['id'] ) ) { echo '<figure>' . wp_get_attachment_image( absint( $s['image']['id'] ), 'large', false, array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ) . '</figure>'; } elseif ( ! empty( $s['image']['url'] ) ) { echo '<figure><img src="' . esc_url( $s['image']['url'] ) . '" alt=""></figure>'; } echo '</section>'; }
}
