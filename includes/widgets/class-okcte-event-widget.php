<?php
/**
 * Widget „ChurchTools: Termin" (Einzeltermin) → [okcts_event].
 *
 * @package Oikode\CtElementor\Widgets
 */

namespace Oikode\CtElementor\Widgets;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

class EventWidget extends BaseWidget {

	public function get_name(): string {
		return 'okcts_event';
	}

	public function get_title(): string {
		return __( 'ChurchTools: Termin', 'oikode-ct-elementor' );
	}

	public function get_icon(): string {
		return 'eicon-single-post';
	}

	protected function register_controls(): void {
		$cm = Controls_Manager::class;

		$this->start_controls_section( 'content_section', [
			'label' => __( 'Inhalt', 'oikode-ct-elementor' ),
			'tab'   => $cm::TAB_CONTENT,
		] );
		$this->add_event_select( 'event_id', __( 'Automatisch (nächster Termin)', 'oikode-ct-elementor' ) );
		$this->add_control( 'event_style', [
			'label'   => __( 'Stil', 'oikode-ct-elementor' ),
			'type'    => $cm::SELECT,
			'options' => [ 'card' => 'Card', 'split' => 'Split', 'minimal' => 'Minimal' ],
			'default' => 'card',
		] );
		$this->end_controls_section();

		$this->add_filter_controls();
		$this->add_show_controls( [
			'show_image'    => __( 'Bild', 'oikode-ct-elementor' ),
			'show_location' => __( 'Ort', 'oikode-ct-elementor' ),
			'show_time'     => __( 'Uhrzeit', 'oikode-ct-elementor' ),
			'time_range'    => __( 'Zeitspanne („von – bis")', 'oikode-ct-elementor' ),
			'show_calendar' => __( 'Kalendername', 'oikode-ct-elementor' ),
			'show_services' => __( 'Dienste', 'oikode-ct-elementor' ),
			'show_info'     => __( 'Beschreibung', 'oikode-ct-elementor' ),
		], [ 'show_image', 'show_location', 'show_time', 'show_calendar', 'show_info' ] );
		$this->add_design_controls();
	}

	protected function render(): void {
		$s = $this->get_settings_for_display();
		$this->echo_sc( 'okcts_event', array_merge( [
			'id'    => (int) ( $s['event_id'] ?? 0 ),
			'style' => (string) ( $s['event_style'] ?? 'card' ),
		],
			$this->filter_atts( $s ),
			$this->show_atts( $s, [ 'show_image', 'show_location', 'show_time', 'time_range', 'show_calendar', 'show_services', 'show_info' ] ),
			$this->design_atts( $s )
		) );
	}
}
