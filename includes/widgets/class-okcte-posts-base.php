<?php
/**
 * PostsBase: gemeinsame Basis der Beitrags-Widgets
 * (Liste/Raster/Karussell → [okcts_beitraege]).
 *
 * @package Oikode\CtElementor\Widgets
 */

namespace Oikode\CtElementor\Widgets;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

abstract class PostsBase extends BaseWidget {

	protected static function module(): string {
		return 'posts';
	}

	public function get_keywords(): array {
		return [ 'churchtools', 'oikode', 'beitraege', 'posts' ];
	}

	/** ct_gruppe-Slugs → Labels (Public-API). */
	protected static function post_group_options(): array {
		$out = [];
		if ( function_exists( 'okcts_get_post_groups' ) ) {
			foreach ( okcts_get_post_groups() as $g ) {
				$out[ $g['slug'] ] = $g['name'];
			}
		}
		return $out;
	}

	/**
	 * Content-Sektion: Überschrift, Sortierung, Anzahl, Offset,
	 * Pagination, Archiv-Link, Filter-Bar, Gruppenauswahl.
	 */
	protected function add_post_content_controls( bool $with_columns = false, bool $with_autoplay = false ): void {
		$cm = Controls_Manager::class;

		$this->start_controls_section( 'content_section', [
			'label' => __( 'Content', 'oikode-ct-elementor' ),
			'tab'   => $cm::TAB_CONTENT,
		] );
		$this->add_control( 'heading', [
			'label'       => __( 'Heading (optional)', 'oikode-ct-elementor' ),
			'type'        => $cm::TEXT,
			'label_block' => true,
		] );
		$this->add_control( 'order', [
			'label'   => __( 'Sorting', 'oikode-ct-elementor' ),
			'type'    => $cm::SELECT,
			'options' => [
				'newest' => __( 'Newest first', 'oikode-ct-elementor' ),
				'oldest' => __( 'Oldest first', 'oikode-ct-elementor' ),
			],
			'default' => 'newest',
		] );
		$this->add_control( 'limit', [
			'label'   => __( 'Number of posts', 'oikode-ct-elementor' ),
			'type'    => $cm::NUMBER,
			'default' => 6,
		] );
		$this->add_control( 'offset', [
			'label'       => __( 'Offset', 'oikode-ct-elementor' ),
			'type'        => $cm::NUMBER,
			'default'     => 0,
			'description' => __( 'Skip the first N posts', 'oikode-ct-elementor' ),
		] );
		$this->add_control( 'pagination', [
			'label'        => __( 'Numbered pagination', 'oikode-ct-elementor' ),
			'type'         => $cm::SWITCHER,
			'return_value' => '1',
		] );
		$this->add_control( 'show_archive_link', [
			'label'        => __( 'Archive link', 'oikode-ct-elementor' ),
			'type'         => $cm::SWITCHER,
			'return_value' => '1',
			'description'  => __( '„All posts →“ below the list', 'oikode-ct-elementor' ),
		] );
		if ( $with_autoplay ) {
			$this->add_control( 'carousel_autoplay', [
				'label'       => __( 'Autoplay (seconds)', 'oikode-ct-elementor' ),
				'type'        => $cm::NUMBER,
				'default'     => 0,
				'description' => __( '0 = off', 'oikode-ct-elementor' ),
			] );
		}
		$this->end_controls_section();

		// Gruppen-Filter (Inhalt).
		$this->start_controls_section( 'group_section', [
			'label' => __( 'Groups', 'oikode-ct-elementor' ),
			'tab'   => $cm::TAB_CONTENT,
		] );
		$this->add_control( 'group', [
			'label'       => __( 'Groups', 'oikode-ct-elementor' ),
			'type'        => $cm::SELECT2,
			'multiple'    => true,
			'options'     => self::post_group_options(),
			'label_block' => true,
			'description' => __( 'Empty = all groups', 'oikode-ct-elementor' ),
		] );
		$this->end_controls_section();

		// Filter-Bar über der Liste.
		$this->start_controls_section( 'filterbar_section', [
			'label' => __( 'Filter bar', 'oikode-ct-elementor' ),
			'tab'   => $cm::TAB_CONTENT,
		] );
		$this->add_control( 'filter_group', [
			'label'        => __( 'Group dropdown', 'oikode-ct-elementor' ),
			'type'         => $cm::SWITCHER,
			'return_value' => '1',
		] );
		$this->add_control( 'filter_search', [
			'label'        => __( 'Search field', 'oikode-ct-elementor' ),
			'type'         => $cm::SWITCHER,
			'return_value' => '1',
		] );
		$this->add_control( 'filter_sort', [
			'label'        => __( 'Sort dropdown', 'oikode-ct-elementor' ),
			'type'         => $cm::SWITCHER,
			'return_value' => '1',
		] );
		$this->end_controls_section();

		// Anzeige.
		$this->start_controls_section( 'display_section', [
			'label' => __( 'Display', 'oikode-ct-elementor' ),
			'tab'   => $cm::TAB_CONTENT,
		] );
		$this->add_control( 'style', [
			'label'   => __( 'Card style', 'oikode-ct-elementor' ),
			'type'    => $cm::SELECT,
			'options' => [
				'card'    => __( 'Card', 'oikode-ct-elementor' ),
				'overlay' => __( 'Overlay', 'oikode-ct-elementor' ),
				'minimal' => __( 'Minimal', 'oikode-ct-elementor' ),
			],
			'default' => 'card',
		] );
		if ( $with_columns ) {
			$this->add_control( 'columns', [
				'label'   => __( 'Columns', 'oikode-ct-elementor' ),
				'type'    => $cm::NUMBER,
				'min'     => 1,
				'max'     => 4,
				'default' => 3,
			] );
		}
		foreach ( [
			'show_image'   => __( 'Image', 'oikode-ct-elementor' ),
			'show_date'    => __( 'Date', 'oikode-ct-elementor' ),
			'show_group'   => __( 'Group', 'oikode-ct-elementor' ),
			'show_excerpt' => __( 'Excerpt', 'oikode-ct-elementor' ),
		] as $key => $label ) {
			$this->add_control( $key, [
				'label'        => $label,
				'type'         => $cm::SWITCHER,
				'return_value' => '1',
				'default'      => '1',
			] );
		}
		$this->add_control( 'image_ratio', [
			'label'     => __( 'Image ratio', 'oikode-ct-elementor' ),
			'type'      => $cm::SELECT,
			'options'   => [
				'16x9'     => '16:9',
				'4x3'      => '4:3',
				'1x1'      => '1:1',
				'original' => __( 'Original', 'oikode-ct-elementor' ),
			],
			'default'   => '16x9',
			'condition' => [ 'show_image' => '1' ],
		] );
		$this->add_control( 'excerpt_words', [
			'label'     => __( 'Excerpt words', 'oikode-ct-elementor' ),
			'type'      => $cm::NUMBER,
			'default'   => 25,
			'condition' => [ 'show_excerpt' => '1' ],
		] );
		$this->add_control( 'title_tag', [
			'label'   => __( 'Title tag', 'oikode-ct-elementor' ),
			'type'    => $cm::SELECT,
			'options' => [ 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4' ],
			'default' => 'h3',
		] );
		$this->add_control( 'read_more', [
			'label'       => __( 'Read more', 'oikode-ct-elementor' ),
			'type'        => $cm::TEXT,
			'default'     => '1',
			'description' => __( '0 = off, 1 = default text, text = custom label', 'oikode-ct-elementor' ),
		] );
		$this->end_controls_section();
	}

	/** Design-Sektion: Farbmodus theme|group|custom, Akzent, Radius, Gap, Klasse. */
	protected function add_post_design_controls(): void {
		$cm = Controls_Manager::class;
		$this->start_controls_section( 'design_section', [
			'label' => __( 'Design', 'oikode-ct-elementor' ),
			'tab'   => $cm::TAB_STYLE,
		] );
		$this->add_control( 'color_mode', [
			'label'   => __( 'Color mode', 'oikode-ct-elementor' ),
			'type'    => $cm::SELECT,
			'options' => [
				'theme'  => __( 'Theme', 'oikode-ct-elementor' ),
				'group'  => __( 'Group colors', 'oikode-ct-elementor' ),
				'custom' => __( 'Custom', 'oikode-ct-elementor' ),
			],
			'default' => 'theme',
		] );
		$this->add_control( 'color_primary', [
			'label'     => __( 'Accent color', 'oikode-ct-elementor' ),
			'type'      => $cm::COLOR,
			'condition' => [ 'color_mode' => 'custom' ],
		] );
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

	/** Widget-Settings → [okcts_beitraege]-Attribute. */
	protected function posts_atts( array $s, string $layout ): array {
		$atts = [ 'layout' => $layout ];

		$group = $s['group'] ?? '';
		if ( is_array( $group ) ) {
			$group = implode( ',', $group );
		}
		if ( '' !== (string) $group ) {
			$atts['group'] = $group;
		}
		if ( '' !== (string) ( $s['heading'] ?? '' ) ) {
			$atts['heading'] = $s['heading'];
		}
		if ( 'oldest' === (string) ( $s['order'] ?? '' ) ) {
			$atts['order'] = 'oldest';
		}
		if ( '' !== (string) ( $s['style'] ?? '' ) ) {
			$atts['style'] = $s['style'];
		}
		foreach ( [ 'limit', 'offset', 'columns', 'carousel_autoplay' ] as $k ) {
			if ( isset( $s[ $k ] ) && '' !== (string) $s[ $k ] && (int) $s[ $k ] > 0 ) {
				$atts[ $k ] = (int) $s[ $k ];
			}
		}
		foreach ( $this->show_flag_keys() as $f ) {
			$atts[ $f ] = '1' === (string) ( $s[ $f ] ?? '' ) ? '1' : '0';
		}
		if ( '' !== (string) ( $s['image_ratio'] ?? '' ) ) {
			$atts['image_ratio'] = $s['image_ratio'];
		}
		if ( isset( $s['excerpt_words'] ) && (int) $s['excerpt_words'] > 0 ) {
			$atts['excerpt_words'] = (int) $s['excerpt_words'];
		}
		if ( '' !== (string) ( $s['title_tag'] ?? '' ) ) {
			$atts['title_tag'] = $s['title_tag'];
		}
		if ( '' !== (string) ( $s['read_more'] ?? '' ) ) {
			$atts['read_more'] = $s['read_more'];
		}
		$filter = [];
		foreach ( [ 'filter_group' => 'group', 'filter_search' => 'search', 'filter_sort' => 'sort' ] as $k => $name ) {
			if ( '1' === (string) ( $s[ $k ] ?? '' ) ) {
				$filter[] = $name;
			}
		}
		if ( $filter ) {
			$atts['filter'] = implode( ',', $filter );
		}
		return $atts + $this->design_atts( $s );
	}

	/** show_*-Keys der Listen-Widgets. */
	private function show_flag_keys(): array {
		return [ 'show_image', 'show_date', 'show_group', 'show_excerpt', 'pagination', 'show_archive_link' ];
	}

	/** Design-Attribute wie BaseWidget::design_atts(), aber nur Akzentfarbe. */
	protected function design_atts( array $s, bool $colors = true ): array {
		$atts = [];
		if ( '' !== (string) ( $s['color_mode'] ?? '' ) ) {
			$atts['color_mode'] = $s['color_mode'];
		}
		if ( 'custom' === (string) ( $s['color_mode'] ?? '' )
			&& '' !== (string) ( $s['color_primary'] ?? '' ) ) {
			$atts['color_primary'] = $s['color_primary'];
		}
		foreach ( [ 'radius', 'gap' ] as $k ) {
			$n = (int) ( $s[ $k ] ?? 0 );
			if ( $n > 0 ) {
				$atts[ $k ] = $n;
			}
		}
		if ( '' !== (string) ( $s['extra_class'] ?? '' ) ) {
			$atts['class'] = $s['extra_class'];
		}
		return $atts;
	}
}
