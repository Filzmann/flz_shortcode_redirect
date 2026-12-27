# FLZ Shortcode Redirect

FLZ Shortcode Redirect leitet Aufrufe einer Seite per Shortcode auf eine
andere Seite weiter — zum Beispiel nach einem Umzug von Inhalten. Alle Screenshots in diesem Handbuch zeigen ausschließlich synthetische Demo-Daten.

## Für Anwenderinnen und Anwender

### Weiterleitung (Hauptansicht)

Ruft jemand die Seite mit dem Redirect-Shortcode auf, sieht er kurz einen
Hinweis und wird automatisch auf die Zielseite weitergeleitet. Optional
kann die Weiterleitung zeitlich befristet werden.

![Weiterleitungs-Hinweis mit synthetischen Demo-Daten](screenshots/weiterleitung.png)

## Für Administratorinnen und Administratoren

### Shortcode einrichten

Im Beitrags- oder Seiten-Editor tragen Sie den Shortcode
`[redirect post_id=<Ziel-ID> expires=<Unix-Zeitstempel>]` ein. `post_id`
ist die ID der Zielseite, `expires` optional der Zeitpunkt, bis zu dem die
Weiterleitung aktiv ist.

![Shortcode im Beitrags-Editor mit synthetischen Demo-Daten](screenshots/editor.png)
