<?php
/**
 * Widget „ChurchTools: Countdown" → [okcts_countdown].
 *
 * @package Oikode\CtElementor\Widgets
 */

namespace Oikode\CtElementor\Widgets;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

class CountdownWidget extends BaseWidget {

	public function get_name(): string {
		return 'okcts_countdown';
	}

	public function get_title(): string {
		return __( 'ChurchTools: Countdown', 'oikode-ct-elementor' );
	}

	public function get_icon(): string {
		return 'eicon-countdown';
	}

	protected function register_controls(): void {
		$cm = Controls_Manager::class;

		$this->start_controls_section( 'content_section', [
			'label' => __( 'Content', 'oikode-ct-elementor' ),
			'tab'   => $cm::TAB_CONTENT,
		] );
		$this->add_event_select( 'event_id', __( 'Automatic (next event)', 'oikode-ct-elementor' ) );
		$this->add_control( 'cd_style', [
			'label'   => __( 'Style', 'oikode-ct-elementor' ),
			'type'    => $cm::SELECT,
			'options' => [
				'hero'    => 'Hero',
				'card'    => 'Card',
				'minimal' => 'Minimal',
				'ring'    => 'Ring',
				'banner'  => 'Banner',
				'split'   => 'Split',
			],
			'default' => 'hero',
		] );
		$this->end_controls_section();

		$this->add_filter_controls();
		$this->add_show_controls( [
			'show_location' => __( 'Location', 'oikode-ct-elementor' ),
			'show_time'     => __( 'Time', 'oikode-ct-elementor' ),
			'time_range'    => __( 'Time range (“from – to”)', 'oikode-ct-elementor' ),
			'show_calendar' => __( 'Calendar name', 'oikode-ct-elementor' ),
			'show_services' => __( 'Services', 'oikode-ct-elementor' ),
			'show_image'    => __( 'Image', 'oikode-ct-elementor' ),
			'show_info'     => __( 'Description', 'oikode-ct-elementor' ),
		], [ 'show_location', 'show_time', 'show_calendar', 'show_image', 'show_info' ], [], true );
		$this->add_design_controls();
	}

	protected function render(): void {
		$s = $this->get_settings_for_display();
		$this->echo_sc( 'okcts_countdown', array_merge( [
			'id'    => (int) ( $s['event_id'] ?? 0 ),
			'style' => (string) ( $s['cd_style'] ?? 'hero' ),
		],
			$this->filter_atts( $s ),
			$this->show_atts( $s, [ 'show_location', 'show_time', 'time_range', 'show_calendar', 'show_services', 'show_image', 'show_info' ] ),
			$this->info_source_atts( $s ),
			$this->design_atts( $s )
		) );
	}
}
