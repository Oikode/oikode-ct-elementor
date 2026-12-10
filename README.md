# Oikode ChurchTools Suite – Elementor

Dünnes Elementor-Addon für die [Oikode ChurchTools Integration Suite](https://github.com/Oikode/oikode-ct-suite).

Rendert Termin-Ansichten ausschließlich über die öffentlichen `okcts_*`-Shortcodes (`do_shortcode`) – kein Zugriff auf Plugin-Internals. Abhängigkeiten: **Elementor** + **oikode-ct-suite** (aktiv).

## Widget „ChurchTools: Termine"

Kategorie: *Oikode ChurchTools* · Ein Widget, sechs Ansichten:

| Ansicht | Shortcode | Varianten |
|---|---|---|
| Liste | `okcts_events` | Modern / Compact / Minimal, Monats-Trenner |
| Raster | `okcts_grid` | Modern / Compact / Minimal, Spalten |
| Kalender | `okcts_calendar` | Monat / Woche / Tag |
| Einzeltermin | `okcts_event` | Card / Split / Minimal |
| Karussell | `okcts_events layout="carousel"` | Cards / Full / Peek / Minimal, Autoplay |
| Countdown | `okcts_countdown` | Hero / Card / Minimal / Ring / Banner / Split |

Dazu Filter (Kalender-IDs, Tags, Archiv-Modus, Info-Modus), Anzeige-Schalter (Ort, Uhrzeit, Kalendername, Dienste, Bild, Beschreibung) und Design (Farbmodus Kalender/Theme/Eigen, Radius, Abstand, CSS-Klasse).

Updates via GitHub-Updater (`Update URI` im Plugin-Header).
