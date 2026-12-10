<?php
/**
 * EventsWidget: Ein Elementor-Widget für alle okcts_*-Ansichten.
 * Rendert ausschließlich über do_shortcode() (Public-API, §2a).
 *
 * @package Oikode\CtElementor
 */

namespace Oikode\CtElementor;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

defined( 'ABSPATH' ) || exit;

class EventsWidget extends Widget_Base {

	public function get_name(): string {
		return 'okcts_events';
	}

	public function get_title(): string {
		return __( 'ChurchTools: Termine', 'oikode-ct-elementor' );
	}

	public function get_icon(): string {
		return 'eicon-calendar';
	}

	public function get_categories(): array {
		return [ 'oikode-churchtools' ];
	}

	public function get_keywords(): array {
		return [ 'churchtools', 'events', 'termine', 'kalender', 'oikode' ];
	}

	protected function register_controls(): void {
		$cm = Controls_Manager::class;

		// === Inhalt ===
		$this->start_controls_section( 'content_section', [
			'label' => __( 'Inhalt', 'oikode-ct-elementor' ),
			'tab'   => $cm::TAB_CONTENT,
		] );

		$this->add_control( 'view_type', [
			'label'   => __( 'Ansicht', 'oikode-ct-elementor' ),
			'type'    => $cm::SELECT,
			'options' => [
				'list'      => __( 'Liste', 'oikode-ct-elementor' ),
				'grid'      => __( 'Raster', 'oikode-ct-elementor' ),
				'calendar'  => __( 'Kalender', 'oikode-ct-elementor' ),
				'event'     => __( 'Einzeltermin', 'oikode-ct-elementor' ),
				'carousel'  => __( 'Karussell', 'oikode-ct-elementor' ),
				'countdown' => __( 'Countdown', 'oikode-ct-elementor' ),
			],
			'default' => 'list',
		] );

		$styles = [ 'modern' => 'Modern', 'compact' => 'Compact', 'minimal' => 'Minimal' ];
		$this->add_control( 'style', [
			'label'     => __( 'Stil', 'oikode-ct-elementor' ),
			'type'      => $cm::SELECT,
			'options'   => $styles,
			'default'   => 'modern',
			'condition' => [ 'view_type' => 'list' ],
		] );
		$this->add_control( 'grid_style', [
			'label'     => __( 'Raster-Stil', 'oikode-ct-elementor' ),
			'type'      => $cm::SELECT,
			'options'   => $styles,
			'default'   => 'modern',
			'condition' => [ 'view_type' => 'grid' ],
		] );
		$this->add_control( 'cal_view', [
			'label'     => __( 'Kalender-Ansicht', 'oikode-ct-elementor' ),
			'type'      => $cm::SELECT,
			'options'   => [
				'month' => __( 'Monat', 'oikode-ct-elementor' ),
				'week'  => __( 'Woche', 'oikode-ct-elementor' ),
				'day'   => __( 'Tag', 'oikode-ct-elementor' ),
			],
			'default'   => 'month',
			'condition' => [ 'view_type' => 'calendar' ],
		] );
		$this->add_control( 'carousel_variant', [
			'label'     => __( 'Karussell-Variante', 'oikode-ct-elementor' ),
			'type'      => $cm::SELECT,
			'options'   => [
				'cards'   => 'Cards',
				'full'    => 'Full',
				'peek'    => 'Peek',
				'minimal' => 'Minimal',
			],
			'default'   => 'cards',
			'condition' => [ 'view_type' => 'carousel' ],
		] );
		$this->add_control( 'cd_style', [
			'label'     => __( 'Countdown-Stil', 'oikode-ct-elementor' ),
			'type'      => $cm::SELECT,
			'options'   => [
				'hero'    => 'Hero',
				'card'    => 'Card',
				'minimal' => 'Minimal',
				'ring'    => 'Ring',
				'banner'  => 'Banner',
				'split'   => 'Split',
			],
			'default'   => 'hero',
			'condition' => [ 'view_type' => 'countdown' ],
		] );
		$this->add_control( 'event_style', [
			'label'     => __( 'Termin-Stil', 'oikode-ct-elementor' ),
			'type'      => $cm::SELECT,
			'options'   => [
				'card'    => 'Card',
				'split'   => 'Split',
				'minimal' => 'Minimal',
			],
			'default'   => 'card',
			'condition' => [ 'view_type' => 'event' ],
		] );

		$this->add_control( 'event_id', [
			'label'       => __( 'Termin-ID', 'oikode-ct-elementor' ),
			'type'        => $cm::NUMBER,
			'default'     => 0,
			'description' => __( '0 = nächster passender Termin', 'oikode-ct-elementor' ),
			'condition'   => [ 'view_type' => [ 'event', 'countdown' ] ],
		] );

		$this->add_control( 'limit', [
			'label'     => __( 'Anzahl', 'oikode-ct-elementor' ),
			'type'      => $cm::NUMBER,
			'default'   => 5,
			'condition' => [ 'view_type!' => [ 'event', 'countdown' ] ],
		] );

		$this->add_control( 'columns', [
			'label'     => __( 'Spalten / Slides', 'oikode-ct-elementor' ),
			'type'      => $cm::SELECT,
			'options'   => [ '1' => '1', '2' => '2', '3' => '3', '4' => '4' ],
			'default'   => '3',
			'condition' => [ 'view_type' => [ 'grid', 'carousel' ] ],
		] );

		$this->add_control( 'carousel_autoplay', [
			'label'       => __( 'Autoplay (Sek.)', 'oikode-ct-elementor' ),
			'type'        => $cm::NUMBER,
			'default'     => 0,
			'min'         => 0,
			'max'         => 60,
			'condition'   => [ 'view_type' => 'carousel' ],
		] );

		$this->end_controls_section();

		// === Filter ===
		$this->start_controls_section( 'filter_section', [
			'label' => __( 'Filter', 'oikode-ct-elementor' ),
			'tab'   => $cm::TAB_CONTENT,
		] );

		$this->add_control( 'calendar', [
			'label'       => __( 'Kalender-IDs', 'oikode-ct-elementor' ),
			'type'        => $cm::TEXT,
			'description' => __( 'Kommagetrennt, leer = alle ausgewählten', 'oikode-ct-elementor' ),
		] );
		$this->add_control( 'tags', [
			'label' => __( 'Tags', 'oikode-ct-elementor' ),
			'type'  => $cm::TEXT,
		] );
		$this->add_control( 'archive', [
			'label'        => __( 'Archiv-Modus', 'oikode-ct-elementor' ),
			'type'         => $cm::SWITCHER,
			'return_value' => '1',
			'description'  => __( 'Vergangene Termine anzeigen', 'oikode-ct-elementor' ),
			'condition'    => [ 'view_type!' => [ 'calendar', 'event', 'countdown' ] ],
		] );
		$this->add_control( 'event_info', [
			'label'   => __( 'Info-Modus', 'oikode-ct-elementor' ),
			'type'    => $cm::SELECT,
			'options' => [
				'direct'  => 'Direct',
				'icon'    => 'Icon',
				'tooltip' => 'Tooltip',
				'click'   => 'Click (Modal)',
				'none'    => 'None',
			],
			'default'   => 'direct',
			'condition' => [ 'view_type' => [ 'list', 'grid', 'calendar' ] ],
		] );

		$this->end_controls_section();

		// === Anzeige ===
		$this->start_controls_section( 'display_section', [
			'label' => __( 'Anzeige', 'oikode-ct-elementor' ),
			'tab'   => $cm::TAB_CONTENT,
		] );

		foreach ( [
			'show_location' => __( 'Ort', 'oikode-ct-elementor' ),
			'show_time'     => __( 'Uhrzeit', 'oikode-ct-elementor' ),
			'show_calendar' => __( 'Kalendername', 'oikode-ct-elementor' ),
			'show_services' => __( 'Dienste', 'oikode-ct-elementor' ),
			'show_image'    => __( 'Bild', 'oikode-ct-elementor' ),
			'show_info'     => __( 'Beschreibung', 'oikode-ct-elementor' ),
		] as $key => $label ) {
			$this->add_control( $key, [
				'label'        => $label,
				'type'         => $cm::SWITCHER,
				'return_value' => '1',
				'default'      => in_array( $key, [ 'show_services', 'show_image' ], true ) ? '' : '1',
				'condition'    => [ 'view_type!' => [ 'event', 'countdown' ] ],
			] );
		}

		$this->add_control( 'month_separator', [
			'label'        => __( 'Monats-Trenner', 'oikode-ct-elementor' ),
			'type'         => $cm::SWITCHER,
			'return_value' => '1',
			'default'      => '1',
			'condition'    => [ 'view_type' => 'list' ],
		] );

		$this->end_controls_section();

		// === Design ===
		$this->start_controls_section( 'design_section', [
			'label' => __( 'Design', 'oikode-ct-elementor' ),
			'tab'   => $cm::TAB_STYLE,
		] );

		$this->add_control( 'color_mode', [
			'label'   => __( 'Farbmodus', 'oikode-ct-elementor' ),
			'type'    => $cm::SELECT,
			'options' => [
				'calendar' => __( 'Kalenderfarben', 'oikode-ct-elementor' ),
				'theme'    => __( 'Theme', 'oikode-ct-elementor' ),
				'custom'   => __( 'Eigen', 'oikode-ct-elementor' ),
			],
			'default' => 'theme',
		] );
		foreach ( [
			'color_primary' => __( 'Akzentfarbe', 'oikode-ct-elementor' ),
			'color_text'    => __( 'Textfarbe', 'oikode-ct-elementor' ),
			'color_bg'      => __( 'Hintergrund', 'oikode-ct-elementor' ),
		] as $key => $label ) {
			$this->add_control( $key, [
				'label'     => $label,
				'type'      => $cm::COLOR,
				'condition' => [ 'color_mode' => 'custom' ],
			] );
		}
		$this->add_control( 'radius', [
			'label' => __( 'Eckenradius (px)', 'oikode-ct-elementor' ),
			'type'  => $cm::NUMBER,
		] );
		$this->add_control( 'gap', [
			'label' => __( 'Abstand (px)', 'oikode-ct-elementor' ),
			'type'  => $cm::NUMBER,
		] );
		$this->add_control( 'extra_class', [
			'label' => __( 'CSS-Klasse', 'oikode-ct-elementor' ),
			'type'  => $cm::TEXT,
		] );

		$this->end_controls_section();
	}

