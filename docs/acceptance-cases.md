# Automatisierte Prüffälle – flz_shortcode_redirect

Generiert aus `tests/acceptance/cases.php` (alleinige Quelle der Wahrheit).
Nicht manuell editieren; regenerieren mit `php scripts/acceptance/generate-docs.php`
aus dem Workspace `tagore-plugins`.

Automatisierte Ausführung in der lokalen DDEV-Instanz `tagore-local`:

```bash
cd ../tagore-local && bash ../tagore-plugins/scripts/check-acceptance --only flz_shortcode_redirect
```

Alle Fälle verwenden ausschließlich synthetische Daten und räumen ihre
Artefakte nach dem Lauf wieder auf.


## Lebenszyklus

| ID | Prüfschritte | Erwartetes Ergebnis | Manuelles Ergebnis |
|---|---|---|---|
| SR-01 | Plugin aktivieren, danach erneut aktivieren. | Beide Aktivierungen laufen fehlerfrei. | [ ] erfolgreich [ ] nicht erfolgreich [ ] nicht geprüft |

## Signierte Zuganglinks

| ID | Prüfschritte | Erwartetes Ergebnis | Manuelles Ergebnis |
|---|---|---|---|
| SR-02 | Signierte URL erzeugen; authorized-Prüfung mit gültiger, abgelaufener und manipulierter Signatur. | Nur die gültige Signatur wird akzeptiert; Manipulation und Ablauf werden abgelehnt. | [ ] erfolgreich [ ] nicht erfolgreich [ ] nicht geprüft |
| SR-03 | flzsr_target_is_allowed mit erlaubtem und externem Ziel prüfen. | Gleicher Host wird erlaubt; externer Host und leere URL werden abgelehnt. | [ ] erfolgreich [ ] nicht erfolgreich [ ] nicht geprüft |

## Shortcode

| ID | Prüfschritte | Erwartetes Ergebnis | Manuelles Ergebnis |
|---|---|---|---|
| SR-04 | Shortcode als nicht angemeldeter Nutzer mit erlaubtem und mit externem Ziel aufrufen. | Externes Ziel wird mit Fehlermeldung abgelehnt; fehlendes Ziel meldet „nicht konfiguriert“. | [ ] erfolgreich [ ] nicht erfolgreich [ ] nicht geprüft |
| SR-05 | Shortcode als Subscriber aufrufen. | Die Ausgabe ist leer (angemeldete Nutzer sehen die Seite regulär). | [ ] erfolgreich [ ] nicht erfolgreich [ ] nicht geprüft |
| SR-06 | Als nicht angemeldeter Nutzer (ohne gültige Signatur für die Seite) mit erlaubtem Ziel aufrufen. | wp_safe_redirect wird mit der Ziel-URL aufgerufen (im Runner als AccRedirect sichtbar). | [ ] erfolgreich [ ] nicht erfolgreich [ ] nicht geprüft |
| SR-07 | init auslösen und Block-Registry prüfen. | Der Shortcode-Block für [redirect] ist registriert. | [ ] erfolgreich [ ] nicht erfolgreich [ ] nicht geprüft |
