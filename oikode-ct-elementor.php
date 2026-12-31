<?php
/**
 * Plugin Name:       Oikode ChurchTools Suite – Elementor
 * Description:       Elementor-Widgets für die Oikode ChurchTools Integration Suite – Termine, Kalender, Ablauf und Gruppen direkt in Elementor.
 * Version:           1.1.0.0
 * Requires at least: 6.4
 * Requires PHP:      8.2
 * Requires Plugins:  elementor, oikode-ct-suite
 * Author:            Oikode
 * License:           GPL-3.0-or-later
 * Text Domain:       oikode-ct-elementor
 * Domain Path:       /languages
 * Update URI:        https://github.com/Oikode/oikode-ct-elementor
 *
 * Code wurde mit Hilfe von Künstlicher Intelligenz (KI) erstellt.
 *
 * @package Oikode\CtElementor
 */

defined( 'ABSPATH' ) || exit;

define( 'OKCTE_VERSION', '1.1.0.0' );
define( 'OKCTE_FILE', __FILE__ );
define( 'OKCTE_DIR', plugin_dir_path( __FILE__ ) );
define( 'OKCTE_URL', plugin_dir_url( __FILE__ ) );

require_once OKCTE_DIR . 'includes/autoload.php';

Oikode\CtElementor\Plugin::instance()->run();
