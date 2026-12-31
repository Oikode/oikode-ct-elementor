<?php
/**
 * BaseWidget: gemeinsame Basis aller okcts_*-Widgets.
 * Rendern ausschließlich über do_shortcode() (Public-API, KONZEPT §2a).
 *
 * @package Oikode\CtElementor\Widgets
 */

namespace Oikode\CtElementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

defined( 'ABSPATH' ) || exit;

abstract class BaseWidget extends Widget_Base {

	public function get_categories(): array {
		return [ 'oikode' ];
	}

	public function get_keywords(): array {
		return [ 'churchtools', 'oikode', 'termine' ];
	}

	/**
	 * Zugehöriges Suite-Modul ('' = keines). Deaktivierte Module verstecken
	 * das Widget im Panel – bestehende Instanzen rendern weiter.
	 */
	protected static function module(): string {
		return '';
	}

	public function show_in_panel() {
		$module = static::module();
		if ( '' === $module || ! function_exists( 'okcts_module_enabled' ) ) {
			return parent::show_in_panel();
		}
		return okcts_module_enabled( $module );
	}

	/* ---------------------------------------------------------------
	 * Optionsquellen: Public-API der Suite (KONZEPT §5), keine Internals.
	 * ------------------------------------------------------------- */

	protected static function calendar_options(): array {
		$out = [];
		if ( function_exists( 'okcts_get_calendars' ) ) {
			foreach ( okcts_get_calendars() as $c ) {
				$out[ $c['id'] ] = $c['name'];
			}
		}
		return $out;
	}

	protected static function tag_options(): array {
		$out = [];
		if ( function_exists( 'okcts_get_event_tags' ) ) {
			foreach ( okcts_get_event_tags() as $t ) {
				$out[ $t ] = $t;
			}
		}
		return $out;
	}

	protected static function event_options(): array {
		$out = [];
		if ( function_exists( 'okcts_get_upcoming_events' ) ) {
			foreach ( okcts_get_upcoming_events() as $e ) {
				$out[ (string) $e['id'] ] = $e['label'];
			}
		}
		return $out;
	}

	protected static function group_options(): array {
		$out = [];
		if ( function_exists( 'okcts_get_groups' ) ) {
			foreach ( okcts_get_groups() as $g ) {
				$out[ $g['id'] ] = $g['name'];
			}
		}
		return $out;
	}

	/** Beitrags-Gruppen (ct_gruppe-Term-Slugs) für den Beiträge-Filter. */
	protected static function post_group_options(): array {
		$out = [];
		if ( function_exists( 'okcts_get_post_groups' ) ) {
			foreach ( okcts_get_post_groups() as $g ) {
				$out[ $g['id'] ] = $g['name'];
			}
		}
		return $out;
	}

	/** Importierte Beiträge für den Einzel-Teaser-Picker. */
	protected static function post_options(): array {
		$out = [];
		if ( function_exists( 'okcts_get_posts' ) ) {
			foreach ( okcts_get_posts() as $p ) {
				$out[ (string) $p['id'] ] = $p['label'];
			}
		}
		return $out;
	}

	/* ---------------------------------------------------------------
	 * Gemeinsame Control-Blöcke.
	 * ------------------------------------------------------------- */

	/** Termin-Auswahl (SELECT2, „0" = automatisch). */
	protected function add_event_select( string $key, string $auto_label ): void {
		$cm = Controls_Manager::class;
		$this->add_control( $key, [
			'label'       => __( 'Event', 'oikode-ct-elementor' ),
			'type'        => $cm::SELECT2,
			'options'     => [ '0' => $auto_label ] + self::event_options(),
			'default'     => '0',
			'label_block' => true,
		] );
	}

