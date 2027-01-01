<?php
/**
 * Widget „ChurchTools: Beitrag“ → [okcts_beitrag] (Einzel-Teaser).
 *
 * @package Oikode\CtElementor\Widgets
 */

namespace Oikode\CtElementor\Widgets;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

class PostWidget extends PostsBase {

	public function get_name(): string {
		return 'okcts_post';
	}

	public function get_title(): string {
		return __( 'ChurchTools: Post', 'oikode-ct-elementor' );
	}

	public function get_icon(): string {
		return 'eicon-post-content';
	}

	/** Beitrags-Auswahl (SELECT2, „0" = neuester). */
	protected static function post_options(): array {
		$out = [];
		if ( function_exists( 'okcts_get_posts' ) ) {
			foreach ( okcts_get_posts() as $p ) {
				$out[ (string) $p['id'] ] = $p['label'];
			}
		}
		return $out;
	}

	protected function register_controls(): void {
		$cm = Controls_Manager::class;

		$this->start_controls_section( 'content_section', [
			'label' => __( 'Content', 'oikode-ct-elementor' ),
			'tab'   => $cm::TAB_CONTENT,
		] );
		$this->add_control( 'id', [
			'label'       => __( 'Post', 'oikode-ct-elementor' ),
			'type'        => $cm::SELECT2,
			'options'     => [ '0' => __( 'Newest post', 'oikode-ct-elementor' ) ] + self::post_options(),
			'default'     => '0',
			'label_block' => true,
		] );
		$this->add_control( 'group', [
			'label'       => __( 'Groups', 'oikode-ct-elementor' ),
			'type'        => $cm::SELECT2,
			'multiple'    => true,
			'options'     => self::post_group_options(),
			'label_block' => true,
			'description' => __( 'Only applies with “Newest post”', 'oikode-ct-elementor' ),
		] );
		$this->end_controls_section();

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
			],
			'default' => 'card',
		] );
		$this->add_control( 'image_ratio', [
			'label'   => __( 'Image ratio', 'oikode-ct-elementor' ),
			'type'    => $cm::SELECT,
			'options' => [
				'16x9'     => '16:9',
				'4x3'      => '4:3',
				'1x1'      => '1:1',
				'original' => __( 'Original', 'oikode-ct-elementor' ),
			],
			'default' => 'original',
		] );
		foreach ( [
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
		$this->add_control( 'excerpt_words', [
			'label'     => __( 'Excerpt words', 'oikode-ct-elementor' ),
			'type'      => $cm::NUMBER,
			'default'   => 40,
			'condition' => [ 'show_excerpt' => '1' ],
		] );
		$this->add_control( 'title_tag', [
			'label'   => __( 'Title tag', 'oikode-ct-elementor' ),
			'type'    => $cm::SELECT,
			'options' => [ 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4' ],
			'default' => 'h2',
		] );
		$this->add_control( 'read_more', [
			'label'       => __( 'Read more', 'oikode-ct-elementor' ),
			'type'        => $cm::TEXT,
			'default'     => '1',
			'description' => __( '0 = off, 1 = default text, text = custom label', 'oikode-ct-elementor' ),
		] );
		$this->end_controls_section();

		$this->add_post_design_controls();
	}

	protected function render(): void {
		$s    = $this->get_settings_for_display();
		$atts = [
			'id'            => (int) ( $s['id'] ?? 0 ),
			'style'         => (string) ( $s['style'] ?? '' ),
			'image_ratio'   => (string) ( $s['image_ratio'] ?? '' ),
			'show_date'     => '1' === (string) ( $s['show_date'] ?? '' ) ? '1' : '0',
			'show_group'    => '1' === (string) ( $s['show_group'] ?? '' ) ? '1' : '0',
			'show_excerpt'  => '1' === (string) ( $s['show_excerpt'] ?? '' ) ? '1' : '0',
			'excerpt_words' => (int) ( $s['excerpt_words'] ?? 0 ),
			'title_tag'     => (string) ( $s['title_tag'] ?? '' ),
			'read_more'     => (string) ( $s['read_more'] ?? '' ),
		];
		$group = $s['group'] ?? '';
		if ( is_array( $group ) ) {
			$group = implode( ',', $group );
		}
		if ( '' !== (string) $group ) {
			$atts['group'] = $group;
		}
		$this->echo_sc( 'okcts_beitrag', $atts + $this->design_atts( $s ) );
	}
}
