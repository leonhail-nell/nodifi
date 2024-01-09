<?php

use App\Lenders\Integrations\Macquarie\Credentials\CredentialsTester;
use App\Lenders\Integrations\Macquarie\Requests\TestAuthRequest;
use App\Lenders\Integrations\Macquarie\Requests\TestQuoteRequest;
use App\Models\Application\ConnectorType;
use Illuminate\Support\Facades\App;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\Unit\Lenders\Macquarie\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Credentials', 'Lenders-Submission', 'Lenders-Macquarie', 'Lenders-Macquarie-Credentials');

it('correctly validates the access token', function (string $accessToken, $expected) {
    Saloon::fake([
        TestAuthRequest::class => MockResponse::fixture("macquarie-credential-test-{$accessToken}"),
        TestQuoteRequest::class => MockResponse::fixture("macquarie-credential-quote-test-{$accessToken}"),
    ]);

    $connectorType = ConnectorType::firstWhere('slug', ConnectorType::MACQUARIE);
    $credentials = $connectorType->makeCredentials([
        'access-token' => $accessToken,
    ]);

    expect(App::make(CredentialsTester::class, [
        'credentials' => $credentials,
    ])->test())->toBe($expected);
})->with([
    'Valid Access Token' => ['6e7-5347a3135b4a', true],
    'Invalid Access Token' => ['test-token', false],
]);
