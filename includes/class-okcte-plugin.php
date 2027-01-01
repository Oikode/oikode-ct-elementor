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
		add_action( 'plugins_loaded', [ $this, 'load_textdomain' ] );
		add_action( 'elementor/elements/categories_registered', [ $this, 'register_category' ] );
		add_action( 'elementor/widgets/register', [ $this, 'register_widgets' ] );
		add_action( 'admin_notices', [ $this, 'maybe_dependency_notice' ] );
	}

	public function load_textdomain(): void {
		load_plugin_textdomain( 'oikode-ct-elementor', false, dirname( plugin_basename( OKCTE_FILE ) ) . '/languages' );
	}

	/**
	 * Gemeinsame Widget-Kategorie „oikode" (mit oikode-forms etc.).
	 * add_category() ist per Slug gekeyed → mehrfache Registrierung harmlos.
	 */
	public function register_category( $elements_manager ): void {
		$elements_manager->add_category( 'oikode', [
			'title' => 'oikode',
			'icon'  => 'fa fa-plug',
		] );
		$this->move_category_up( $elements_manager );
	}

	/**
	 * Kategorie im Widget-Panel möglichst weit oben einordnen (nach „Basic").
	 * Elements_Manager::$categories ist privat und add_category() hängt nur
	 * an – daher kleiner Reflection-Eingriff mit stillem Fallback.
	 */
	private function move_category_up( $elements_manager ): void {
		try {
			$prop = new \ReflectionProperty( $elements_manager, 'categories' );
			$prop->setAccessible( true );
			$cats = $prop->getValue( $elements_manager );
			if ( ! is_array( $cats ) || ! isset( $cats['oikode'] ) ) {
				return;
			}
			$ours = [ 'oikode' => $cats['oikode'] ];
			unset( $cats['oikode'] );
			// Direkt hinter Favoriten: init_categories() promoted custom-widgets
			// und pro-elements erst nach diesem Hook über die Atomic-Kategorien,
			// also rutschen wir mit Index 1 noch über sie.
			$cats = array_slice( $cats, 0, 1, true ) + $ours + array_slice( $cats, 1, null, true );
			$prop->setValue( $elements_manager, $cats );
		} catch ( \Throwable $e ) {
			// Reihenfolge bleibt wie sie ist – unkritisch.
		}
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
			Widgets\PostsListWidget::class,
			Widgets\PostsGridWidget::class,
			Widgets\PostsCarouselWidget::class,
			Widgets\PostWidget::class,
			Widgets\PresetWidget::class,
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
			esc_html__( 'This widget requires the “Oikode ChurchTools Integration Suite” plugin (oikode-ct-suite).', 'oikode-ct-elementor' )
		);
	}
}
