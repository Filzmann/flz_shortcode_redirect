<?php

namespace {

	class FlzsrSignedRedirectTest extends \PHPUnit\Framework\TestCase {

		protected function setUp(): void {
			parent::setUp();
			$_GET = array();
		}

		protected function tearDown(): void {
			$_GET = array();
			parent::tearDown();
		}

		public function testSignatureIsDeterministicAndThrowsOnInvalid() {
			$a = \flzsr_signature( 5, 1000 );
			$b = \flzsr_signature( 5, 1000 );
			$this->assertSame( $a, $b );
			$this->assertMatchesRegularExpression( '/^[a-f0-9]{64}$/', $a );
			$this->assertNotSame( $a, \flzsr_signature( 6, 1000 ) );

			$this->expectException( \InvalidArgumentException::class );
			\flzsr_signature( 0, 1000 );
		}

		public function testCreateSignedUrlAllow() {
			$url = \flzsr_create_signed_url( 'https://example.test/page', 5, 300, 10000 );
			$this->assertStringContainsString( 'flz_redirect_expires=10300', $url );
			$this->assertStringContainsString( 'flz_redirect_signature=' . \flzsr_signature( 5, 10300 ), $url );
		}

		public function testCreateSignedUrlDeny() {
			$caught = 0;
			foreach ( array(
				array( '', 5, 300, 'leere URL' ),
				array( 'https://example.test/p', 0, 300, 'ID 0' ),
				array( 'https://example.test/p', 5, 0, 'TTL 0' ),
				array( 'https://example.test/p', 5, 3601, 'TTL > max' ),
			) as $case ) {
				try {
					\flzsr_create_signed_url( $case[0], $case[1], $case[2] );
					$this->fail( 'Deny-Fall akzeptiert: ' . $case[3] );
				} catch ( \InvalidArgumentException $e ) {
					$caught++;
				}
			}
			$this->assertSame( 4, $caught );
		}

		public function testRequestIsAuthorizedAllow() {
			$expires = 10000 + 300;
			$_GET['flz_redirect_expires'] = (string) $expires;
			$_GET['flz_redirect_signature'] = \flzsr_signature( 5, $expires );
			$this->assertTrue( \flzsr_request_is_authorized( 5, 10000 ) );
		}

		public function testRequestIsAuthorizedDeny() {
			$expires = 10000 + 300;
			$sig = \flzsr_signature( 5, $expires );

			// fehlende Parameter
			$this->assertFalse( \flzsr_request_is_authorized( 5, 10000 ) );

			// ungültiges Format
			$_GET['flz_redirect_expires'] = 'abc';
			$_GET['flz_redirect_signature'] = $sig;
			$this->assertFalse( \flzsr_request_is_authorized( 5, 10000 ) );

			$_GET['flz_redirect_expires'] = (string) $expires;
			$_GET['flz_redirect_signature'] = 'zzzz';
			$this->assertFalse( \flzsr_request_is_authorized( 5, 10000 ) );

			// abgelaufen
			$_GET['flz_redirect_signature'] = \flzsr_signature( 5, 9000 );
			$_GET['flz_redirect_expires'] = '9000';
			$this->assertFalse( \flzsr_request_is_authorized( 5, 10000 ) );

			// zu weit in der Zukunft (> max TTL ab jetzt)
			$far = 10000 + 7200;
			$_GET['flz_redirect_expires'] = (string) $far;
			$_GET['flz_redirect_signature'] = \flzsr_signature( 5, $far );
			$this->assertFalse( \flzsr_request_is_authorized( 5, 10000 ) );

			// Signatur einer anderen Seite
			$_GET['flz_redirect_expires'] = (string) $expires;
			$_GET['flz_redirect_signature'] = \flzsr_signature( 6, $expires );
			$this->assertFalse( \flzsr_request_is_authorized( 5, 10000 ) );

			// ungültige Seiten-ID
			$_GET['flz_redirect_signature'] = $sig;
			$this->assertFalse( \flzsr_request_is_authorized( 0, 10000 ) );
		}

		public function testTargetIsAllowed() {
			$this->assertTrue( \flzsr_target_is_allowed( '/interne-seite' ) );
			$this->assertTrue( \flzsr_target_is_allowed( 'https://example.test/seite' ) );
			$this->assertFalse( \flzsr_target_is_allowed( '' ) );
			$this->assertFalse( \flzsr_target_is_allowed( 'https://evil.example.net/x' ) );
			$this->assertFalse( \flzsr_target_is_allowed( '//evil.example.net/x' ) );
			$this->assertFalse( \flzsr_target_is_allowed( 'javascript:alert(1)' ) );
		}
	}
}
