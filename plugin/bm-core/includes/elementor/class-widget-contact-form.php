<?php
namespace BensonMukandiwa\Core\Elementor;
if ( ! defined( 'ABSPATH' ) ) { exit; }
final class Widget_Contact_Form extends \Elementor\Widget_Base {
	public function get_name(): string { return 'bm-contact-form'; }
	public function get_title(): string { return __( 'BM Contact Form 7', 'bm-core' ); }
	public function get_icon(): string { return 'eicon-form-horizontal'; }
	public function get_categories(): array { return array( 'benson-mukandiwa' ); }
	public function get_style_depends(): array { return array( 'bm-core-forms' ); }
	protected function register_controls(): void {
		$this->start_controls_section( 'content', array( 'label' => __( 'Form', 'bm-core' ) ) );
		$this->add_control( 'heading', array( 'label' => __( 'Heading', 'bm-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Start the right conversation', 'bm-core' ) ) );
		$this->add_control( 'form_id', array( 'label' => __( 'Choose a form', 'bm-core' ), 'type' => \Elementor\Controls_Manager::SELECT2, 'options' => $this->form_options(), 'label_block' => true, 'description' => __( 'Select an existing Contact Form 7 form by name. Run Tools > BM Demo Setup if the list is empty.', 'bm-core' ) ) );
		$this->end_controls_section();
	}
	private function form_options(): array {
		$options = array( '' => __( 'Select a form', 'bm-core' ) );
		if ( class_exists( '\\WPCF7_ContactForm' ) ) { foreach ( \WPCF7_ContactForm::find() as $form ) { $options[ (string) $form->id() ] = $form->title(); } }
		return $options;
	}
	protected function render(): void {
		$s = $this->get_settings_for_display(); echo '<section class="bm-form-embed"><h2>' . esc_html( $s['heading'] ) . '</h2>';
		if ( ! class_exists( '\\WPCF7_ContactForm' ) ) { echo current_user_can( 'edit_posts' ) ? '<p>' . esc_html__( 'Activate Contact Form 7 to render this form.', 'bm-core' ) . '</p>' : '<p>' . esc_html__( 'The enquiry form is temporarily unavailable. Please use the published contact details.', 'bm-core' ) . '</p>'; }
		elseif ( ! empty( $s['form_id'] ) && \WPCF7_ContactForm::get_instance( $s['form_id'] ) ) { echo do_shortcode( '[contact-form-7 id="' . absint( $s['form_id'] ) . '"]' ); }
		else { echo '<p>' . esc_html__( 'Choose a Contact Form 7 form from the widget settings.', 'bm-core' ) . '</p>'; }
		echo '</section>';
	}
}
