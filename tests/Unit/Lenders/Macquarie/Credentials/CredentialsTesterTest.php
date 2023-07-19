<?php

declare(strict_types=1);

namespace Tests\Unit\Lenders\Macquarie\Credentials;

use App\Lenders\Integrations\Macquarie\Credentials\CredentialsTester;
use App\Models\Application\ConnectorType;
use Illuminate\Support\Facades\App;
use Tests\Unit\Lenders\Macquarie\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Credentials
 * @group Lenders-Submission
 * @group Lenders-Macquarie
 * @group Lenders-Macquarie-Credentials
 */
final class CredentialsTesterTest extends ApplicationSubmission
{
    /**
     * @test
     *
     * @dataProvider accessTokenProvider
     */
    public function it_correctly_validates_the_access_token(
        string $accessToken,
        $expected
    ): void {
        $connectorType = ConnectorType::firstWhere('slug', ConnectorType::MACQUARIE);
        $credentials = $connectorType->makeCredentials([
            'access-token' => $accessToken,
        ]);

        $this->assertSame($expected, App::make(CredentialsTester::class, [
            'credentials' => $credentials,
        ])->test());
    }

    public function accessTokenProvider(): iterable
    {
        yield 'Valid Access Token' => ['6e7-5347a3135b4a', true];
        yield 'Invalid Access Token' => ['test-token', false];
    }
}
