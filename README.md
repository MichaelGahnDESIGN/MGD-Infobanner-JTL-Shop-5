# MGD Infobanner für JTL-Shop 5

Ein Plugin von Michael Gahn DESIGN. Du brauchst JTL-Shop ab Version 5.8.

## Was ist das?

Eine **farbige Hinweis-Zeile** für deinen Shop: ein fetter Anfang, ein Text und auf Wunsch ein Knopf.

Beispiel: **Neues System:** Da können noch Fehler passieren. Ist dir etwas aufgefallen, sag uns kurz Bescheid. `[Support]`

![So sieht das Banner aus](docs/vorschau.png)

Du kannst einstellen:

- Text und fetten Anfang
- Knopf: Beschriftung und Link (ohne Beschriftung gibt es keinen Knopf)
- Hintergrundfarbe (auch als Verlauf), Schriftfarbe und Knopf-Farben, oder eine fertige Farbvorlage
- Anordnung: mittig, links, Text links und Knopf rechts, oder untereinander
- ob Besucher das Banner schließen dürfen

## Infotext bei Produkten und im Warenkorb

Aktiviere ein Banner und wähle unter **Position** den Platz vor oder nach dem Kaufbereich auf einer Artikelseite oder oberhalb oder unterhalb des Warenkorbinhalts. Du kannst Text, Gestaltung und Zeitfenster wie bei den übrigen Bannern einstellen. Für beide Seiten legst du zwei Banner an. Die Positionen sind auf die NOVA-Template-Elemente abgestimmt. Bei eigenen Templates muss ein passendes Shop-Element vorhanden sein.

## Neu in 1.3.4: Banner sichern

1. Öffne im Plugin den Reiter **Konfiguration**.
2. Auf **Exportieren** klicken. Du bekommst eine Datei.
3. Zum Zurückholen die Datei wählen und auf **Datei prüfen** klicken. Du siehst zuerst, was sich ändern würde, und klickst dann auf **Auswahl übernehmen**.

## Installieren

1. Lade die Datei `MGD_Infobanner-1.3.4.zip` herunter: https://github.com/MichaelGahnDESIGN/MGD-Infobanner-JTL-Shop-5/releases
2. Öffne im JTL-Backend **Plugins → Pluginverwaltung**.
3. Lade die ZIP-Datei im Bereich **Upload** hoch.
4. Klicke beim Plugin auf **Installieren**. Fertig.

## Weg 1: Banner auf allen Seiten

1. Öffne **Plugins → MGD Infobanner**, Tab **Banner**.
2. Klicke beim Banner auf **Bearbeiten** (beim ersten Mal auf **Banner hinzufügen**). Das Beispiel ist schon ausgefüllt: Ändere Text und Link.
3. Setze den Haken bei **Banner anzeigen**.
4. Wähle den Platz, zum Beispiel **Direkt über dem Footer**.
5. Klicke auf **Speichern** und sieh dir den Shop an.

Du kannst bis zu 25 Banner anlegen.

## Die Banner-Übersicht

- Jede Zeile zeigt eine kleine Vorschau, den Status, den Platz, die Seiten und den Zeitraum.
- **Bearbeiten** öffnet das Banner. Mit **Zurück zur Übersicht** kommst du wieder zurück.
- **Duplizieren** legt eine Kopie an. Die Kopie ist zuerst ausgeschaltet.
- **Löschen** fragt vorher nach.
- Oben kannst du **suchen** und nach Status oder Platz **filtern**.
- Mehrere auf einmal: Haken bei **Auswählen** setzen, dann unten **Einschalten**, **Ausschalten** oder **Ausgewählte löschen**.
- Die **Live-Vorschau** beim Bearbeiten zeigt jede Änderung sofort. Im Shop gilt sie erst nach **Speichern**.

Sitzt das Banner an der falschen Stelle (eigenes Template)? Unten auf der Seite kannst du eintragen, vor welches Element es soll.

## Auf welchen Seiten erscheint das Banner?

1. Links bei **Hier zeigen** hakst du an, was du willst. Mehrere Haken sind erlaubt: Startseite, Artikel-Seiten, Kategorie-Seiten, Inhaltsseiten, Kundenkonto, Warenkorb und Kasse.
2. Nur auf bestimmten Seiten? Hake **Alle Seiten** ab und schreibe die Adressen untereinander, zum Beispiel `/kontakt`.
3. Alles unter einem Ordner: Stern ans Ende, zum Beispiel `/sale/*`.
4. Bei **Hier nie zeigen** schließt du Seiten aus. Ausschließen gewinnt immer.

## Weg 2: Banner an einer bestimmten Stelle (OnPage Composer)

