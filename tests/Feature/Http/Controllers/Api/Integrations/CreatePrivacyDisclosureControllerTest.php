<?php

declare(strict_types=1);

use App\Enums\ClientApi\Scope;
use App\Enums\RequestHeader;
use App\Http\Controllers\Api\Integrations\CreatePrivacyDisclosureController;
use App\Http\Requests\Api\Integrations\ClientGroupFormRequest;
use App\Http\Requests\Api\Integrations\CreatePrivacyDisclosureRequest;
use App\Models\Application\Group;
use Laravel\Passport\Passport;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(
    TenantedTestCase::class,
    AuthenticatesApiUsers::class,
)->group(
    'ApiIntegrations',
    'DocumentGeneration',
    'DocumentGeneration-PrivacyDisclosure',
);

describe(CreatePrivacyDisclosureController::class, function () {
    it('uses the correct form request')
        ->expect(CreatePrivacyDisclosureController::class)
        ->toUseFormRequest('__invoke', ClientGroupFormRequest::class);

    it('disallows unauthenticated access', function () {
        postJson(route('client.integrations.documents.privacy-disclosure.create'))->assertUnauthorized();
    });

    it('disallows unauthorised clients', function () {
        Passport::actingAsClient(client: test()->createClient(), scopes: []);

        postJson(route('client.integrations.documents.privacy-disclosure.create'))->assertForbidden();
    });

    it('resolves applicant name from request', function () {
        $request = CreatePrivacyDisclosureRequest::create(uri: '/', method: 'POST', parameters: [
            'firstName' => 'Request',
            'lastName' => 'User',
        ]);

        expect($request->applicantName())->toBe('Request User');
    });

    it('can create a privacy disclosure', function () {
        /** @var \App\Models\Passport\Client */
        $client = test()->createClient();

        Passport::actingAsClient(client: $client, scopes: [
            Scope::CreatePrivacyDisclosure->value,
        ]);

        $group = Group::factory()->hasAttached($client)->create();

        postJson(
            uri: route('client.integrations.documents.privacy-disclosure.create'),
            data: [
                'firstName' => 'Arbitrary',
                'lastName' => 'Person',
            ],
            headers: [
                RequestHeader::NodifiGroupId->value => $group->id,
            ])->assertDownload('Privacy Disclosure Statement and Consent for Applicant Arbitrary Person.pdf');
    });

    it('can create a privacy disclosure as html', function () {
        /** @var \App\Models\Passport\Client */
        $client = test()->createClient();

        Passport::actingAsClient(client: $client, scopes: [
            Scope::CreatePrivacyDisclosure->value,
        ]);

        $group = Group::factory()->hasAttached($client)->create();

        postJson(
            uri: route('client.integrations.documents.privacy-disclosure.create'),
            data: [
                'firstName' => 'Arbitrary',
                'lastName' => 'Person',
            ],
            headers: [
                'Accept' => 'text/html',
                RequestHeader::NodifiGroupId->value => $group->id,
            ])
            ->assertOk()
            ->assertSee([
                'Privacy Disclosure Statement',
                'Arbitrary Person',
            ]);
    });
});
