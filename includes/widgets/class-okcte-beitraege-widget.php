<?php
/**
 * Widget „ChurchTools: Beiträge" → [okcts_beitraege].
 *
 * @package Oikode\CtElementor\Widgets
 */

namespace Oikode\CtElementor\Widgets;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

class BeitraegeWidget extends BaseWidget {

	public function get_name(): string {
		return 'okcts_beitraege';
	}

	public function get_title(): string {
		return __( 'ChurchTools: Posts', 'oikode-ct-elementor' );
	}

	public function get_icon(): string {
		return 'eicon-post-list';
	}

	public function get_keywords(): array {
		return [ 'churchtools', 'oikode', 'beitraege', 'berichte', 'posts' ];
	}

	protected static function module(): string {
		return 'posts';
	}

	protected function register_controls(): void {
		$cm = Controls_Manager::class;

		$this->start_controls_section( 'content_section', [
			'label' => __( 'Content', 'oikode-ct-elementor' ),
			'tab'   => $cm::TAB_CONTENT,
		] );
		$this->add_control( 'layout', [
			'label'   => __( 'Layout', 'oikode-ct-elementor' ),
			'type'    => $cm::SELECT,
			'options' => [
				'grid'     => __( 'Grid', 'oikode-ct-elementor' ),
				'list'     => __( 'List', 'oikode-ct-elementor' ),
				'carousel' => __( 'Carousel', 'oikode-ct-elementor' ),
			],
			'default' => 'grid',
		] );
		$this->add_control( 'columns', [
			'label'     => __( 'Columns', 'oikode-ct-elementor' ),
			'type'      => $cm::SELECT,
			'options'   => [ '1' => '1', '2' => '2', '3' => '3', '4' => '4' ],
			'default'   => '3',
			'condition' => [ 'layout!' => 'list' ],
		] );
		$this->add_control( 'carousel_autoplay', [
			'label'       => __( 'Autoplay interval (seconds, 0 = off)', 'oikode-ct-elementor' ),
			'type'        => $cm::NUMBER,
			'min'         => 0,
			'max'         => 60,
			'condition'   => [ 'layout' => 'carousel' ],
		] );
		$this->add_control( 'limit', [
			'label'       => __( 'Number of posts (0 = all)', 'oikode-ct-elementor' ),
			'type'        => $cm::NUMBER,
			'default'     => 6,
			'min'         => 0,
			'max'         => 100,
		] );
		$this->add_control( 'offset', [
			'label'   => __( 'Skip first posts (offset)', 'oikode-ct-elementor' ),
			'type'    => $cm::NUMBER,
			'default' => 0,
			'min'     => 0,
		] );
		$this->add_control( 'order', [
			'label'   => __( 'Sort', 'oikode-ct-elementor' ),
			'type'    => $cm::SELECT,
			'options' => [
				'newest' => __( 'Newest', 'oikode-ct-elementor' ),
				'oldest' => __( 'Oldest', 'oikode-ct-elementor' ),
			],
			'default' => 'newest',
		] );
		$this->end_controls_section();

		$this->start_controls_section( 'filter_section', [
			'label' => __( 'Filter', 'oikode-ct-elementor' ),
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

		$this->start_controls_section( 'display_section', [
			'label' => __( 'Display', 'oikode-ct-elementor' ),
			'tab'   => $cm::TAB_CONTENT,
		] );
		$this->add_control( 'show_image', [
			'label'        => __( 'Image', 'oikode-ct-elementor' ),
			'type'         => $cm::SWITCHER,
			'return_value' => '1',
			'default'      => '1',
		] );
		$this->add_control( 'image_ratio', [
			'label'     => __( 'Image ratio', 'oikode-ct-elementor' ),
			'type'      => $cm::SELECT,
			'options'   => [
				''     => __( 'Original', 'oikode-ct-elementor' ),
				'16x9' => '16:9',
				'4x3'  => '4:3',
				'1x1'  => '1:1',
			],
			'default'   => '',
			'condition' => [ 'show_image' => '1' ],
		] );
		$this->add_control( 'show_date', [
			'label'        => __( 'Date', 'oikode-ct-elementor' ),
			'type'         => $cm::SWITCHER,
			'return_value' => '1',
			'default'      => '1',
		] );
		$this->add_control( 'show_group', [
			'label'        => __( 'Group', 'oikode-ct-elementor' ),
			'type'         => $cm::SWITCHER,
			'return_value' => '1',
		] );
		$this->add_control( 'show_excerpt', [
			'label'        => __( 'Excerpt', 'oikode-ct-elementor' ),
			'type'         => $cm::SWITCHER,
			'return_value' => '1',
			'default'      => '1',
		] );
		$this->add_control( 'excerpt_words', [
			'label'     => __( 'Trim excerpt to (words, 0 = full)', 'oikode-ct-elementor' ),
			'type'      => $cm::NUMBER,
			'default'   => 25,
			'min'       => 0,
			'condition' => [ 'show_excerpt' => '1' ],
		] );
		$this->add_control( 'read_more', [
			'label'       => __( 'Read-more link text', 'oikode-ct-elementor' ),
			'type'        => $cm::TEXT,
			'placeholder' => __( 'Read more', 'oikode-ct-elementor' ),
		] );
		$this->add_control( 'pagination', [
			'label'        => __( 'Numbered pages', 'oikode-ct-elementor' ),
			'type'         => $cm::SWITCHER,
			'return_value' => '1',
			'condition'    => [ 'layout!' => 'carousel' ],
			'description'  => __( 'Shows a numbered page navigation below the list (requires a post limit).', 'oikode-ct-elementor' ),
		] );
		$this->add_control( 'show_archive_link', [
			'label'        => __( 'Link to archive below the list', 'oikode-ct-elementor' ),
			'type'         => $cm::SWITCHER,
			'return_value' => '1',
		] );
		$this->add_control( 'show_empty', [
			'label'        => __( 'Show notice when no posts', 'oikode-ct-elementor' ),
			'type'         => $cm::SWITCHER,
			'return_value' => '1',
			'default'      => '1',
		] );
		$this->add_control( 'empty_text', [
			'label'       => __( 'Empty-list notice text', 'oikode-ct-elementor' ),
			'type'        => $cm::TEXT,
			'condition'   => [ 'show_empty' => '1' ],
			'placeholder' => __( 'No posts found.', 'oikode-ct-elementor' ),
		] );
		$this->end_controls_section();

		$this->start_controls_section( 'design_section', [
			'label' => __( 'Design', 'oikode-ct-elementor' ),
			'tab'   => $cm::TAB_STYLE,
		] );
		$this->add_control( 'color_primary', [
			'label' => __( 'Accent color', 'oikode-ct-elementor' ),
			'type'  => $cm::COLOR,
		] );
		$this->add_control( 'badge_source', [
			'label'     => __( 'Date badge color', 'oikode-ct-elementor' ),
			'type'      => $cm::SELECT,
			'options'   => [
				'theme' => __( 'Theme color', 'oikode-ct-elementor' ),
				'group' => __( 'CT group color', 'oikode-ct-elementor' ),
			],
			'default'   => 'theme',
			'condition' => [ 'layout' => 'list', 'show_date' => '1' ],
		] );
		$this->add_control( 'radius', [
			'label' => __( 'Corner radius (px)', 'oikode-ct-elementor' ),
			'type'  => $cm::NUMBER,
			'min'   => 0,
			'max'   => 40,
		] );
		$this->add_control( 'gap', [
			'label' => __( 'Card gap (px)', 'oikode-ct-elementor' ),
			'type'  => $cm::NUMBER,
			'min'   => 0,
			'max'   => 80,
		] );
		$this->add_control( 'extra_class', [
			'label' => __( 'CSS class', 'oikode-ct-elementor' ),
			'type'  => $cm::TEXT,
		] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s = $this->get_settings_for_display();
		$atts = [
			'layout'            => in_array( (string) ( $s['layout'] ?? '' ), [ 'list', 'carousel' ], true ) ? $s['layout'] : 'grid',
			'columns'           => (string) ( $s['columns'] ?? '3' ),
			'carousel_autoplay' => (int) ( $s['carousel_autoplay'] ?? 0 ),
			'limit'             => (int) ( $s['limit'] ?? 6 ),
			'offset'            => (int) ( $s['offset'] ?? 0 ),
			'order'             => 'oldest' === (string) ( $s['order'] ?? '' ) ? 'oldest' : 'newest',
			'excerpt_words'     => (int) ( $s['excerpt_words'] ?? 25 ),
			'read_more'         => (string) ( $s['read_more'] ?? '' ),
			'empty_text'        => (string) ( $s['empty_text'] ?? '' ),
			'image_ratio'       => (string) ( $s['image_ratio'] ?? '' ),
			'color_primary'     => (string) ( $s['color_primary'] ?? '' ),
			'badge_source'      => 'group' === (string) ( $s['badge_source'] ?? '' ) ? 'group' : 'theme',
			'radius'            => (int) ( $s['radius'] ?? 0 ),
			'gap'               => (int) ( $s['gap'] ?? 0 ),
			'class'             => (string) ( $s['extra_class'] ?? '' ),
		];
		$group = $s['group'] ?? '';
		if ( is_array( $group ) ) {
			$group = implode( ',', $group );
		}
		if ( '' !== (string) $group ) {
			$atts['group'] = $group;
		}
		$this->echo_sc( 'okcts_beitraege', array_merge(
			$atts,
			$this->show_atts( $s, [ 'show_image', 'show_date', 'show_group', 'show_excerpt', 'show_empty' ] ),
			[
				'pagination'        => '1' === (string) ( $s['pagination'] ?? '' ) ? '1' : '0',
				'show_archive_link' => '1' === (string) ( $s['show_archive_link'] ?? '' ) ? '1' : '0',
			]
		) );
	}
}
