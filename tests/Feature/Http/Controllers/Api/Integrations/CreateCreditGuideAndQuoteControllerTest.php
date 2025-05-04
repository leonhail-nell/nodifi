<?php

declare(strict_types=1);

use App\Data\Groups\GroupSettingsData;
use App\Enums\ClientApi\Scope;
use App\Enums\RequestHeader;
use App\Http\Controllers\Api\Integrations\CreateCreditGuideAndQuoteController;
use App\Http\Requests\Api\Integrations\ClientGroupFormRequest;
use App\Http\Requests\Api\Integrations\CreateCreditGuideAndQuoteRequest;
use App\Models\Application\Group;
use App\MyCRM\Requests\Brokers\GetBrokerLicenseRequest;
use App\MyCRM\Requests\Brokers\GetBrokerTopLendersRequest;
use App\User;
use Laravel\Passport\Passport;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Saloon\Laravel\Facades\Saloon;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(
    TenantedTestCase::class,
    AuthenticatesApiUsers::class
)->group(
    'ApiIntegrations',
    'DocumentGeneration',
    'DocumentGeneration-CreditProposalDisclosure'
);

describe(CreateCreditGuideAndQuoteController::class, function () {
    it('uses the correct form request')
        ->expect(CreateCreditGuideAndQuoteController::class)
        ->toUseFormRequest('__invoke', ClientGroupFormRequest::class);

    it('disallows unauthenticated access', function () {
        postJson(route('client.integrations.documents.credit-guide.create'))->assertUnauthorized();
    });

    it('disallows unauthorised clients', function () {
        Passport::actingAsClient(client: test()->createClient(), scopes: []);

        postJson(route('client.integrations.documents.credit-guide.create'))->assertForbidden();
    });

    it('resolves applicant name from request', function () {
        $request = CreateCreditGuideAndQuoteRequest::create(uri: '/', method: 'POST', parameters: [
            'firstName' => 'Request',
            'lastName' => 'User',
        ]);

        expect($request->applicantName())->toBe('Request User');
    });

    it('can create a credit guide', function () {
        Saloon::fake([
            GetClientCredentialsTokenRequest::class => MockResponse::make([
                'access_token' => 'test-access-token',
            ]),
            GetBrokerLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/brokers/get-broker-credit-license-response'),
            GetBrokerTopLendersRequest::class => MockResponse::fixture('mycrm/nodifi/brokers/top-lenders-response'),
        ]);

        /** @var \App\Models\Passport\Client */
        $client = test()->createClient();

        Passport::actingAsClient(client: $client, scopes: [
            Scope::CreateCreditGuideAndQuote->value,
        ]);

        $group = Group::factory()->hasAttached($client)->create([
            'settings' => GroupSettingsData::fromArray([
                'lenders' => [
                    'topSix' => [
                        'First Lender',
                        'Second Lender',
                        'Third Lender',
                        'Fourth Lender',
                        'Fifth Lender',
                        'Sixth Lender',
                    ],
                ],
            ]),
        ]);
        $user = User::factory()->active()->hasAttached($group)->create([
            'email' => 'loan.options@nodifi.test',
            'default_group_id' => $group->id,
        ]);

        postJson(
            uri: route('client.integrations.documents.credit-guide.create'),
            data: [
                'firstName' => 'Arbitrary',
                'lastName' => 'Person',
            ],
            headers: [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])->assertDownload('Credit Guide and Quote for Applicant Arbitrary Person.pdf');
    });

    it('can create a credit guide as html', function () {
        Saloon::fake([
            GetClientCredentialsTokenRequest::class => MockResponse::make([
                'access_token' => 'test-access-token',
            ]),
            GetBrokerLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/brokers/get-broker-credit-license-response'),
            GetBrokerTopLendersRequest::class => MockResponse::fixture('mycrm/nodifi/brokers/top-lenders-response'),
        ]);

        /** @var \App\Models\Passport\Client */
        $client = test()->createClient();

        Passport::actingAsClient(client: $client, scopes: [
            Scope::CreateCreditGuideAndQuote->value,
        ]);

        $group = Group::factory()->hasAttached($client)->create([
            'settings' => GroupSettingsData::fromArray([
                'lenders' => [
                    'topSix' => [
                        'First Lender',
                        'Second Lender',
                        'Third Lender',
                        'Fourth Lender',
                        'Fifth Lender',
                        'Sixth Lender',
                    ],
                ],
            ]),
        ]);
        $user = User::factory()->active()->hasAttached($group)->create([
            'email' => 'loan.options@nodifi.test',
            'default_group_id' => $group->id,
        ]);

        postJson(
            uri: route('client.integrations.documents.credit-guide.create'),
            data: [
                'firstName' => 'Arbitrary',
                'lastName' => 'Person',
            ],
            headers: [
                'Accept' => 'text/html',
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])
            ->assertOk()
            ->assertSee([
                'Credit Guide',
                'Arbitrary Person',
            ]);
    });
});
