<?php
/**
 * Widget „ChurchTools: Ablauf" (Agenda) → [okcts_agenda].
 *
 * @package Oikode\CtElementor\Widgets
 */

namespace Oikode\CtElementor\Widgets;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

class AgendaWidget extends BaseWidget {

	public function get_name(): string {
		return 'okcts_agenda';
	}

	public function get_title(): string {
		return __( 'ChurchTools: Ablauf', 'oikode-ct-elementor' );
	}

	public function get_icon(): string {
		return 'eicon-bullet-list';
	}

	protected function register_controls(): void {
		$cm = Controls_Manager::class;

		$this->start_controls_section( 'content_section', [
			'label' => __( 'Inhalt', 'oikode-ct-elementor' ),
			'tab'   => $cm::TAB_CONTENT,
		] );
		$this->add_event_select( 'event_id', __( 'Automatisch (nächster Termin mit Ablauf)', 'oikode-ct-elementor' ) );
		$this->add_control( 'title', [
			'label'       => __( 'Eigener Titel', 'oikode-ct-elementor' ),
			'type'        => $cm::TEXT,
			'description' => __( 'Leer = Termin-Titel', 'oikode-ct-elementor' ),
		] );
		$this->add_control( 'types', [
			'label'       => __( 'Nur Eintrag-Typen', 'oikode-ct-elementor' ),
			'type'        => $cm::SELECT2,
			'multiple'    => true,
			'options'     => [
				'header' => __( 'Überschriften', 'oikode-ct-elementor' ),
				'text'   => __( 'Texte', 'oikode-ct-elementor' ),
				'song'   => __( 'Lieder', 'oikode-ct-elementor' ),
			],
			'label_block' => true,
			'description' => __( 'Leer = alle Typen', 'oikode-ct-elementor' ),
		] );
		$this->add_control( 'only', [
			'label'       => __( 'Nur Titel-Muster', 'oikode-ct-elementor' ),
			'type'        => $cm::TEXT,
			'description' => __( 'z. B. „Predigt*,Lesung*"', 'oikode-ct-elementor' ),
		] );
		$this->add_control( 'exclude', [
			'label'       => __( 'Titel-Muster ausblenden', 'oikode-ct-elementor' ),
			'type'        => $cm::TEXT,
			'description' => __( 'z. B. „Musikprobe,Zeit:*"', 'oikode-ct-elementor' ),
		] );
		$this->add_control( 'global_filter', [
			'label'        => __( 'Globale Freigabeliste', 'oikode-ct-elementor' ),
			'type'         => $cm::SWITCHER,
			'return_value' => '1',
			'default'      => '1',
			'description'  => __( 'Aus = Filter umgehen (für interne Seiten)', 'oikode-ct-elementor' ),
		] );
		$this->end_controls_section();

		$this->add_filter_controls( false, false, false );
		$this->add_show_controls( [
			'show_title'        => __( 'Kopfzeile (Titel + Datum)', 'oikode-ct-elementor' ),
			'show_times'        => __( 'Uhrzeiten', 'oikode-ct-elementor' ),
			'show_songs'        => __( 'Lieder hervorheben', 'oikode-ct-elementor' ),
			'show_song_details' => __( 'Lied-Details (Autor/CCLI)', 'oikode-ct-elementor' ),
			'show_before'       => __( 'Einträge vor Beginn (z. B. Probe)', 'oikode-ct-elementor' ),
			'show_headers'      => __( 'Zwischenüberschriften', 'oikode-ct-elementor' ),
			'show_note'         => __( 'Notizen', 'oikode-ct-elementor' ),
			'show_duration'     => __( 'Dauer der Einträge', 'oikode-ct-elementor' ),
		], [ 'show_title', 'show_times', 'show_songs', 'show_headers', 'show_note' ] );
		$this->add_design_controls( false );
	}

	protected function render(): void {
		$s = $this->get_settings_for_display();
		$types = is_array( $s['types'] ?? null ) ? implode( ',', $s['types'] ) : (string) ( $s['types'] ?? '' );
		$this->echo_sc( 'okcts_agenda', array_merge( [
			'event'         => (int) ( $s['event_id'] ?? 0 ),
			'title'         => (string) ( $s['title'] ?? '' ),
			'types'         => $types,
			'only'          => (string) ( $s['only'] ?? '' ),
			'exclude'       => (string) ( $s['exclude'] ?? '' ),
			'global_filter' => '1' === (string) ( $s['global_filter'] ?? '1' ) ? '1' : '0',
		],
			$this->filter_atts( $s ),
			$this->show_atts( $s, [ 'show_title', 'show_times', 'show_songs', 'show_song_details', 'show_before', 'show_headers', 'show_note', 'show_duration' ] ),
			$this->design_atts( $s, false )
		) );
	}
}
