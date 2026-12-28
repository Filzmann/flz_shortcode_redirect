<?php
/**
 * Acceptance-Prüffälle für flz_shortcode_redirect.
 *
 * Alleinige Quelle der Wahrheit für:
 *  - die automatisierte DDEV-Prüfung (scripts/check-acceptance, Workspace tagore-plugins)
 *  - die generierte Doku docs/acceptance-cases.md (scripts/acceptance/generate-docs.php)
 *
 * Die 'pruefung'-Closures laufen innerhalb von WordPress (lokale DDEV-Instanz)
 * und werfen bei Fehlschlag eine Exception. Sie verwenden ausschließlich
 * synthetische Daten und registrieren ihren Aufräumbedarf über acc_cleanup().
 */

defined('ABSPATH') || exit;

return array(

	// ---------------------------------------------------------------- Lebenszyklus

	array(
		'id' => 'SR-01',
		'bereich' => 'Lebenszyklus',
		'titel' => 'Aktivierung ist idempotent',
		'schritte' => 'Plugin aktivieren, danach erneut aktivieren.',
		'erwartung' => 'Beide Aktivierungen laufen fehlerfrei.',
		'pruefung' => static function (): void {
			activate_plugin('flz_shortcode_redirect/flz_shortcode_redirect.php');
			activate_plugin('flz_shortcode_redirect/flz_shortcode_redirect.php');
			acc_assert(shortcode_exists('redirect'), 'Shortcode [redirect] ist nicht registriert.');
		},
	),

	// ---------------------------------------------------------------- Signatur

	array(
		'id' => 'SR-02',
		'bereich' => 'Signierte Zuganglinks',
		'titel' => 'Signierte URL wird nur mit gültiger, nicht abgelaufener Signatur akzeptiert',
		'schritte' => 'Signierte URL erzeugen; authorized-Prüfung mit gültiger, abgelaufener und manipulierter Signatur.',
		'erwartung' => 'Nur die gültige Signatur wird akzeptiert; Manipulation und Ablauf werden abgelehnt.',
		'pruefung' => static function (): void {
			$now = time();
			$url = flzsr_create_signed_url('https://example.test/seite', 42, 900, $now);
			parse_str((string) parse_url($url, PHP_URL_QUERY), $query);
			acc_assert(isset($query['flz_redirect_expires'], $query['flz_redirect_signature']), 'Signatur-Parameter fehlen in der URL.');

			$_GET = array('flz_redirect_expires' => (string) $query['flz_redirect_expires'], 'flz_redirect_signature' => (string) $query['flz_redirect_signature']);
			acc_assert(flzsr_request_is_authorized(42, $now) === true, 'Gültige Signatur wurde abgelehnt.');
			acc_assert(flzsr_request_is_authorized(43, $now) === false, 'Signatur wurde für eine andere Seite akzeptiert.');

			$_GET['flz_redirect_signature'] = str_repeat('a', 64);
			acc_assert(flzsr_request_is_authorized(42, $now) === false, 'Manipulierte Signatur wurde akzeptiert.');

			$_GET['flz_redirect_expires'] = (string) ($now - 10);
			$_GET['flz_redirect_signature'] = flzsr_signature(42, $now - 10);
			acc_assert(flzsr_request_is_authorized(42, $now) === false, 'Abgelaufene Signatur wurde akzeptiert.');
		},
	),
	array(
		'id' => 'SR-03',
		'bereich' => 'Signierte Zuganglinks',
		'titel' => 'Ziel-Allowlist erlaubt nur WordPress-konforme Ziele',
		'schritte' => 'flzsr_target_is_allowed mit erlaubtem und externem Ziel prüfen.',
		'erwartung' => 'Gleicher Host wird erlaubt; externer Host und leere URL werden abgelehnt.',
		'pruefung' => static function (): void {
			$home = home_url('/ziel');
			acc_assert(flzsr_target_is_allowed($home) === true, 'Eigener Host wurde abgelehnt.');
			acc_assert(flzsr_target_is_allowed('https://evil.example.org/') === false, 'Externer Host wurde erlaubt.');
			acc_assert(flzsr_target_is_allowed('') === false, 'Leere URL wurde erlaubt.');
			acc_assert(flzsr_target_is_allowed('javascript:alert(1)') === false, 'Javascript-URL wurde erlaubt.');
		},
	),

	// ---------------------------------------------------------------- Shortcode

	array(
		'id' => 'SR-04',
		'bereich' => 'Shortcode',
		'titel' => '[redirect] ohne Login und ohne gültige Signatur konfiguriert das Ziel nicht frei',
		'schritte' => 'Shortcode als nicht angemeldeter Nutzer mit erlaubtem und mit externem Ziel aufrufen.',
		'erwartung' => 'Externes Ziel wird mit Fehlermeldung abgelehnt; fehlendes Ziel meldet „nicht konfiguriert“.',
		'pruefung' => static function (): void {
			acc_set_user(0);
			$out_extern = do_shortcode('[redirect redirect="https://evil.example.org/"]');
			acc_assert(str_contains($out_extern, 'konnte nicht ausgeführt werden'), 'Externes Ziel wurde nicht abgelehnt.');
			$out_empty = do_shortcode('[redirect redirect=""]');
			acc_assert(str_contains($out_empty, 'nicht konfiguriert'), 'Fehlende Ziel-URL wurde nicht gemeldet.');
		},
	),
	array(
		'id' => 'SR-05',
		'bereich' => 'Shortcode',
		'titel' => '[redirect] liefert für angemeldete Nutzer keine Weiterleitung',
		'schritte' => 'Shortcode als Subscriber aufrufen.',
		'erwartung' => 'Die Ausgabe ist leer (angemeldete Nutzer sehen die Seite regulär).',
		'pruefung' => static function (): void {
			acc_set_user(acc_subscriber_user_id());
			$out = do_shortcode('[redirect redirect="' . home_url('/ziel') . '"]');
			acc_assert(trim((string) $out) === '', 'Angemeldeter Nutzer erhielt eine Redirect-Ausgabe.');
		},
	),
	array(
		'id' => 'SR-06',
		'bereich' => 'Shortcode',
		'titel' => '[redirect] leitet nicht angemeldete Nutzer ohne gültige Seiten-Signatur zum erlaubten Ziel weiter',
		'schritte' => 'Als nicht angemeldeter Nutzer (ohne gültige Signatur für die Seite) mit erlaubtem Ziel aufrufen.',
		'erwartung' => 'wp_safe_redirect wird mit der Ziel-URL aufgerufen (im Runner als AccRedirect sichtbar).',
		'pruefung' => static function (): void {
			acc_set_user(0);
			$GLOBALS['acc_redirected_to'] = null;
			$caught = null;
			try {
				do_shortcode('[redirect redirect="' . home_url('/ziel') . '"]');
			} catch (AccRedirect $e) {
				$caught = $e;
			}
			acc_assert($caught instanceof AccRedirect, 'Kein Redirect zum erlaubten Ziel.');
			acc_assert(($GLOBALS['acc_redirected_to'] ?? '') === home_url('/ziel'), 'Redirect-Ziel weicht ab.');
		},
	),
	array(
		'id' => 'SR-07',
		'bereich' => 'Shortcode',
		'titel' => 'Gutenberg-Block ist registriert',
		'schritte' => 'init auslösen und Block-Registry prüfen.',
		'erwartung' => 'Der Shortcode-Block für [redirect] ist registriert.',
		'pruefung' => static function (): void {
			flzsr_register_block();
			$registry = WP_Block_Type_Registry::get_instance();
			$found = $registry->get_all_registered();
			$names = array_keys($found);
			$hit = false;
			foreach ($names as $name) {
				if (str_contains((string) $name, 'redirect')) { $hit = true; break; }
			}
			acc_assert($hit, 'Kein Redirect-Block registriert: ' . implode(',', array_slice($names, 0, 20)));
		},
	),
);