1. Öffne die gewünschte Seite im **OnPage Composer**.
2. Links findest du die Gruppe **MGD Tools** mit dem Portlet **MGD Infobanner**.
3. Zieh das Portlet auf die Seite.
4. Wähle ein gespeichertes Banner aus oder gib im Fenster eigene Texte und Farben ein.
5. Speichere und veröffentliche die Seite.

## Zeitraum: dauerhaft oder von bis

Du kannst mehrere Banner anlegen. Jedes hat seinen eigenen Zeitraum.

- **Beide Felder leer:** Das Banner bleibt dauerhaft.
- **Nur „ab“:** Es erscheint ab diesem Zeitpunkt.
- **Nur „bis“:** Es verschwindet nach diesem Zeitpunkt.
- Im Tab **Banner** gibt es je Banner die Felder **Zeigen ab** und **Zeigen bis**.
- Im OnPage Composer schreibst du das Datum in die gleichnamigen Felder, zum Beispiel `05.12.2026 10:00`.
- Die Uhrzeit ist die deines Shops.

Nutzt dein Shop einen Zwischenspeicher, der Seiten länger als einen Tag aufhebt, leere ihn, wenn ein neues Banner pünktlich erscheinen soll.

## Welche Links sind erlaubt?

| Das schreibst du | Beispiel |
|---|---|
| ganze Adresse | `https://www.dein-shop.de/kontakt` |
| Seite im eigenen Shop | `/kontakt` |
| E-Mail | `mailto:info@dein-shop.de` |
| Telefon | `tel:+49123456789` |

Alles andere wird aus Sicherheitsgründen nicht übernommen. Dann erscheint kein Knopf.

## Gut zu wissen

- Die Texte gelten für alle Sprachen deines Shops. Für Texte je Sprache nimm den OnPage Composer.
- Nach dem Speichern leert das Plugin den Shop-Zwischenspeicher für seine Seiten. Siehst du noch den alten Stand, leere den Cache im Backend und lade die Seite neu.

<!-- MGD-USAGE-SUPPORT:START -->
> [!CAUTION]
> **Nutzung auf eigene Gefahr**
>
> Die Nutzung dieses Projekts erfolgt auf eigene Verantwortung. Prüfe Funktionen, Anleitungen und Ergebnisse für deinen konkreten Einsatzzweck und sichere betroffene Daten vor Änderungen. Tests und Beispiele können nicht alle Systemumgebungen und Anwendungsfälle abdecken.

> [!TIP]
> **Support durch Michael Gahn DESIGN**
>
> Unterstützung bei Einrichtung, individuellen Anpassungen und Fehleranalyse erhältst du bei [Michael Gahn DESIGN](https://michael-gahn.de/kontakt/) oder per E-Mail an [Anfrage@Michael-Gahn.de](mailto:Anfrage@Michael-Gahn.de). Der Support kann kostenpflichtig sein; Umfang und Kosten werden vorab abgestimmt.
<!-- MGD-USAGE-SUPPORT:END -->

## Lizenz: kostenlos

MGD Infobanner kostet nichts. Du findest im Backend beim Plugin MGD Infobanner im Tab **Übersicht** eine **Free-Lizenz**:

1. Dort stehen deine Domain und deine Installations-ID.
2. Den **Free-Schlüssel** siehst du erst nach einem Klick auf **Anzeigen** oder **Kopieren**.
3. Steht da „Noch kein Schlüssel“? Dann schalte **Installation melden** ein. Der Schlüssel kommt bei der ersten Meldung.

Du brauchst den Schlüssel nur, wenn wir dir bei einer Frage helfen sollen. Gib ihn nicht öffentlich weiter.

## Aktualisieren

1. Öffne beim Plugin den Tab **Updates** und suche nach Updates.
2. Gibt es eine neue Version, wird die ZIP-Datei geprüft und bereitgestellt.
3. Spiel sie in der Pluginverwaltung ein. Es gibt keine stillen Updates.

## Datenschutz

Das Plugin meldet sich einmal bei theme.michael-gahn.de an und danach höchstens einmal am Tag.
Gesendet werden nur: Plugin-Name, Version, Shopsystem, die Domain deines Shops und eine zufällige Installations-ID.
Du kannst das jederzeit abschalten (Schalter „Installation melden“ im Tab Übersicht). Das Plugin funktioniert dann genauso weiter.

Schließt ein Besucher ein Banner, merkt sich das nur sein eigener Browser. Es wird kein Cookie gesetzt und nichts gesendet.

## Änderungen

Alle Änderungen stehen in [CHANGELOG.md](CHANGELOG.md). Mehr zur Update-Seite: [docs/HANDBUCH.md](docs/HANDBUCH.md).
