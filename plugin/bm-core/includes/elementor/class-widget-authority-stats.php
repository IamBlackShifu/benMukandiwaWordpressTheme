<?php
namespace BensonMukandiwa\Core\Elementor;
if ( ! defined( 'ABSPATH' ) ) { exit; }
final class Widget_Authority_Stats extends \Elementor\Widget_Base {
	public function get_name(): string { return 'bm-authority-stats'; }
	public function get_title(): string { return __( 'BM Authority Stats', 'bm-core' ); }
	public function get_icon(): string { return 'eicon-counter'; }
	public function get_categories(): array { return array( 'benson-mukandiwa' ); }
	public function get_style_depends(): array { return array( 'bm-core-public' ); }
	protected function register_controls(): void {
		$this->start_controls_section( 'content', array( 'label' => __( 'Statistics', 'bm-core' ) ) ); $repeater = new \Elementor\Repeater();
		$repeater->add_control( 'value', array( 'label' => __( 'Value', 'bm-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '20+' ) );
		$repeater->add_control( 'label', array( 'label' => __( 'Label', 'bm-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Years of experience', 'bm-core' ) ) );
		$repeater->add_control( 'source', array( 'label' => __( 'Source note', 'bm-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'description' => __( 'Keep concise and only use approved values.', 'bm-core' ) ) );
		$this->add_control( 'stats', array( 'label' => __( 'Stats', 'bm-core' ), 'type' => \Elementor\Controls_Manager::REPEATER, 'fields' => $repeater->get_controls(), 'default' => array( array( 'value' => '20+', 'label' => __( 'Years of experience', 'bm-core' ), 'source' => __( 'Approval required', 'bm-core' ) ) ) ) );
		$this->end_controls_section();
	}
	protected function render(): void { $s = $this->get_settings_for_display(); echo '<dl class="bm-stats">'; foreach ( $s['stats'] as $stat ) { if ( ! $stat['value'] || ! $stat['label'] ) { continue; } echo '<div><dt>' . esc_html( $stat['label'] ) . '</dt><dd>' . esc_html( $stat['value'] ) . '</dd>'; if ( $stat['source'] ) { echo '<small>' . esc_html( $stat['source'] ) . '</small>'; } echo '</div>'; } echo '</dl>'; }
}
