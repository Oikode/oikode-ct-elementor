<?php
/**
 * Widget „ChurchTools: Raster" → [okcts_grid].
 *
 * @package Oikode\CtElementor\Widgets
 */

namespace Oikode\CtElementor\Widgets;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

class GridWidget extends BaseWidget {

	public function get_name(): string {
		return 'okcts_grid';
	}

	public function get_title(): string {
		return __( 'ChurchTools: Grid', 'oikode-ct-elementor' );
	}

	public function get_icon(): string {
		return 'eicon-gallery-grid';
	}

	protected function register_controls(): void {
		$cm = Controls_Manager::class;

		$this->start_controls_section( 'content_section', [
			'label' => __( 'Content', 'oikode-ct-elementor' ),
			'tab'   => $cm::TAB_CONTENT,
		] );
		$this->add_control( 'grid_style', [
			'label'   => __( 'Style', 'oikode-ct-elementor' ),
			'type'    => $cm::SELECT,
			'options' => [ 'modern' => 'Modern', 'compact' => 'Compact', 'minimal' => 'Minimal' ],
			'default' => 'modern',
		] );
		$this->add_control( 'columns', [
			'label'   => __( 'Columns', 'oikode-ct-elementor' ),
			'type'    => $cm::SELECT,
			'options' => [ '1' => '1', '2' => '2', '3' => '3', '4' => '4' ],
			'default' => '3',
		] );
		$this->add_control( 'limit', [
			'label'   => __( 'Count', 'oikode-ct-elementor' ),
			'type'    => $cm::NUMBER,
			'default' => 6,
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
			'show_tags'     => __( 'Tags', 'oikode-ct-elementor' ),
		], [ 'show_map', 'show_location', 'show_time', 'show_image' ],
			[ 'show_map' => [ 'event_info' => [ 'click', 'icon' ] ] ], true );
		$this->add_design_controls();
	}

	protected function render(): void {
		$s = $this->get_settings_for_display();
		$this->echo_sc( 'okcts_grid', array_merge( [
			'grid_style' => (string) ( $s['grid_style'] ?? 'modern' ),
			'columns'    => (string) ( $s['columns'] ?? '3' ),
			'limit'      => (int) ( $s['limit'] ?? 6 ),
			'event_info' => (string) ( $s['event_info'] ?? '' ),
		],
			$this->filter_atts( $s ),
			$this->show_atts( $s, [ 'show_map', 'time_range', 'show_location', 'show_time', 'show_calendar', 'show_services', 'show_agenda', 'show_image', 'show_info', 'show_tags' ] ),
			$this->info_source_atts( $s ),
			$this->design_atts( $s )
		) );
	}
}
