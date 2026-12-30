# Datenschutz: MGD Infobanner (JTL-Shop 5)

**Entwurf, bitte anwaltlich prüfen lassen.** Grundlage ist nur der Programmcode. Was auf den Gegenstellen (Servern) passiert, wurde nicht geprüft.

## Kurz gesagt

- Besucher- und Kundendaten werden laut Code nicht an andere Stellen gesendet.
- Im Browser der Besucher kann gespeichert werden, dass ein Banner geschlossen wurde.
- Automatische Updates sind **ab Werk aus**. Erst wenn du sie einschaltest, meldet sich das Plugin bei theme.michael-gahn.de.

## Welche Daten werden gespeichert?

| Daten | Wo |
|---|---|
| Deine Banner-Einstellungen und Texte | Tabelle `xplugin_mgd_infobanner` in der Shop-Datenbank |
| Zufällige Installations-ID, Schlüssel, Zeitpunkt der letzten Meldung, Zwischenspeicher | Dateien im Ordner `templates_c` |
| Bilder für die Liste „Weitere Plugins“ | Ordner `mediafiles/mgd-kit-catalog` |

## Was passiert beim Deinstallieren?

- Der Eintrag auf der Plattform wird gelöscht (wenn sie erreichbar ist).
- Wählst du „Daten löschen“: Banner-Tabelle, Datenordner und Katalogbilder werden entfernt.
- Wählst du „Daten behalten“: die Daten bleiben im Shop.

## Was geht wohin?

Alle Verbindungen in dieser Tabelle startet der Server deines Shops. Die Gegenstelle sieht dabei technisch bedingt die IP-Adresse des Servers und eine Programmkennung.

| Zweck und Zeitpunkt | Ziel-Adresse | Gesendete Angaben |
|---|---|---|
| Automatische Updates, nur wenn du sie einschaltest: beim Einschalten, Installieren, Aktivieren, Aktualisieren, dann höchstens 1x am Tag in der Verwaltung | `https://theme.michael-gahn.de/api/v1/updates/mgd-infobanner.json` | Installations-ID, Shopsystem, Shop-Domain, Plugin-Version, später zusätzlich der vergebene Schlüssel |
| Abmelden: Schalter aus oder Deinstallation | `https://theme.michael-gahn.de/api/v1/installs` | Produktname, Installations-ID, Schlüssel |
| Klick auf „Jetzt prüfen“ (geht auch mit ausgeschaltetem Schalter) | `https://theme.michael-gahn.de/plugin-updates/mgd-infobanner.json` | keine Shopdaten |
| Update herunterladen, nur auf Klick | `https://theme.michael-gahn.de/download/paket/…`, ersatzweise `github.com` | keine Shopdaten |
| Liste „Weitere Plugins“ samt Bildern | `https://theme.michael-gahn.de/api/v1/recommendations/jtl5.json` | keine Shopdaten |
| Konto verbinden: Statusabfrage in der Übersicht, Verbinden und Trennen | `https://theme.michael-gahn.de/api/connect/…` | Produktname, Installations-ID, Schlüssel. Beim Verbinden ruft die Plattform zur Bestätigung deinen Shop auf. |

- Lizenzprüfung: in diesem Plugin ausgeschaltet.
- Eine Feedback-Funktion wurde im Code nicht gefunden.
- Schriften oder Skripte von fremden Netzwerken (CDN) wurden im Code nicht gefunden.

**Abschalten:** In der Verwaltung des Plugins den Schalter „Automatische Updates“ ausschalten.

## Cookies und Browser-Speicher

- Shop-Besucher: Eintrag im localStorage, dessen Name mit `mgdib-` beginnt. Er merkt nur, dass ein Banner geschlossen wurde. Cookies wurden im Plugin-Code nicht gefunden.
- Verwaltung: Im Browser merken sich die Plugin-Seiten die Hell/Dunkel-Wahl und zuletzt benutzte Farben.

## Textbaustein für die Datenschutzerklärung

> **Hinweisbanner**
> Verantwortlich ist [Name und Anschrift]. Wir zeigen in unserem Shop Hinweisbanner an (Erweiterung „MGD Infobanner“). Wenn Sie ein Banner schließen, merkt sich Ihr Browser dies in seinem lokalen Speicher, damit es nicht erneut erscheint. Dieser Eintrag wird nicht an uns oder an den Anbieter der Erweiterung übertragen. Sie können ihn in den Einstellungen Ihres Browsers löschen.

Für dein Verzeichnis der Verarbeitungen: die Verbindungen zu theme.michael-gahn.de eintragen. Rechtsgrundlage anwaltlich prüfen lassen.

## Nicht geprüft

- Speicherdauer, Protokolle und Empfänger auf theme.michael-gahn.de und github.com.
- Das Plugin enthält eine neuere Fassung des gemeinsamen Grundbausteins (1.26). Die Ziel-Adressen sind im Code belegt, die gesendeten Felder wurden an der Fassung 1.25 abgelesen und hier nicht einzeln nachgeprüft.
