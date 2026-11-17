<?php
/**
 * bin/freemius-deploy.php signs requests exactly as Freemius's PHP SDK does. The expected values
 * were produced by the SDK (Freemius/freemius-php-sdk 1.1.1) for the same keys, path and time.
 *
 * @package WhereToBuyTemplates
 */

declare(strict_types=1);

namespace WhereToBuyTemplates\Tests;

use PHPUnit\Framework\TestCase;
use WhereToBuyTemplates\Deploy\FreemiusApi;

require_once dirname( __DIR__ ) . '/bin/freemius-deploy.php';

final class FreemiusDeployTest extends TestCase {

	private const NOW = 1700000000;

	public function testSignsJsonPutLikeTheSdk(): void {
		$this->assertSame(
			array(
				'Date: Tue, 14 Nov 2023 22:13:20 +0000',
				'Authorization: FS 777:pk_dev:Mjk0ODA5Y2IzMTA5YWI4ODVjNGM5OGVjNjFjZmE2YjE5OTdjZDY4ZmU0YzFhMDhhNWJlYmQ5MDY3Y2IxNTZlNA',
				'Content-MD5: 96915ce8434a2126b16f70fab11a51f3',
			),
			FreemiusApi::sign( 'PUT', '/v1/developers/777/plugins/45196/tags/9.json', 'application/json', '{"release_mode":"pending"}', '777', 'pk_dev', 'sk_secret', self::NOW )
		);
	}

	public function testSignsGetLikeTheSdk(): void {
		$this->assertSame(
			array(
				'Date: Tue, 14 Nov 2023 22:13:20 +0000',
				'Authorization: FS 777:pk_dev:MDIxMTEzYzIzMzQ1Yzk0ZTdhNjkxY2RjMTFjN2I1MTBlMDNiMjNkMDc1NDg3NWFlMWI1MjMxNzlmYTViMDI3OQ',
			),
			FreemiusApi::sign( 'GET', '/v1/developers/777/plugins/45196/tags.json', 'application/json', '', '777', 'pk_dev', 'sk_secret', self::NOW )
		);
	}
}
