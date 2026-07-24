<?php
namespace BensonMukandiwa\Core\Elementor;
if ( ! defined( 'ABSPATH' ) ) { exit; }
final class Widget_CTA extends \Elementor\Widget_Base {
	public function get_name(): string { return 'bm-cta'; }
	public function get_title(): string { return __( 'BM CTA Banner', 'bm-core' ); }
	public function get_icon(): string { return 'eicon-call-to-action'; }
	public function get_categories(): array { return array( 'benson-mukandiwa' ); }
	public function get_style_depends(): array { return array( 'bm-core-public' ); }
	protected function register_controls(): void {
		$this->start_controls_section( 'content', array( 'label' => __( 'Content', 'bm-core' ) ) );
		$this->add_control( 'eyebrow', array( 'label' => __( 'Eyebrow', 'bm-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Bring Benson to your organisation', 'bm-core' ) ) );
		$this->add_control( 'heading', array( 'label' => __( 'Heading', 'bm-core' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => __( 'Build an experience people remember.', 'bm-core' ) ) );
		$this->add_control( 'text', array( 'label' => __( 'Description', 'bm-core' ), 'type' => \Elementor\Controls_Manager::TEXTAREA ) );
		$this->add_control( 'label', array( 'label' => __( 'Button label', 'bm-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Start a conversation', 'bm-core' ) ) );
		$this->add_control( 'url', array( 'label' => __( 'Button link', 'bm-core' ), 'type' => \Elementor\Controls_Manager::URL, 'dynamic' => array( 'active' => true ) ) );
		$this->end_controls_section();
	}
	protected function render(): void { $s = $this->get_settings_for_display(); $url = $s['url']['url'] ?? ''; echo '<section class="bm-cta"><div><p class="bm-widget-eyebrow"><span></span>' . esc_html( $s['eyebrow'] ) . '</p><h2>' . esc_html( $s['heading'] ) . '</h2>'; if ( $s['text'] ) { echo '<p>' . esc_html( $s['text'] ) . '</p>'; } echo '</div>'; if ( $url && $s['label'] ) { echo '<a class="bm-core-button" href="' . esc_url( $url ) . '"' . ( ! empty( $s['url']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '' ) . '>' . esc_html( $s['label'] ) . ' <span aria-hidden="true">→</span></a>'; } echo '</section>'; }
}
