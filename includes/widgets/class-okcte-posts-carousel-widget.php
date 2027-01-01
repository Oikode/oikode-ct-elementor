<?php
/**
 * Widget „ChurchTools: Beitrags-Karussell“ → [okcts_beitraege layout="carousel"].
 *
 * @package Oikode\CtElementor\Widgets
 */

namespace Oikode\CtElementor\Widgets;

defined( 'ABSPATH' ) || exit;

class PostsCarouselWidget extends PostsBase {

	public function get_name(): string {
		return 'okcts_posts_carousel';
	}

	public function get_title(): string {
		return __( 'ChurchTools: Posts carousel', 'oikode-ct-elementor' );
	}

	public function get_icon(): string {
		return 'eicon-slider-push';
	}

	protected function register_controls(): void {
		$this->add_post_content_controls( true, true );
		$this->add_post_design_controls();
	}

	protected function render(): void {
		$this->echo_sc( 'okcts_beitraege', $this->posts_atts( $this->get_settings_for_display(), 'carousel' ) );
	}
}
