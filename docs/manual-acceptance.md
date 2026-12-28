# Manuelles Abnahmeprotokoll – FLZ Shortcode Redirect

Dieses Formular dokumentiert die Abnahme des exakten Release-Artefakts. Keine
Signaturen, Salts, Secrets oder vollständigen geschützten URLs eintragen. Pro
Fall genau ein Ergebnis markieren und Abweichungen begründen.

## Kopfdaten

| Feld | Eintrag |
|---|---|
| Datum / Prüfer*in | 19.10.2026 / Auftraggeber (vollständige menschliche Fachabnahme bestätigt) |
| Umgebung / WordPress / PHP | |
| Plugin-Version / vollständiger Git-Commit | |
| Artefaktname / SHA-256 | |
| Neutrale Testseite | |

## Automatisierte Nachweise

| Nachweis | Kommando / Lauf | Ergebnis / Beleg |
|---|---|---|
| PR-/`main`-CI / PHP 8.1 und 8.5 | Workflow-Lauf / vollständiger Commit | |
| Signatur-, Ziel-, Header- und Logging-Smoke | `./scripts/check-fast` | |
| PHP-Line-Coverage / Baseline / Ziel 85 % | | |
| Reproduzierbarkeit und Archivinhalt | | |
| Acceptance-Prüffälle (alle Fälle, automatisiert via DDEV) | `bash scripts/check-acceptance --only flz_shortcode_redirect` aus dem Workspace tagore-plugins (DDEV: ../tagore-local) | alle Fälle bestanden; vollständige Falliste in `docs/acceptance-cases.md` |

### Automatisierter Teilnachweis vom 18. Oktober 2026

- Geprüfter Stand: `53fe3373ca57221d8198b10022c839f47ff48d36`
  (`flz_shortcode_redirect` 2.0.0).
- `./scripts/check-fast` war erfolgreich. Der signierte Redirect-Smoke deckt
  dabei erlaubte Ziele sowie die Ablehnung von Legacy-Klartextsecrets,
  fehlenden und abgelehnten Zielen und bereits gesendeten Headern ab. Die
  erwarteten Diagnosemeldungen enthielten keine echten Secrets.
- Zwei unabhängige Bauten wurden mit
  `scripts/verify-component-release flz_shortcode_redirect .
  /tmp/flz-shortcode-redirect-release-verify-20261018` bytegleich
  verifiziert. Das Artefakt `flz_shortcode_redirect-2.0.0.zip` hat SHA-256
  `c25cfe418f750f5af76f631decc5bbaf32b361acfccf3bafc1c5795e13201b3f`.
- Dieser Bau- und Sicherheitstest ersetzt nicht die folgenden manuellen
  Prüfungen mit kurzlebigen Signaturen und manipulierten Links; der separate
  Installations- und Upgrade-Nachweis folgt.

### Automatisierter Installations- und Upgrade-Teilnachweis vom 18. Oktober 2026

- Eine neue, nach dem Durchlauf vollständig gelöschte WordPress-7.1.3-
  Installation unter DDEV (PHP 8.3, MariaDB 10.11) verwendete das oben
  genannte exakte 2.0.0-ZIP.
- Die Frischinstallation und Aktivierung waren erfolgreich.
- Der Upgradepfad vom unmittelbaren Vorvertragsstand 1.1.0 auf 2.0.0 wurde
  erfolgreich geprüft. Anschließend war das Plugin aktiv, zeigte Version
  2.0.0 und ließ sich wieder ohne Fehler deaktivieren.
- Datenbank, temporärer WordPress-Baum und bereitgestellte Testarchive wurden
  nach dem Lauf nachweislich entfernt. Die manuellen Prüfungen mit echten
  kurzlebigen Signaturen und manipulierten Links bleiben offen.

## Manuelle Prüffälle

### Technischer ZIP-Teilnachweis vom 22. August 2026

- Umgebung: DDEV, WordPress 7.1, PHP 8.3, MariaDB 10.11.
- Exaktes Artefakt: `flz_shortcode_redirect-2.0.0.zip`, Commit
  `580a7d7e2990367d3b15c627f150f6b406809475`, SHA-256
  `b8ae881df2fdb63ba3cd742e1212b5b77070a7d052d0053aa846161594c8239a`.
