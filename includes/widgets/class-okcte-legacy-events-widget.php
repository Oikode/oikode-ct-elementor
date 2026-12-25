<?php
/**
 * LegacyEventsWidget: kombiniertes Widget aller okcts_*-Ansichten (v0.1/v0.2).
 * Bleibt für bestehende Seiten registriert, ist aber im Panel versteckt –
 * Neuanlage über die getrennten Widgets (Termine, Raster, Kalender, …).
 *
 * @package Oikode\CtElementor\Widgets
 */

namespace Oikode\CtElementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

defined( 'ABSPATH' ) || exit;

class LegacyEventsWidget extends Widget_Base {

	public function get_name(): string {
		return 'okcts_events';
	}

	public function get_title(): string {
		return __( 'ChurchTools: Events (legacy)', 'oikode-ct-elementor' );
	}

	public function get_icon(): string {
		return 'eicon-calendar';
	}

	/** Im Panel versteckt – nur noch Bestandsschutz für alte Seiten. */
	public function show_in_panel() {
		return false;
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
			'label' => __( 'Content', 'oikode-ct-elementor' ),
			'tab'   => $cm::TAB_CONTENT,
		] );

		$this->add_control( 'view_type', [
			'label'   => __( 'View', 'oikode-ct-elementor' ),
			'type'    => $cm::SELECT,
			'options' => [
				'list'      => __( 'List', 'oikode-ct-elementor' ),
				'grid'      => __( 'Grid', 'oikode-ct-elementor' ),
				'calendar'  => __( 'Calendar', 'oikode-ct-elementor' ),
				'event'     => __( 'Single event', 'oikode-ct-elementor' ),
				'carousel'  => __( 'Carousel', 'oikode-ct-elementor' ),
				'countdown' => __( 'Countdown', 'oikode-ct-elementor' ),
			],
			'default' => 'list',
		] );

		$styles = [ 'modern' => 'Modern', 'compact' => 'Compact', 'minimal' => 'Minimal' ];
		$this->add_control( 'style', [
			'label'     => __( 'Style', 'oikode-ct-elementor' ),
			'type'      => $cm::SELECT,
			'options'   => $styles,
			'default'   => 'modern',
			'condition' => [ 'view_type' => 'list' ],
		] );
		$this->add_control( 'grid_style', [
			'label'     => __( 'Grid style', 'oikode-ct-elementor' ),
			'type'      => $cm::SELECT,
			'options'   => $styles,
			'default'   => 'modern',
			'condition' => [ 'view_type' => 'grid' ],
		] );
		$this->add_control( 'cal_view', [
			'label'     => __( 'Calendar view', 'oikode-ct-elementor' ),
			'type'      => $cm::SELECT,
			'options'   => [
				'month' => __( 'Month', 'oikode-ct-elementor' ),
				'week'  => __( 'Week', 'oikode-ct-elementor' ),
				'day'   => __( 'Day', 'oikode-ct-elementor' ),
			],
			'default'   => 'month',
			'condition' => [ 'view_type' => 'calendar' ],
		] );
		$this->add_control( 'show_filter', [
			'label'        => __( 'Category filter', 'oikode-ct-elementor' ),
			'type'         => $cm::SWITCHER,
			'return_value' => '1',
			'description'  => __( 'Collapsible calendar chips above the calendar', 'oikode-ct-elementor' ),
			'condition'    => [ 'view_type' => 'calendar' ],
		] );
		$this->add_control( 'carousel_variant', [
			'label'     => __( 'Carousel variant', 'oikode-ct-elementor' ),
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
			'label'     => __( 'Countdown style', 'oikode-ct-elementor' ),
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
			'label'     => __( 'Event style', 'oikode-ct-elementor' ),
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
			'label'       => __( 'Event', 'oikode-ct-elementor' ),
			'type'        => $cm::SELECT2,
			'options'     => [ '0' => __( 'Automatic (next event)', 'oikode-ct-elementor' ) ] + self::event_options(),
			'default'     => '0',
			'label_block' => true,
			'condition'   => [ 'view_type' => [ 'event', 'countdown' ] ],
		] );

		$this->add_control( 'limit', [
			'label'     => __( 'Count', 'oikode-ct-elementor' ),
			'type'      => $cm::NUMBER,
			'default'   => 5,
			'condition' => [ 'view_type!' => [ 'event', 'countdown' ] ],
		] );

		$this->add_control( 'columns', [
			'label'     => __( 'Columns / slides', 'oikode-ct-elementor' ),
			'type'      => $cm::SELECT,
			'options'   => [ '1' => '1', '2' => '2', '3' => '3', '4' => '4' ],
			'default'   => '3',
			'condition' => [ 'view_type' => [ 'grid', 'carousel' ] ],
		] );

		$this->add_control( 'carousel_autoplay', [
			'label'       => __( 'Autoplay (sec.)', 'oikode-ct-elementor' ),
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
			'label'       => __( 'Calendar', 'oikode-ct-elementor' ),
			'type'        => $cm::SELECT2,
			'multiple'    => true,
			'options'     => self::calendar_options(),
			'label_block' => true,
			'description' => __( 'Empty = all selected calendars', 'oikode-ct-elementor' ),
		] );
		$this->add_control( 'tags', [
			'label'       => __( 'Tags', 'oikode-ct-elementor' ),
			'type'        => $cm::SELECT2,
			'multiple'    => true,
			'options'     => self::tag_options(),
			'label_block' => true,
			'description' => __( 'Empty = all tags', 'oikode-ct-elementor' ),
		] );
		$this->add_control( 'archive', [
			'label'        => __( 'Archive mode', 'oikode-ct-elementor' ),
			'type'         => $cm::SWITCHER,
			'return_value' => '1',
			'description'  => __( 'Show past events', 'oikode-ct-elementor' ),
			'condition'    => [ 'view_type!' => [ 'calendar', 'event', 'countdown' ] ],
		] );
		foreach ( [ 'date_from' => __( 'From (date)', 'oikode-ct-elementor' ), 'date_to' => __( 'To (date)', 'oikode-ct-elementor' ) ] as $dk => $dl ) {
			$this->add_control( $dk, [
				'label'       => $dl,
				'type'        => $cm::DATE_TIME,
				'label_block' => true,
				'condition'   => [ 'view_type' => [ 'list', 'grid', 'carousel' ] ],
			] );
		}
		$this->add_control( 'event_info', [
			'label'   => __( 'Info mode', 'oikode-ct-elementor' ),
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
			'label' => __( 'Display', 'oikode-ct-elementor' ),
			'tab'   => $cm::TAB_CONTENT,
		] );

		foreach ( [
			'time_range'    => __( 'Time range (“from – to”)', 'oikode-ct-elementor' ),
			'show_location' => __( 'Location', 'oikode-ct-elementor' ),
			'show_time'     => __( 'Time', 'oikode-ct-elementor' ),
			'show_calendar' => __( 'Calendar name', 'oikode-ct-elementor' ),
			'show_services' => __( 'Services', 'oikode-ct-elementor' ),
			'show_image'    => __( 'Image', 'oikode-ct-elementor' ),
			'show_info'     => __( 'Description', 'oikode-ct-elementor' ),
			'show_tags'     => __( 'Tags', 'oikode-ct-elementor' ),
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
			'label'        => __( 'Month separator', 'oikode-ct-elementor' ),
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
			'label'   => __( 'Color mode', 'oikode-ct-elementor' ),
			'type'    => $cm::SELECT,
			'options' => [
				'calendar' => __( 'Calendar colors', 'oikode-ct-elementor' ),
				'theme'    => __( 'Theme', 'oikode-ct-elementor' ),
				'custom'   => __( 'Custom', 'oikode-ct-elementor' ),
			],
			'default' => 'theme',
		] );
		foreach ( [
			'color_primary' => __( 'Accent color', 'oikode-ct-elementor' ),
			'color_text'    => __( 'Text color', 'oikode-ct-elementor' ),
			'color_bg'      => __( 'Background', 'oikode-ct-elementor' ),
		] as $key => $label ) {
			$this->add_control( $key, [
				'label'     => $label,
				'type'      => $cm::COLOR,
				'condition' => [ 'color_mode' => 'custom' ],
			] );
		}
		$this->add_control( 'radius', [
			'label' => __( 'Corner radius (px)', 'oikode-ct-elementor' ),
			'type'  => $cm::NUMBER,
		] );
		$this->add_control( 'gap', [
			'label' => __( 'Gap (px)', 'oikode-ct-elementor' ),
			'type'  => $cm::NUMBER,
		] );
		$this->add_control( 'extra_class', [
			'label' => __( 'CSS class', 'oikode-ct-elementor' ),
			'type'  => $cm::TEXT,
		] );

		$this->end_controls_section();
	}

	/* ---------------------------------------------------------------
	 * Optionsquellen: Public-API der Suite (KONZEPT §5), keine Internals.
	 * ------------------------------------------------------------- */

	private static function calendar_options(): array {
		$out = [];
		if ( function_exists( 'okcts_get_calendars' ) ) {
			foreach ( okcts_get_calendars() as $c ) {
				$out[ $c['id'] ] = $c['name'];
			}
		}
		return $out;
	}

	private static function tag_options(): array {
		$out = [];
		if ( function_exists( 'okcts_get_event_tags' ) ) {
			foreach ( okcts_get_event_tags() as $t ) {
				$out[ $t ] = $t;
			}
		}
		return $out;
	}

	private static function event_options(): array {
		$out = [];
		if ( function_exists( 'okcts_get_upcoming_events' ) ) {
			foreach ( okcts_get_upcoming_events() as $e ) {
				$out[ (string) $e['id'] ] = $e['label'];
			}
		}
		return $out;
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
				$atts['show_filter'] = '1' === (string) ( $s['show_filter'] ?? '' ) ? '1' : '0';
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
				$atts['month_separator'] = '1' === (string) ( $s['month_separator'] ?? '1' ) ? '1' : '0';
				break;
		}

		if ( in_array( $v, [ 'list', 'grid', 'carousel' ], true ) ) {
			$put( 'limit', (int) ( $s['limit'] ?? 5 ) );
		}
		if ( '1' === (string) ( $s['archive'] ?? '' ) ) {
			$atts['archive'] = '1';
		}
		foreach ( [ 'date_from', 'date_to' ] as $dk ) {
			if ( '' !== (string) ( $s[ $dk ] ?? '' ) ) {
				$put( $dk, $s[ $dk ] );
			}
		}
		// SELECT2-Multiple liefert Arrays -> kommagetrennt wie im Shortcode.
		$put( 'calendar', is_array( $s['calendar'] ?? null ) ? implode( ',', $s['calendar'] ) : ( $s['calendar'] ?? '' ) );
		$put( 'tags', is_array( $s['tags'] ?? null ) ? implode( ',', $s['tags'] ) : ( $s['tags'] ?? '' ) );
		if ( in_array( $v, [ 'list', 'grid', 'calendar' ], true ) ) {
			$put( 'event_info', $s['event_info'] );
		}
		// show_* nur auswerten, wo die Controls sichtbar sind (in event/
		// countdown-Ansichten ausgeblendet -> dort Shortcode-Defaults lassen).
		if ( ! in_array( $v, [ 'event', 'countdown' ], true ) ) {
			foreach ( [ 'time_range', 'show_location', 'show_time', 'show_calendar', 'show_services', 'show_image', 'show_info', 'show_tags' ] as $flag ) {
				$atts[ $flag ] = '1' === (string) ( $s[ $flag ] ?? '' ) ? '1' : '0';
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
