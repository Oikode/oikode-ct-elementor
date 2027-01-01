<?php
/**
 * Widget „ChurchTools: Beitrags-Raster“ → [okcts_beitraege layout="grid"].
 *
 * @package Oikode\CtElementor\Widgets
 */

namespace Oikode\CtElementor\Widgets;

defined( 'ABSPATH' ) || exit;

class PostsGridWidget extends PostsBase {

	public function get_name(): string {
		return 'okcts_posts_grid';
	}

	public function get_title(): string {
		return __( 'ChurchTools: Posts grid', 'oikode-ct-elementor' );
	}

	public function get_icon(): string {
		return 'eicon-gallery-grid';
	}

	protected function register_controls(): void {
		$this->add_post_content_controls( true, false );
		$this->add_post_design_controls();
	}

	protected function render(): void {
		$this->echo_sc( 'okcts_beitraege', $this->posts_atts( $this->get_settings_for_display(), 'grid' ) );
	}
}
