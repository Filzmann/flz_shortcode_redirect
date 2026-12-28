<?php

namespace {

	if ( ! function_exists( 'home_url' ) ) {
		function home_url( $path = '/' ) {
			return 'https://example.test' . $path;
		}
	}

	class FlzsrAuthorizationTest extends \PHPUnit\Framework\TestCase {

		private int $post_id = 42;

		public function tear_down(): void {
			unset( $_GET['flz_redirect_expires'], $_GET['flz_redirect_signature'] );
			parent::tear_down();
		}

		private function request_with( int $expires, string $signature ): void {
			$_GET['flz_redirect_expires']   = (string) $expires;
			$_GET['flz_redirect_signature'] = $signature;
		}

		public function test_gueltige_signatur_wird_akzeptiert(): void {
			$now     = time();
			$expires = $now + 300;
			$this->request_with( $expires, flzsr_signature( $this->post_id, $expires ) );

			$this->assertTrue( flzsr_request_is_authorized( $this->post_id, $now ) );
		}

		public function test_abgelaufene_signatur_wird_abgelehnt(): void {
			$now     = time();
			$expires = $now - 10;
			$this->request_with( $expires, flzsr_signature( $this->post_id, $expires ) );

			$this->assertFalse( flzsr_request_is_authorized( $this->post_id, $now ) );
		}

		public function test_manipulierte_signatur_wird_abgelehnt(): void {
			$now       = time();
			$expires   = $now + 300;
			$signature = flzsr_signature( $this->post_id, $expires );
			$signature[0] = '0' === $signature[0] ? '1' : '0';
			$this->request_with( $expires, $signature );

			$this->assertFalse( flzsr_request_is_authorized( $this->post_id, $now ) );
		}

		public function test_fremde_post_id_wird_abgelehnt(): void {
			$now     = time();
			$expires = $now + 300;
			$this->request_with( $expires, flzsr_signature( 43, $expires ) );

			$this->assertFalse( flzsr_request_is_authorized( $this->post_id, $now ) );
		}

		public function test_fehlende_parameter_werden_abgelehnt(): void {
			unset( $_GET['flz_redirect_expires'], $_GET['flz_redirect_signature'] );

			$this->assertFalse( flzsr_request_is_authorized( $this->post_id ) );
		}

		public function test_ziel_host_pruefung(): void {
			$this->assertTrue( flzsr_target_is_allowed( 'https://example.test/zielseite/' ) );
			$this->assertFalse( flzsr_target_is_allowed( 'https://evil.example.com/' ) );
			$this->assertFalse( flzsr_target_is_allowed( 'javascript:alert(1)' ) );
			$this->assertFalse( flzsr_target_is_allowed( '' ) );
		}
	}
}