	/** Filter-Sektion: Kalender/Tags (+ optional Archiv, Info-Modus, Zeitraum). */
	protected function add_filter_controls( bool $archive = false, bool $event_info = false, bool $with_tags = true, bool $date_range = false ): void {
		$cm = Controls_Manager::class;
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
		if ( $with_tags ) {
			$this->add_control( 'tags', [
				'label'       => __( 'Tags', 'oikode-ct-elementor' ),
				'type'        => $cm::SELECT2,
				'multiple'    => true,
				'options'     => self::tag_options(),
				'label_block' => true,
				'description' => __( 'Empty = all tags', 'oikode-ct-elementor' ),
			] );
		}
		if ( $archive ) {
			$this->add_control( 'archive', [
				'label'        => __( 'Archive mode', 'oikode-ct-elementor' ),
				'type'         => $cm::SWITCHER,
				'return_value' => '1',
				'description'  => __( 'Show past events', 'oikode-ct-elementor' ),
			] );
		}
		if ( $date_range ) {
			$this->add_control( 'date_from', [
				'label'       => __( 'From (date)', 'oikode-ct-elementor' ),
				'type'        => $cm::DATE_TIME,
				'label_block' => true,
				'description' => __( 'Optional – overrides the default window', 'oikode-ct-elementor' ),
			] );
			$this->add_control( 'date_to', [
				'label'       => __( 'To (date)', 'oikode-ct-elementor' ),
				'type'        => $cm::DATE_TIME,
				'label_block' => true,
				'description' => __( 'Optional – inclusive end of day', 'oikode-ct-elementor' ),
			] );
		}
		if ( $event_info ) {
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
				'default' => 'direct',
			] );
		}
		$this->end_controls_section();
	}

	/**
	 * Anzeige-Sektion: show_*-Schalter.
	 *
	 * @param array $flags key => label
	 * @param array $on    Keys, die standardmäßig an sind
	 */
	protected function add_show_controls( array $flags, array $on, array $conds = [], bool $info_source = false ): void {
		$cm = Controls_Manager::class;
		$this->start_controls_section( 'display_section', [
			'label' => __( 'Display', 'oikode-ct-elementor' ),
			'tab'   => $cm::TAB_CONTENT,
		] );
		foreach ( $flags as $key => $label ) {
			$ctl = [
				'label'        => $label,
				'type'         => $cm::SWITCHER,
				'return_value' => '1',
				'default'      => in_array( $key, $on, true ) ? '1' : '',
			];
			if ( isset( $conds[ $key ] ) ) {
				$ctl['condition'] = $conds[ $key ];
			}
			$this->add_control( $key, $ctl );
		}
		if ( $info_source ) {
			$this->add_info_source_control();
		}
		$this->end_controls_section();
	}

	/** Beschreibungs-Quelle (info_source) als Select — in offener Sektion aufrufen. */
	protected function add_info_source_control(): void {
		$cm = Controls_Manager::class;
		$this->add_control( 'info_source', [
			'label'       => __( 'Description source', 'oikode-ct-elementor' ),
			'type'        => $cm::SELECT,
			'options'     => [
				''            => __( 'Both (default)', 'oikode-ct-elementor' ),
				'appointment' => __( 'Appointment only', 'oikode-ct-elementor' ),
				'event'       => __( 'Event only', 'oikode-ct-elementor' ),
				'auto'        => __( 'Automatic (event, else appointment)', 'oikode-ct-elementor' ),
			],
			'default'     => '',
			'description' => __( 'Calendar appointment note or linked ChurchTools event description', 'oikode-ct-elementor' ),
		] );
	}

	/** Design-Sektion (TAB_STYLE): Farbmodus, Farben, Radius, Gap, Klasse. */
	protected function add_design_controls( bool $colors = true ): void {
		$cm = Controls_Manager::class;
		$this->start_controls_section( 'design_section', [
			'label' => __( 'Design', 'oikode-ct-elementor' ),
			'tab'   => $cm::TAB_STYLE,
		] );
		if ( $colors ) {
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
		}
		$this->add_control( 'extra_class', [
			'label' => __( 'CSS class', 'oikode-ct-elementor' ),
			'type'  => $cm::TEXT,
		] );
		$this->end_controls_section();
	}

	/* ---------------------------------------------------------------
	 * Render-Helpers.
	 * ------------------------------------------------------------- */

	/** Kalender/Tags (SELECT2-Arrays → kommagetrennt) + Archiv. */
	protected function filter_atts( array $s ): array {
		$atts = [];
		$cal  = $s['calendar'] ?? '';
		$tags = $s['tags'] ?? '';
		if ( is_array( $cal ) ) {
			$cal = implode( ',', $cal );
		}
		if ( is_array( $tags ) ) {
			$tags = implode( ',', $tags );
		}
		if ( '' !== (string) $cal ) {
			$atts['calendar'] = $cal;
		}
		if ( '' !== (string) $tags ) {
			$atts['tags'] = $tags;
		}
		if ( '1' === (string) ( $s['archive'] ?? '' ) ) {
			$atts['archive'] = '1';
		}
		foreach ( [ 'date_from', 'date_to' ] as $dk ) {
			if ( '' !== (string) ( $s[ $dk ] ?? '' ) ) {
				$atts[ $dk ] = (string) $s[ $dk ];
			}
		}
		return $atts;
	}

	/**
	 * show_*-Flags: immer '1'/'0' mitschreiben – ein ausgeschalteter
	 * Switcher ('') muss den Shortcode-Default '1' überschreiben.
	 */
	protected function show_atts( array $s, array $flags ): array {
		$atts = [];
		foreach ( $flags as $f ) {
			$atts[ $f ] = '1' === (string) ( $s[ $f ] ?? '' ) ? '1' : '0';
		}
		return $atts;
	}

	/** info_source-Attribut (nur valide Werte durchreichen; '' = Shortcode-Default). */
	protected function info_source_atts( array $s ): array {
		$v = strtolower( (string) ( $s['info_source'] ?? '' ) );
		return in_array( $v, [ 'appointment', 'event', 'both', 'auto' ], true ) ? [ 'info_source' => $v ] : [];
	}

	/** Design-Attribute (Farbmodus, Farben, Radius, Gap, Klasse). */
	protected function design_atts( array $s, bool $colors = true ): array {
		$atts = [];
		if ( $colors ) {
			if ( '' !== (string) ( $s['color_mode'] ?? '' ) ) {
				$atts['color_mode'] = $s['color_mode'];
			}
			if ( 'custom' === (string) ( $s['color_mode'] ?? '' ) ) {
				foreach ( [ 'color_primary', 'color_text', 'color_bg' ] as $k ) {
					if ( '' !== (string) ( $s[ $k ] ?? '' ) ) {
						$atts[ $k ] = $s[ $k ];
					}
				}
			}
			foreach ( [ 'radius', 'gap' ] as $k ) {
				$n = (int) ( $s[ $k ] ?? 0 );
				if ( $n > 0 ) {
					$atts[ $k ] = $n;
				}
			}
		}
		if ( '' !== (string) ( $s['extra_class'] ?? '' ) ) {
			$atts['class'] = $s['extra_class'];
		}
		return $atts;
	}

	/** Shortcode zusammensetzen und über die Public-API rendern. */
	protected function echo_sc( string $sc, array $atts ): void {
		$shortcode = '[' . $sc;
		foreach ( $atts as $k => $val ) {
			if ( '' === (string) $val ) {
				continue;
			}
			$shortcode .= ' ' . $k . '="' . esc_attr( (string) $val ) . '"';
		}
		$shortcode .= ']';

		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Shortcode-HTML
		echo do_shortcode( $shortcode );
	}
}
