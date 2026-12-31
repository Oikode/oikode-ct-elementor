<?php
/**
 * Widget „ChurchTools: Kalender" → [okcts_calendar].
 *
 * @package Oikode\CtElementor\Widgets
 */

namespace Oikode\CtElementor\Widgets;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

class CalendarWidget extends BaseWidget {

	public function get_name(): string {
		return 'okcts_calendar';
	}

	public function get_title(): string {
		return __( 'ChurchTools: Calendar', 'oikode-ct-elementor' );
	}

	public function get_icon(): string {
		return 'eicon-calendar';
	}

	protected function register_controls(): void {
		$cm = Controls_Manager::class;

		$this->start_controls_section( 'content_section', [
			'label' => __( 'Content', 'oikode-ct-elementor' ),
			'tab'   => $cm::TAB_CONTENT,
		] );
		$this->add_control( 'cal_view', [
			'label'   => __( 'View', 'oikode-ct-elementor' ),
			'type'    => $cm::SELECT,
			'options' => [
				'month' => __( 'Month', 'oikode-ct-elementor' ),
				'week'  => __( 'Week', 'oikode-ct-elementor' ),
				'day'   => __( 'Day', 'oikode-ct-elementor' ),
			],
			'default' => 'month',
		] );
		$this->add_control( 'show_filter', [
			'label'        => __( 'Category filter', 'oikode-ct-elementor' ),
			'type'         => $cm::SWITCHER,
			'return_value' => '1',
			'description'  => __( 'Collapsible calendar chips above the calendar', 'oikode-ct-elementor' ),
		] );
		$this->add_control( 'time_range', [
			'label'        => __( 'Show time range', 'oikode-ct-elementor' ),
			'type'         => $cm::SWITCHER,
			'return_value' => '1',
			'description'  => __( 'End time in badge/tooltip (“from – to”)', 'oikode-ct-elementor' ),
		] );
		$this->add_control( 'show_calendar', [
			'label'        => __( 'Calendar name', 'oikode-ct-elementor' ),
			'type'         => $cm::SWITCHER,
			'return_value' => '1',
			'default'      => '1',
			'description'  => __( 'In day view/tooltip', 'oikode-ct-elementor' ),
		] );
		$this->add_control( 'show_services', [
			'label'        => __( 'Services in detail modal', 'oikode-ct-elementor' ),
			'type'         => $cm::SWITCHER,
			'return_value' => '1',
			'default'      => '1',
		] );
		$this->add_control( 'show_agenda', [
			'label'        => __( 'Agenda in detail modal', 'oikode-ct-elementor' ),
			'type'         => $cm::SWITCHER,
			'return_value' => '1',
			'default'      => '',
			'condition'    => [ 'event_info' => [ 'click', 'icon' ] ],
		] );
		$this->add_control( 'show_map', [
			'label'        => __( 'Map (OpenStreetMap)', 'oikode-ct-elementor' ),
			'type'         => $cm::SWITCHER,
			'return_value' => '1',
			'default'      => '1',
			'description'  => __( 'In detail modal, when coordinates exist', 'oikode-ct-elementor' ),
			'condition'    => [ 'event_info' => [ 'click', 'icon' ] ],
		] );
		$this->add_info_source_control();
		$this->end_controls_section();

		$this->add_filter_controls( false, true );
		$this->add_design_controls();
	}

	protected function render(): void {
		$s = $this->get_settings_for_display();
		$this->echo_sc( 'okcts_calendar', array_merge( [
			'view'       => (string) ( $s['cal_view'] ?? 'month' ),
			'event_info' => (string) ( $s['event_info'] ?? '' ),
		],
			$this->filter_atts( $s ),
			$this->show_atts( $s, [ 'time_range', 'show_calendar', 'show_services', 'show_agenda', 'show_map', 'show_filter' ] ),
			$this->info_source_atts( $s ),
			$this->design_atts( $s )
		) );
	}
}
