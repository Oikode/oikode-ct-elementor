<?php
/**
 * Widget „ChurchTools: Gruppen" → [okcts_groups].
 *
 * @package Oikode\CtElementor\Widgets
 */

namespace Oikode\CtElementor\Widgets;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

class GroupsWidget extends BaseWidget {

	protected static function module(): string {
		return 'groups';
	}

	public function get_name(): string {
		return 'okcts_groups';
	}

	public function get_title(): string {
		return __( 'ChurchTools: Groups', 'oikode-ct-elementor' );
	}

	public function get_icon(): string {
		return 'eicon-person';
	}

	protected function register_controls(): void {
		$cm = Controls_Manager::class;

		$this->start_controls_section( 'content_section', [
			'label' => __( 'Content', 'oikode-ct-elementor' ),
			'tab'   => $cm::TAB_CONTENT,
		] );
		$this->add_control( 'ids', [
			'label'       => __( 'Groups', 'oikode-ct-elementor' ),
			'type'        => $cm::SELECT2,
			'multiple'    => true,
			'options'     => self::group_options(),
			'label_block' => true,
			'description' => __( 'Empty = all approved groups', 'oikode-ct-elementor' ),
		] );
		$this->add_control( 'layout', [
			'label'   => __( 'Layout', 'oikode-ct-elementor' ),
			'type'    => $cm::SELECT,
			'options' => [
				'grid' => __( 'Grid', 'oikode-ct-elementor' ),
				'list' => __( 'List', 'oikode-ct-elementor' ),
			],
			'default' => 'grid',
		] );
		$this->add_control( 'columns', [
			'label'     => __( 'Columns', 'oikode-ct-elementor' ),
			'type'      => $cm::SELECT,
			'options'   => [ '1' => '1', '2' => '2', '3' => '3', '4' => '4' ],
			'default'   => '3',
			'condition' => [ 'layout' => 'grid' ],
		] );
		$this->end_controls_section();

		$this->add_show_controls( [
			'show_image'   => __( 'Image', 'oikode-ct-elementor' ),
			'show_note'    => __( 'Description', 'oikode-ct-elementor' ),
			'show_meeting' => __( 'Meeting time/weekday', 'oikode-ct-elementor' ),
			'show_leaders' => __( 'Leaders/contact persons', 'oikode-ct-elementor' ),
		], [ 'show_image', 'show_note', 'show_meeting' ] );

		$this->start_controls_section( 'more_section', [
			'label' => __( 'More', 'oikode-ct-elementor' ),
			'tab'   => $cm::TAB_CONTENT,
		] );
		$this->add_control( 'note_chars', [
			'label'       => __( 'Trim description (chars)', 'oikode-ct-elementor' ),
			'type'        => $cm::NUMBER,
			'default'     => 160,
			'min'         => 0,
			'description' => __( '0 = full', 'oikode-ct-elementor' ),
		] );
		$this->end_controls_section();
		$this->add_design_controls( false );
	}

	protected function render(): void {
		$s = $this->get_settings_for_display();
		$ids = is_array( $s['ids'] ?? null ) ? implode( ',', $s['ids'] ) : (string) ( $s['ids'] ?? '' );
		$this->echo_sc( 'okcts_groups', array_merge( [
			'ids'        => $ids,
			'layout'     => (string) ( $s['layout'] ?? 'grid' ),
			'columns'    => (string) ( $s['columns'] ?? '3' ),
			'note_chars' => (int) ( $s['note_chars'] ?? 160 ),
		],
			$this->show_atts( $s, [ 'show_image', 'show_note', 'show_meeting', 'show_leaders' ] ),
			$this->design_atts( $s, false )
		) );
	}
}
