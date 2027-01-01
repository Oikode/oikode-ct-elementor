<?php
/**
 * Widget „ChurchTools: Beitrags-Liste“ → [okcts_beitraege layout="list"].
 *
 * @package Oikode\CtElementor\Widgets
 */

namespace Oikode\CtElementor\Widgets;

defined( 'ABSPATH' ) || exit;

class PostsListWidget extends PostsBase {

	public function get_name(): string {
		return 'okcts_posts_list';
	}

	public function get_title(): string {
		return __( 'ChurchTools: Posts list', 'oikode-ct-elementor' );
	}

	public function get_icon(): string {
		return 'eicon-post-list';
	}

	protected function register_controls(): void {
		$this->add_post_content_controls( false, false );
		$this->add_post_design_controls();
	}

	protected function render(): void {
		$this->echo_sc( 'okcts_beitraege', $this->posts_atts( $this->get_settings_for_display(), 'list' ) );
	}
}
