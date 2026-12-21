<?php
/**
 * Widget „ChurchTools: Karussell" → [okcts_events layout="carousel"].
 *
 * @package Oikode\CtElementor\Widgets
 */

namespace Oikode\CtElementor\Widgets;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

class CarouselWidget extends BaseWidget {

	public function get_name(): string {
		return 'okcts_carousel';
	}

	public function get_title(): string {
		return __( 'ChurchTools: Carousel', 'oikode-ct-elementor' );
	}

	public function get_icon(): string {
		return 'eicon-slider-push';
	}

	protected function register_controls(): void {
		$cm = Controls_Manager::class;

		$this->start_controls_section( 'content_section', [
			'label' => __( 'Content', 'oikode-ct-elementor' ),
			'tab'   => $cm::TAB_CONTENT,
		] );
		$this->add_control( 'carousel_variant', [
			'label'   => __( 'Variant', 'oikode-ct-elementor' ),
			'type'    => $cm::SELECT,
			'options' => [
				'cards'   => 'Cards',
				'full'    => 'Full',
				'peek'    => 'Peek',
				'minimal' => 'Minimal',
			],
			'default' => 'cards',
		] );
		$this->add_control( 'carousel_autoplay', [
			'label'   => __( 'Autoplay (sec.)', 'oikode-ct-elementor' ),
			'type'    => $cm::NUMBER,
			'default' => 0,
			'min'     => 0,
			'max'     => 60,
		] );
		$this->add_control( 'columns', [
			'label'   => __( 'Slides per view', 'oikode-ct-elementor' ),
			'type'    => $cm::SELECT,
			'options' => [ '1' => '1', '2' => '2', '3' => '3', '4' => '4' ],
			'default' => '3',
		] );
		$this->add_control( 'limit', [
			'label'   => __( 'Count', 'oikode-ct-elementor' ),
			'type'    => $cm::NUMBER,
			'default' => 8,
		] );
		$this->end_controls_section();

		$this->add_filter_controls( true, false, true, true );
		$this->add_show_controls( [
			'time_range'    => __( 'Time range (“from – to”)', 'oikode-ct-elementor' ),
			'show_location' => __( 'Location', 'oikode-ct-elementor' ),
			'show_time'     => __( 'Time', 'oikode-ct-elementor' ),
			'show_calendar' => __( 'Calendar name', 'oikode-ct-elementor' ),
			'show_image'    => __( 'Image', 'oikode-ct-elementor' ),
			'show_info'     => __( 'Description', 'oikode-ct-elementor' ),
			'show_tags'     => __( 'Tags', 'oikode-ct-elementor' ),
		], [ 'show_map', 'show_location', 'show_time', 'show_image' ] );
		$this->add_design_controls();
	}

	protected function render(): void {
		$s = $this->get_settings_for_display();
		$this->echo_sc( 'okcts_events', array_merge( [
			'layout'            => 'carousel',
			'carousel_variant'  => (string) ( $s['carousel_variant'] ?? 'cards' ),
			'carousel_autoplay' => (int) ( $s['carousel_autoplay'] ?? 0 ),
			'columns'           => (string) ( $s['columns'] ?? '3' ),
			'limit'             => (int) ( $s['limit'] ?? 8 ),
		],
			$this->filter_atts( $s ),
			$this->show_atts( $s, [ 'show_map', 'time_range', 'show_location', 'show_time', 'show_calendar', 'show_image', 'show_info', 'show_tags' ] ),
			$this->design_atts( $s )
		) );
	}
}
