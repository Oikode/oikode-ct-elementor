<?php
/**
 * Widget „ChurchTools: Termine" (Listenansicht) → [okcts_events].
 *
 * @package Oikode\CtElementor\Widgets
 */

namespace Oikode\CtElementor\Widgets;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

class EventsWidget extends BaseWidget {

	public function get_name(): string {
		return 'okcts_events_list';
	}

	public function get_title(): string {
		return __( 'ChurchTools: Events', 'oikode-ct-elementor' );
	}

	public function get_icon(): string {
		return 'eicon-post-list';
	}

	protected function register_controls(): void {
		$cm = Controls_Manager::class;

		$this->start_controls_section( 'content_section', [
			'label' => __( 'Content', 'oikode-ct-elementor' ),
			'tab'   => $cm::TAB_CONTENT,
		] );
		$this->add_control( 'style', [
			'label'   => __( 'Style', 'oikode-ct-elementor' ),
			'type'    => $cm::SELECT,
			'options' => [ 'modern' => 'Modern', 'compact' => 'Compact', 'minimal' => 'Minimal' ],
			'default' => 'modern',
		] );
		$this->add_control( 'limit', [
			'label'   => __( 'Count', 'oikode-ct-elementor' ),
			'type'    => $cm::NUMBER,
			'default' => 5,
		] );
		$this->add_control( 'month_separator', [
			'label'        => __( 'Month separator', 'oikode-ct-elementor' ),
			'type'         => $cm::SWITCHER,
			'return_value' => '1',
			'default'      => '1',
		] );
		$this->end_controls_section();

		$this->add_filter_controls( true, true, true, true );
		$this->add_show_controls( [
			'time_range'    => __( 'Time range (“from – to”)', 'oikode-ct-elementor' ),
			'show_location' => __( 'Location', 'oikode-ct-elementor' ),
			'show_time'     => __( 'Time', 'oikode-ct-elementor' ),
			'show_calendar' => __( 'Calendar name', 'oikode-ct-elementor' ),
			'show_services' => __( 'Services', 'oikode-ct-elementor' ),
			'show_agenda'   => __( 'Agenda (order of service)', 'oikode-ct-elementor' ),
			'show_image'    => __( 'Image', 'oikode-ct-elementor' ),
			'show_info'     => __( 'Description', 'oikode-ct-elementor' ),
		], [ 'show_map', 'show_location', 'show_time', 'show_calendar', 'show_info' ],
			[ 'show_map' => [ 'event_info' => [ 'click', 'icon' ] ] ], true );
		$this->add_design_controls();
	}

	protected function render(): void {
		$s = $this->get_settings_for_display();
		$this->echo_sc( 'okcts_events', array_merge( [
			'style'           => (string) ( $s['style'] ?? 'modern' ),
			'limit'           => (int) ( $s['limit'] ?? 5 ),
			'month_separator' => '1' === (string) ( $s['month_separator'] ?? '1' ) ? '1' : '0',
			'event_info'      => (string) ( $s['event_info'] ?? '' ),
		],
			$this->filter_atts( $s ),
			$this->show_atts( $s, [ 'show_map', 'time_range', 'show_location', 'show_time', 'show_calendar', 'show_services', 'show_agenda', 'show_image', 'show_info' ] ),
			$this->info_source_atts( $s ),
			$this->design_atts( $s )
		) );
	}
}
