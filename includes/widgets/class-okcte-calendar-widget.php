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
		return __( 'ChurchTools: Kalender', 'oikode-ct-elementor' );
	}

	public function get_icon(): string {
		return 'eicon-calendar';
	}

	protected function register_controls(): void {
		$cm = Controls_Manager::class;

		$this->start_controls_section( 'content_section', [
			'label' => __( 'Inhalt', 'oikode-ct-elementor' ),
			'tab'   => $cm::TAB_CONTENT,
		] );
		$this->add_control( 'cal_view', [
			'label'   => __( 'Ansicht', 'oikode-ct-elementor' ),
			'type'    => $cm::SELECT,
			'options' => [
				'month' => __( 'Monat', 'oikode-ct-elementor' ),
				'week'  => __( 'Woche', 'oikode-ct-elementor' ),
				'day'   => __( 'Tag', 'oikode-ct-elementor' ),
			],
			'default' => 'month',
		] );
		$this->add_control( 'time_range', [
			'label'        => __( 'Zeitspanne anzeigen', 'oikode-ct-elementor' ),
			'type'         => $cm::SWITCHER,
			'return_value' => '1',
			'description'  => __( 'Endzeit in Badge/Tooltip („von – bis")', 'oikode-ct-elementor' ),
		] );
		$this->add_control( 'show_calendar', [
			'label'        => __( 'Kalendername', 'oikode-ct-elementor' ),
			'type'         => $cm::SWITCHER,
			'return_value' => '1',
			'default'      => '1',
			'description'  => __( 'In Tagesansicht/Tooltip', 'oikode-ct-elementor' ),
		] );
		$this->add_control( 'show_services', [
			'label'        => __( 'Dienste im Detail-Modal', 'oikode-ct-elementor' ),
			'type'         => $cm::SWITCHER,
			'return_value' => '1',
			'default'      => '1',
		] );
		$this->add_control( 'show_map', [
			'label'        => __( 'Karte (OpenStreetMap)', 'oikode-ct-elementor' ),
			'type'         => $cm::SWITCHER,
			'return_value' => '1',
			'default'      => '1',
			'description'  => __( 'Im Detail-Modal, wenn Koordinaten vorhanden', 'oikode-ct-elementor' ),
			'condition'    => [ 'event_info' => [ 'click', 'icon' ] ],
		] );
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
			$this->show_atts( $s, [ 'time_range', 'show_calendar', 'show_services', 'show_map' ] ),
			$this->design_atts( $s )
		) );
	}
}
