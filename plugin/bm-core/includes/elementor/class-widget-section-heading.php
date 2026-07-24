<?php
namespace BensonMukandiwa\Core\Elementor;
if ( ! defined( 'ABSPATH' ) ) { exit; }
final class Widget_Section_Heading extends \Elementor\Widget_Base {
	public function get_name(): string { return 'bm-section-heading'; }
	public function get_title(): string { return __( 'BM Section Heading', 'bm-core' ); }
	public function get_icon(): string { return 'eicon-heading'; }
	public function get_categories(): array { return array( 'benson-mukandiwa' ); }
	public function get_style_depends(): array { return array( 'bm-core-public' ); }
	protected function register_controls(): void {
		$this->start_controls_section( 'content', array( 'label' => __( 'Content', 'bm-core' ) ) );
		$this->add_control( 'eyebrow', array( 'label' => __( 'Eyebrow', 'bm-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Measured authority', 'bm-core' ) ) );
		$this->add_control( 'heading', array( 'label' => __( 'Heading', 'bm-core' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => __( 'A clear heading with consequence.', 'bm-core' ) ) );
		$this->add_control( 'description', array( 'label' => __( 'Description', 'bm-core' ), 'type' => \Elementor\Controls_Manager::TEXTAREA ) );
		$this->add_control( 'level', array( 'label' => __( 'Heading level', 'bm-core' ), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'h2', 'options' => array( 'h2' => 'H2', 'h3' => 'H3' ) ) );
		$this->end_controls_section();
	}
	protected function render(): void { $s = $this->get_settings_for_display(); $tag = in_array( $s['level'], array( 'h2', 'h3' ), true ) ? $s['level'] : 'h2'; echo '<header class="bm-widget-heading"><p class="bm-widget-eyebrow"><span></span>' . esc_html( $s['eyebrow'] ) . '</p><' . esc_html( $tag ) . '>' . esc_html( $s['heading'] ) . '</' . esc_html( $tag ) . '>'; if ( $s['description'] ) { echo '<p>' . esc_html( $s['description'] ) . '</p>'; } echo '</header>'; }
}