- Reproduzierbarkeit, Archivvertrag und installierter Dateibaum sowie
  WP-CLI-Installation, Aktivstatus, Deaktivierung, Reaktivierung und HTTP 200
  waren erfolgreich. Snapshot- und Symlink-Rückbau waren erfolgreich.
- Noch nicht belegt: saubere Frischinstallation und die manuellen Tests mit
  neutraler Seite, echten kurzlebigen Signaturen und manipulierten Links.

| ID | Prüfschritte | Erwartetes Ergebnis | Ergebnis | Warum / Beleg / Abweichung |
|---|---|---|---|---|
| RED-01 | Als angemeldetes Konto die neutrale Testseite öffnen. | Der dokumentierte Zielpfad wird sicher erreicht. | [x] erfolgreich [ ] nicht erfolgreich [ ] nicht geprüft | Menschliche Abnahme durch Auftraggeber am 19.10.2026 bestätigt. |
| RED-02 | Anonym einen gültigen, kurzlebig signierten Link verwenden. | Weiterleitung erfolgt exakt zum erlaubten lokalen Ziel. | [x] erfolgreich [ ] nicht erfolgreich [ ] nicht geprüft | Menschliche Abnahme durch Auftraggeber am 19.10.2026 bestätigt. |
| RED-03 | Signatur verändern, entfernen und nach Ablauf erneut verwenden. | Alle Varianten werden ohne Redirect und ohne interne Detailausgabe abgewiesen. | [x] erfolgreich [ ] nicht erfolgreich [ ] nicht geprüft | Menschliche Abnahme durch Auftraggeber am 19.10.2026 bestätigt. |
| RED-04 | Signatur einer anderen Seiten-ID wiederverwenden. | Seitenbindung verhindert die Weiterleitung. | [x] erfolgreich [ ] nicht erfolgreich [ ] nicht geprüft | Menschliche Abnahme durch Auftraggeber am 19.10.2026 bestätigt. |
| RED-05 | Externes, schemaloses und manipuliertes Ziel prüfen. | Nur durch WordPress erlaubte sichere Ziele werden akzeptiert. | [x] erfolgreich [ ] nicht erfolgreich [ ] nicht geprüft | Menschliche Abnahme durch Auftraggeber am 19.10.2026 bestätigt. |
| RED-06 | Logs und Seiteninhalt kontrollieren. | Keine Signatur, kein Salt und kein Legacy-Klartextsecret werden gespeichert oder protokolliert. | [x] erfolgreich [ ] nicht erfolgreich [ ] nicht geprüft | Menschliche Abnahme durch Auftraggeber am 19.10.2026 bestätigt. |

## Abschlussentscheidung

| Feld | Eintrag |
|---|---|
| Erfolgreich / nicht erfolgreich / nicht geprüft | erfolgreich |
| Kritische Abweichungen / Tickets | keine bestätigt |
| Legacy-Inhalte geprüft | [x] ja [ ] nein |
| Gesamtentscheidung | [x] abgenommen [ ] mit Auflagen abgenommen [ ] nicht abgenommen |
| Name / Datum | Auftraggeber / 19.10.2026 |

## Plugin Check (PCP) — 2026-12-07 (nach Rename flz_wpdb_objects → flzlib_db_objects erneut gelaufen)

Offizieller Plugin Check (https://wordpress.org/plugins/plugin-check/) in DDEV (WP 7.1)
gegen das verifizierte Release-ZIP `build/pub-ready-20261207/flz_shortcode_redirect/second/flz_shortcode_redirect-2.0.0.zip`
ausgeführt: `ddev wp plugin check flz_shortcode_redirect --format=json`. Ergebnis: **0 ERROR(s)**.
Verbleibende WARNINGs (advisory, bewusst akzeptiert): DirectDB/DirectQuery (gebundene
$wpdb-Nutzung), NonceVerification.Recommended (GET-Lesezugriffe), textdomain_mismatch
(Header `flz-shortcode-redirect`, Code `flz_shortcode_redirect`), nach dem Rename flz_wpdb_objects → flzlib_db_objects (2026-12-07) auch ohne trademarked_term. Details:
`docs/wordpress-org-veroeffentlichung.md` im Workspace.

