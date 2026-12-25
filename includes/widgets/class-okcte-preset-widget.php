<?php
/**
 * Widget „ChurchTools: Preset" → [okcts_preset id="…"].
 * Rendert ein im Suite-Preset-Manager gespeichertes Attribut-Set
 * (zentrale Änderbarkeit: Preset bearbeiten wirkt auf alle Stellen).
 *
 * @package Oikode\CtElementor\Widgets
 */

namespace Oikode\CtElementor\Widgets;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

class PresetWidget extends BaseWidget {

	public function get_name(): string {
		return 'okcts_preset';
	}

	public function get_title(): string {
		return __( 'ChurchTools: Preset', 'oikode-ct-elementor' );
	}

	public function get_icon(): string {
		return 'eicon-star';
	}

	protected function register_controls(): void {
		$cm = Controls_Manager::class;

		$this->start_controls_section( 'content_section', [
			'label' => __( 'Preset', 'oikode-ct-elementor' ),
			'tab'   => $cm::TAB_CONTENT,
		] );
		$this->add_control( 'preset', [
			'label'       => __( 'Preset', 'oikode-ct-elementor' ),
			'type'        => $cm::SELECT,
			'options'     => self::preset_options(),
			'default'     => '',
			'label_block' => true,
			'description' => __( 'Manage presets under ChurchTools → Shortcodes → Presets.', 'oikode-ct-elementor' ),
		] );
		$this->end_controls_section();

		$this->add_design_controls( false );
	}

	protected static function preset_options(): array {
		$out = [ '' => __( '— Choose preset —', 'oikode-ct-elementor' ) ];
		if ( function_exists( 'okcts_get_presets' ) ) {
			foreach ( okcts_get_presets() as $p ) {
				$out[ (string) $p['id'] ] = (string) $p['name'];
			}
		}
		return $out;
	}

	protected function render(): void {
		$s = $this->get_settings_for_display();
		$this->echo_sc( 'okcts_preset', [
			'id'    => (string) ( $s['preset'] ?? '' ),
			'class' => (string) ( $s['extra_class'] ?? '' ),
		] );
	}
}
