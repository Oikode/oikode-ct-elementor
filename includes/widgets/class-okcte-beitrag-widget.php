<?php
/**
 * Widget „ChurchTools: Beitrag" → [okcts_beitrag].
 * Einzelner Beitrag als große Teaser-Karte (Bild links, Text rechts).
 *
 * @package Oikode\CtElementor\Widgets
 */

namespace Oikode\CtElementor\Widgets;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

class BeitragWidget extends BaseWidget {

	public function get_name(): string {
		return 'okcts_beitrag';
	}

	public function get_title(): string {
		return __( 'ChurchTools: Post', 'oikode-ct-elementor' );
	}

	public function get_icon(): string {
		return 'eicon-post-content';
	}

	public function get_keywords(): array {
		return [ 'churchtools', 'oikode', 'beitrag', 'bericht', 'post' ];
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
		$this->add_control( 'id', [
			'label'       => __( 'Post', 'oikode-ct-elementor' ),
			'type'        => $cm::SELECT2,
			'options'     => [ '0' => __( 'Automatic (newest post)', 'oikode-ct-elementor' ) ] + self::post_options(),
			'default'     => '0',
			'label_block' => true,
		] );
		$this->add_control( 'group', [
			'label'       => __( 'Only from group (optional)', 'oikode-ct-elementor' ),
			'type'        => $cm::SELECT,
			'options'     => [ '' => __( 'All groups', 'oikode-ct-elementor' ) ] + self::post_group_options(),
			'default'     => '',
			'condition'   => [ 'id' => '0' ],
			'label_block' => true,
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
			'default'   => '16x9',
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
			'default'      => '1',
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
			'default'   => 55,
			'min'       => 0,
			'condition' => [ 'show_excerpt' => '1' ],
		] );
		$this->add_control( 'read_more', [
			'label'       => __( 'Read-more link text', 'oikode-ct-elementor' ),
			'type'        => $cm::TEXT,
			'placeholder' => __( 'Read more', 'oikode-ct-elementor' ),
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
		$this->add_control( 'radius', [
			'label' => __( 'Corner radius (px)', 'oikode-ct-elementor' ),
			'type'  => $cm::NUMBER,
			'min'   => 0,
			'max'   => 40,
		] );
		$this->add_control( 'extra_class', [
			'label' => __( 'CSS class', 'oikode-ct-elementor' ),
			'type'  => $cm::TEXT,
		] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s = $this->get_settings_for_display();
		$this->echo_sc( 'okcts_beitrag', array_merge(
			[
				'id'            => (int) ( $s['id'] ?? 0 ),
				'group'         => (string) ( $s['group'] ?? '' ),
				'image_ratio'   => (string) ( $s['image_ratio'] ?? '16x9' ),
				'excerpt_words' => (int) ( $s['excerpt_words'] ?? 55 ),
				'read_more'     => (string) ( $s['read_more'] ?? '' ),
				'color_primary' => (string) ( $s['color_primary'] ?? '' ),
				'radius'        => (int) ( $s['radius'] ?? 0 ),
				'class'         => (string) ( $s['extra_class'] ?? '' ),
			],
			$this->show_atts( $s, [ 'show_image', 'show_date', 'show_group', 'show_excerpt' ] )
		) );
	}
}
