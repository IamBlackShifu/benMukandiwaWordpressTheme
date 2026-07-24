<?php
namespace BensonMukandiwa\Core\Elementor;
if ( ! defined( 'ABSPATH' ) ) { exit; }
final class Widget_Content_Grid extends \Elementor\Widget_Base {
	public function get_name(): string { return 'bm-content-grid'; }
	public function get_title(): string { return __( 'BM Content Grid', 'bm-core' ); }
	public function get_icon(): string { return 'eicon-posts-grid'; }
	public function get_categories(): array { return array( 'benson-mukandiwa' ); }
	public function get_style_depends(): array { return array( 'bm-core-public' ); }
	protected function register_controls(): void {
		$this->start_controls_section( 'query', array( 'label' => __( 'Content query', 'bm-core' ) ) );
		$options = array(); foreach ( \BensonMukandiwa\Core\Post_Types::TYPES as $key => $config ) { $options[ $key ] = $config[1]; }
		$this->add_control( 'type', array( 'label' => __( 'Content type', 'bm-core' ), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'bm_service', 'options' => $options ) );
		$this->add_control( 'limit', array( 'label' => __( 'Items', 'bm-core' ), 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 6, 'min' => 1, 'max' => 24 ) );
		$this->add_control( 'columns', array( 'label' => __( 'Columns', 'bm-core' ), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 3, 'options' => array( 1 => '1', 2 => '2', 3 => '3', 4 => '4' ) ) );
		$this->add_control( 'featured', array( 'label' => __( 'Featured only', 'bm-core' ), 'type' => \Elementor\Controls_Manager::SWITCHER ) );
		$this->add_control( 'verified', array( 'label' => __( 'Verified only', 'bm-core' ), 'type' => \Elementor\Controls_Manager::SWITCHER, 'description' => __( 'Recommended for recognitions, organisations, and testimonials.', 'bm-core' ) ) );
		$this->end_controls_section();
	}
	protected function render(): void { $s = $this->get_settings_for_display(); echo do_shortcode( sprintf( '[bm_content_grid type="%s" limit="%d" columns="%d" featured="%s" verified="%s"]', esc_attr( $s['type'] ), absint( $s['limit'] ), absint( $s['columns'] ), 'yes' === $s['featured'] ? 'true' : 'false', 'yes' === $s['verified'] ? 'true' : 'false' ) ); }
}
