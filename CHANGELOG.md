# Changelog

Alle wesentlichen Änderungen an `flz_shortcode_redirect` werden in dieser
Datei dokumentiert. Ein Datum wird erst bei einer tatsächlichen
Veröffentlichung ergänzt.

## Unreleased

- Präfix-Rename (wordpress.org-Regel, Präfix >= 4 Zeichen): `flz_shortcode_redirect_*` -> `flzsr_*`, `FLZ_SHORTCODE_REDIRECT_*` -> `FLZSR_*`.
- Reproduzierbare PR-/Main-CI für PHP 8.1 und 8.5 ergänzt.
- Formale Lizenz- und Abnahmenachweise in den Delivery-Vertrag aufgenommen.
- PHP-No-Regression-Ratsche durch zusätzliche Sicherheits-, Logging- und
  Blocktests auf 99,06 Prozent angehoben.
- Reproduzierbaren Ein-Wurzel-ZIP-Bau mit Manifest, SHA-256 und CI-Prüfung
  ergänzt.

## 2.0.0

- Zeitlich begrenzte, seitenspezifische HMAC-Zugangslinks für Gäste eingeführt.
- Redirect-Ziele auf den WordPress-Vertrag für sichere Hosts und Protokolle
  begrenzt.
- Dauerhafte Klartext-Secrets verworfen und technisches Logging datensparsam
  auf den optionalen Shared-Vertrag umgestellt.
- Plugin Check: `error_log`-Fallback mit begründeten `phpcs:ignore` versehen
  (nur aktiv, wenn das Shared-Logging nicht geladen ist).
