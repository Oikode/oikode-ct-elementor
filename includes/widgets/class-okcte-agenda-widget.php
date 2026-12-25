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

	protected static function module(): string {
		return 'agenda';
	}

	public function get_name(): string {
		return 'okcts_agenda';
	}

	public function get_title(): string {
		return __( 'ChurchTools: Agenda', 'oikode-ct-elementor' );
	}

	public function get_icon(): string {
		return 'eicon-bullet-list';
	}

	protected function register_controls(): void {
		$cm = Controls_Manager::class;

		$this->start_controls_section( 'content_section', [
			'label' => __( 'Content', 'oikode-ct-elementor' ),
			'tab'   => $cm::TAB_CONTENT,
		] );
		$this->add_event_select( 'event_id', __( 'Automatic (next event with agenda)', 'oikode-ct-elementor' ) );
		$this->add_control( 'title', [
			'label'       => __( 'Custom title', 'oikode-ct-elementor' ),
			'type'        => $cm::TEXT,
			'description' => __( 'Empty = event title', 'oikode-ct-elementor' ),
		] );
		$this->add_control( 'types', [
			'label'       => __( 'Only item types', 'oikode-ct-elementor' ),
			'type'        => $cm::SELECT2,
			'multiple'    => true,
			'options'     => [
				'header' => __( 'Headings', 'oikode-ct-elementor' ),
				'text'   => __( 'Texts', 'oikode-ct-elementor' ),
				'song'   => __( 'Songs', 'oikode-ct-elementor' ),
			],
			'label_block' => true,
			'description' => __( 'Empty = all types', 'oikode-ct-elementor' ),
		] );
		$this->add_control( 'only', [
			'label'       => __( 'Only title pattern', 'oikode-ct-elementor' ),
			'type'        => $cm::TEXT,
			'description' => __( 'e.g. “Sermon*,Reading*”', 'oikode-ct-elementor' ),
		] );
		$this->add_control( 'exclude', [
			'label'       => __( 'Hide title patterns', 'oikode-ct-elementor' ),
			'type'        => $cm::TEXT,
			'description' => __( 'e.g. “Band rehearsal,Time:*”', 'oikode-ct-elementor' ),
		] );
		$this->add_control( 'global_filter', [
			'label'        => __( 'Global allowlist', 'oikode-ct-elementor' ),
			'type'         => $cm::SWITCHER,
			'return_value' => '1',
			'default'      => '1',
			'description'  => __( 'Off = bypass filter (for internal pages)', 'oikode-ct-elementor' ),
		] );
		$this->end_controls_section();

		$this->add_filter_controls( false, false, false );
		$this->add_show_controls( [
			'show_title'        => __( 'Header (title + date)', 'oikode-ct-elementor' ),
			'show_times'        => __( 'Times', 'oikode-ct-elementor' ),
			'show_songs'        => __( 'Highlight songs', 'oikode-ct-elementor' ),
			'show_song_details' => __( 'Song details (author/CCLI)', 'oikode-ct-elementor' ),
			'show_before'       => __( 'Items before start (e.g. rehearsal)', 'oikode-ct-elementor' ),
			'show_headers'      => __( 'Subheadings', 'oikode-ct-elementor' ),
			'show_note'         => __( 'Notes', 'oikode-ct-elementor' ),
			'show_duration'     => __( 'Duration of items', 'oikode-ct-elementor' ),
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