	/**
	 * Baut aus den Widget-Settings den okcts_*-Shortcode und rendert ihn.
	 */
	protected function render(): void {
		$s = $this->get_settings_for_display();
		$v = (string) ( $s['view_type'] ?? 'list' );

		$atts = [];
		$put  = function ( string $k, $v ) use ( &$atts ): void {
			if ( '' !== $v && null !== $v ) {
				$atts[ $k ] = $v;
			}
		};

		switch ( $v ) {
			case 'grid':
				$sc = 'okcts_grid';
				$put( 'grid_style', $s['grid_style'] );
				$put( 'columns', $s['columns'] );
				break;
			case 'calendar':
				$sc = 'okcts_calendar';
				$put( 'view', $s['cal_view'] );
				break;
			case 'event':
				$sc = 'okcts_event';
				$put( 'id', (int) ( $s['event_id'] ?? 0 ) );
				$put( 'style', $s['event_style'] );
				break;
			case 'countdown':
				$sc = 'okcts_countdown';
				$put( 'id', (int) ( $s['event_id'] ?? 0 ) );
				$put( 'style', $s['cd_style'] );
				break;
			case 'carousel':
				$sc = 'okcts_events';
				$atts['layout'] = 'carousel';
				$put( 'carousel_variant', $s['carousel_variant'] );
				$put( 'carousel_autoplay', (int) ( $s['carousel_autoplay'] ?? 0 ) );
				$put( 'columns', $s['columns'] );
				break;
			case 'list':
			default:
				$sc = 'okcts_events';
				$put( 'style', $s['style'] );
				$put( 'month_separator', $s['month_separator'] );
				break;
		}

		if ( in_array( $v, [ 'list', 'grid', 'carousel' ], true ) ) {
			$put( 'limit', (int) ( $s['limit'] ?? 5 ) );
		}
		if ( '1' === (string) ( $s['archive'] ?? '' ) ) {
			$atts['archive'] = '1';
		}
		$put( 'calendar', $s['calendar'] );
		$put( 'tags', $s['tags'] );
		if ( in_array( $v, [ 'list', 'grid', 'calendar' ], true ) ) {
			$put( 'event_info', $s['event_info'] );
		}
		foreach ( [ 'show_location', 'show_time', 'show_calendar', 'show_services', 'show_image', 'show_info' ] as $flag ) {
			if ( isset( $s[ $flag ] ) && '' !== $s[ $flag ] ) {
				$atts[ $flag ] = '1' === (string) $s[ $flag ] ? '1' : '0';
			}
		}
		$put( 'color_mode', $s['color_mode'] );
		if ( 'custom' === (string) ( $s['color_mode'] ?? '' ) ) {
			$put( 'color_primary', $s['color_primary'] );
			$put( 'color_text', $s['color_text'] );
			$put( 'color_bg', $s['color_bg'] );
		}
		$put( 'radius', (int) ( $s['radius'] ?? 0 ) ?: '' );
		$put( 'gap', (int) ( $s['gap'] ?? 0 ) ?: '' );
		$put( 'class', $s['extra_class'] );

		$shortcode = '[' . $sc;
		foreach ( $atts as $k => $val ) {
			$shortcode .= ' ' . $k . '="' . esc_attr( (string) $val ) . '"';
		}
		$shortcode .= ']';

		// Public-API: do_shortcode, niemals Internals (KONZEPT §2a).
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Shortcode-HTML
		echo do_shortcode( $shortcode );
	}
}
