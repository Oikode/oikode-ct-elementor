<?php
/**
 * Plugin: Bootstrap + Abhängigkeitsprüfung.
 *
 * @package Oikode\CtElementor
 */

namespace Oikode\CtElementor;

defined( 'ABSPATH' ) || exit;

final class Plugin {

	private static ?Plugin $instance = null;

	private function __construct() {}

	public static function instance(): Plugin {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	public function run(): void {
		add_action( 'elementor/elements/categories_registered', [ $this, 'register_category' ] );
		add_action( 'elementor/widgets/register', [ $this, 'register_widgets' ] );
		add_action( 'admin_notices', [ $this, 'maybe_dependency_notice' ] );
	}

	/**
	 * Eigene Widget-Kategorie „Oikode ChurchTools".
	 */
	public function register_category( $elements_manager ): void {
		$elements_manager->add_category( 'oikode-churchtools', [
			'title' => __( 'Oikode ChurchTools', 'oikode-ct-elementor' ),
			'icon'  => 'fa fa-plug',
		] );
	}

	/**
	 * Widgets registrieren — nur wenn die Suite aktiv ist.
	 * Ein Widget pro Ansicht (Parität mit den Gutenberg-Blöcken);
	 * LegacyEventsWidget bleibt für alte Seiten (versteckt) bestehen.
	 */
	public function register_widgets( $widgets_manager ): void {
		if ( ! self::suite_active() ) {
			return;
		}
		foreach ( [
			Widgets\EventsWidget::class,
			Widgets\GridWidget::class,
			Widgets\CalendarWidget::class,
			Widgets\EventWidget::class,
			Widgets\CarouselWidget::class,
			Widgets\CountdownWidget::class,
			Widgets\AgendaWidget::class,
			Widgets\GroupsWidget::class,
			Widgets\LegacyEventsWidget::class,
		] as $cls ) {
			$widgets_manager->register( new $cls() );
		}
	}

	/**
	 * Suite erkannt? Über die öffentliche Schnittstelle (Konstante),
	 * niemals über Internals (KONZEPT §2a).
	 */
	public static function suite_active(): bool {
		return defined( 'OKCTS_VERSION' ) || function_exists( 'okcts_suite_version' ) || shortcode_exists( 'okcts_events' );
	}

	public function maybe_dependency_notice(): void {
		if ( ! current_user_can( 'activate_plugins' ) || self::suite_active() ) {
			return;
		}
		printf(
			'<div class="notice notice-warning"><p><strong>%s</strong> %s</p></div>',
			esc_html__( 'Oikode ChurchTools Suite – Elementor:', 'oikode-ct-elementor' ),
			esc_html__( 'Das Widget benötigt das Plugin „Oikode ChurchTools Integration Suite" (oikode-ct-suite).', 'oikode-ct-elementor' )
		);
	}
}
