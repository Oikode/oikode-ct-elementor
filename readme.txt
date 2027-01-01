=== Oikode ChurchTools Suite – Elementor ===
Contributors: oikode
Tags: churchtools, elementor, events, calendar
Requires at least: 6.4
Requires PHP: 8.2
Stable tag: 1.2.0.0
License: GPLv3 or later

Elementor-Widgets für die Oikode ChurchTools Integration Suite – Termine, Kalender, Ablauf und Gruppen direkt in Elementor.

== Description ==

Acht Widgets in der Kategorie „Oikode ChurchTools" – Parität mit den Gutenberg-Blöcken:
Termine (Liste), Raster, Kalender, Termin, Karussell, Countdown, Ablauf und Gruppen.
Die Ausgabe entspricht den Blöcken und Shortcodes der Suite (gleiche Daten, gleiche Darstellung).

Benötigt: Elementor + Oikode ChurchTools Integration Suite (aktiv).

== Changelog ==

= 1.2.0.0 =
* Neu: 4 Beitrags-Widgets – „ChurchTools: Beitrags-Liste/-Raster/-Karussell" (Karten-Stile card/overlay/minimal, Filter-Leiste, Pagination) und „ChurchTools: Beitrag" (Einzel-Teaser). Erfordert oikode-ct-suite ≥ 1.3.0.0

= 1.1.0.0 =
* Neu: „Beschreibungs-Quelle" (info_source) in den Widgets Termine, Raster, Kalender, Termin und Countdown — steuert, ob die Bemerkung des Kalender-Termins und/oder die Beschreibung des verknuepften ChurchTools-Events angezeigt wird
* 4-stelliges Versionsschema

= 0.3.13 =
* i18n: POT aktualisiert, de_DE/_formal vervollständigt, en_US neu


= 0.3.10 =
* Uebersetzungen vervollstaendigt (Von/Bis-Datumsfilter, Plugin-Header, de_DE_formal)

= 0.3.9 =
* Neu: „Kategorie-Filter"-Schalter (show_filter) im Kalender-Widget und im Legacy-Widget bei Ansicht „Kalender" — aufklappbare Kalender-Chips ueber dem Kalender (Suite >= 0.14.0)

= 0.3.8 =
* Neu: „Zeitspanne (von – bis)"-Schalter in den Widgets Termine, Raster und Karussell sowie im Legacy-Widget (Shortcode konnte es bereits)
* Neu: Datums-Filter „Von"/„Bis" (DATE_TIME) in den Widgets Termine, Raster und Karussell — übergibt date_from/date_to an den Shortcode (Suite ≥ 0.13.4)
* Neu: „Tags"-Schalter (show_tags) in Raster, Karussell und Legacy-Widget — Event-Tags als Badges (Suite ≥ 0.13.3)

= 0.3.7 =
* Übersetzungen de_DE + de_DE_formal (po/mo + JED-JSONs)

= 0.3.6 =
* „Karte (OpenStreetMap)"-Schalter nur bei Event-Info Klick/Icon sichtbar (passend zu den Gutenberg-Blocks)

= 0.3.5 =
* Neu: Schalter „Karte (OpenStreetMap)“ in den Widgets Termine, Grid, Karussell und Kalender (Detail-Modal)

= 0.3.4 =
* Kategorie jetzt ganz oben im Widget-Panel (direkt nach Favoriten; Core promoted Custom Widget/Pro erst nach dem Hook über die Atomic-Kategorien)

= 0.3.3 =
* Widget-Kategorie „Oikode ChurchTools" erscheint jetzt weit oben im Widget-Panel (nach den Basis-Kategorien statt am Ende)

= 0.3.2 =
* Texte: „okcts_*-Shortcodes" aus Plugin-Beschreibung und readme entfernt (verständlichere Formulierung)

= 0.3.1 =
* Fix: ausgeschaltete Anzeige-Schalter (show_*, Monats-Trenner, globale Freigabeliste) hatten keine Wirkung – leerer Switcher-Wert wurde verworfen und der Shortcode-Default '1' galt weiter. Jetzt wird explizit '0' übergeben
* Fix: Ablauf-Widget zeigte einen Tags-Filter, den okcts_agenda nicht unterstützt – entfernt
* Legacy-Widget: show_* nur dort erzwingen, wo die Controls sichtbar sind

= 0.3.0 =
* Widget-Aufteilung wie Gutenberg: 8 einzelne Widgets (Termine, Raster, Kalender, Termin, Karussell, Countdown, Ablauf, Gruppen)
* Neu: Ablauf (okcts_agenda) und Gruppen (okcts_groups)
* Kalender-/Tags-/Termin-/Gruppen-Felder als SELECT2 aus der Public-API
* Altes Kombi-Widget bleibt als „ChurchTools: Termine (alt)" für Bestandsseiten registriert, ist aber im Panel versteckt

= 0.2.0 =
* Kalender/Tags/Termin als SELECT2 mit echten Daten (Suite-API ab 0.12.0)

= 0.1.0 =
* Erste Version: EventsWidget mit allen okcts_*-Ansichten

= 0.3.11 =
* Neu: Widgets „ChurchTools: Ablauf" und „ChurchTools: Gruppen" verschwinden aus dem Elementor-Panel, wenn das zugehörige Modul in der Suite deaktiviert ist (bestehende Widgets rendern weiter; benötigt Suite ≥ 0.15.2 für das Modul-Flag)
