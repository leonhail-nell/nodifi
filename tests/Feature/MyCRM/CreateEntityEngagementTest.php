<?php

use App\Enums\MyCRM\Engagement\EntityPartyType;
use App\Events\Lead;
use App\Models\Application as Models;
use App\Models\Application\Group;
use App\MyCRM\Listeners\CreateEngagementForApplication;
use App\MyCRM\Requests\CreateEntityAssetFinanceEngagement;
use App\Nodifi\CalculationEngine;
use App\User;
use Mockery\MockInterface;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Saloon\Laravel\Saloon;
use Tests\Concerns\MocksForrest;
use Tests\Fakes\Fixtures\ClientCredentialsTokenFixture;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MocksForrest::class
)->group('MyCRM', 'AssetFinance-Engagement');

describe('Create entity applicant engagement', function () {
    beforeEach(fn () => config(['features.create_engagement.entity.enabled' => true]));

    it('transforms a company application to create engagement request', function () {
        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()->withCompanyApplicant()->create([
            'id' => '882774021928599552',
            'guid' => 'a7058e15-674b-439f-ad34-c675c622fd6a',
        ]);

        CalculationEngine::calculateValuesInApplication($application);

        expect(CreateEntityAssetFinanceEngagement::fromApplication($application)->defaultBody())
            ->toMatchSnapshot()
            ->toMatchArray([
                'Title' => 'Commercial - Company - Collier Mills',
                'NodifiApplicationId' => '882774021928599552',
                'NodifiApplicationGuid' => 'a7058e15-674b-439f-ad34-c675c622fd6a',
                'Entity' => [
                    'Name' => 'Collier Mills',
                    'PartyType' => EntityPartyType::Company->value,
                ],
            ]);
    });

    it('transforms a trust application to create engagement request', function () {
        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()->withTrustApplicant()->create([
            'id' => '882832184190124032',
            'guid' => '88abbbcb-f40f-4375-8e0e-c93f03ca0955',
        ]);

        CalculationEngine::calculateValuesInApplication($application);

        expect(CreateEntityAssetFinanceEngagement::fromApplication($application)->defaultBody())
            ->toMatchSnapshot()
            ->toMatchArray([
                'Title' => 'Commercial - Trust - Company Trustee - Collier Mills',
                'NodifiApplicationId' => '882832184190124032',
                'NodifiApplicationGuid' => '88abbbcb-f40f-4375-8e0e-c93f03ca0955',
                'Entity' => [
                    'Name' => 'Collier Mills',
                    'PartyType' => EntityPartyType::Trust->value,
                ],
            ]);
    });

    it('transforms a partner application to create engagement request', function () {
        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()->withPartnershipApplicant()->create([
            'id' => '882832186572488704',
            'guid' => '8c743a8b-d9c5-4535-a901-4ccd0ad34272',
        ]);

        CalculationEngine::calculateValuesInApplication($application);

        expect(CreateEntityAssetFinanceEngagement::fromApplication($application)->defaultBody())
            ->toMatchSnapshot()
            ->toMatchArray([
                'Title' => 'Commercial - Partnership - Collier Mills',
                'NodifiApplicationId' => '882832186572488704',
                'NodifiApplicationGuid' => '8c743a8b-d9c5-4535-a901-4ccd0ad34272',
                'Entity' => [
                    'Name' => 'Collier Mills',
                    'PartyType' => EntityPartyType::Unknown->value,
                ],
            ]);
    });

    it('creates a company application to create engagement request', function () {
        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new ClientCredentialsTokenFixture('mycrm/nodifi/auth_request'),
            CreateEntityAssetFinanceEngagement::class => MockResponse::fixture('mycrm/nodifi/create_company_engagement'),
        ]);

        $request = CreateEntityAssetFinanceEngagement::make(
            userId: '2435409',
            applicationTitle: 'This is a test engagement',
            applicationId: '882774021928599552',
            applicationGuid: 'a7058e15-674b-439f-ad34-c675c622fd6a',
            entityName: 'Collier Mills',
            entityPartyType: EntityPartyType::Company,
        );

        $response = $request->send();

        expect($response)->ok()->toBeTrue();

        expect($response->json())
            ->engagementId->toBe(3716)
            ->familyId->toBe(7809829)
            ->familyAssociatedEntityId->toBe(371974);
    });

    it('creates a trust application to create engagement request', function () {
        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new ClientCredentialsTokenFixture('mycrm/nodifi/auth_request'),
            CreateEntityAssetFinanceEngagement::class => MockResponse::fixture('mycrm/nodifi/create_trust_engagement'),
        ]);

        $request = CreateEntityAssetFinanceEngagement::make(
            userId: '2435409',
            applicationTitle: 'This is a trust engagement',
            applicationId: '882832184190124032',
            applicationGuid: '88abbbcb-f40f-4375-8e0e-c93f03ca0955',
            entityName: 'Collier Mills',
            entityPartyType: EntityPartyType::Trust,
        );

        $response = $request->send();

        expect($response)->ok()->toBeTrue();

        expect($response->json())
            ->engagementId->toBe(3719)
            ->familyId->toBe(7809829)
            ->familyAssociatedEntityId->toBe(371974);
    });

    it('creates a partner application to create engagement request', function () {
        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new ClientCredentialsTokenFixture('mycrm/nodifi/auth_request'),
            CreateEntityAssetFinanceEngagement::class => MockResponse::fixture('mycrm/nodifi/create_partner_engagement'),
        ]);

        $request = CreateEntityAssetFinanceEngagement::make(
            userId: '2435409',
            applicationTitle: 'This is a partnership engagement',
            applicationId: '882832186572488704',
            applicationGuid: '8c743a8b-d9c5-4535-a901-4ccd0ad34272',
            entityName: 'Collier Mills',
            entityPartyType: EntityPartyType::Unknown,
        );

        $response = $request->send();

        expect($response)->ok()->toBeTrue();

        expect($response->json())
            ->engagementId->toBe(3721)
            ->familyId->toBe(7809829)
            ->familyAssociatedEntityId->toBe(371974);
    });

    it('dispatches correct request for a commercial company application', function () {
        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new ClientCredentialsTokenFixture('mycrm/nodifi/auth_request'),
            CreateEntityAssetFinanceEngagement::class => new MockResponse([
                'engagementId' => '1234',
            ]),
        ]);

        $this->mockForrest(function (MockInterface $mock) {
            $mock
                ->shouldReceive('query')
                ->with("SELECT Partner_Contact_Reference_Number1__c FROM Relationship__c WHERE Nodifi_Username__c = 'test.broker'")
                ->andReturn([
                    'totalSize' => 1,
                    'records' => [
                        [
                            'Partner_Contact_Reference_Number1__c' => 'partner-reference',
                        ],
                    ],
                ]);
        }, 'forrest.levin');

        ($application = Models\Application::factory()->owned(
            User::factory()->create(['username' => 'test.broker'])
        )->withCompanyLead()->withCompanyApplicant()->create())->group()->associate(
            Group::factory()->canOwnApplications()->shouldCreateEngagements()->create()
        )->save();

        app(CreateEngagementForApplication::class)->handle(
            event: new Lead\Created($application->lead)
        );

        Saloon::assertSent(CreateEntityAssetFinanceEngagement::class);

        expect($application->fresh())->source_external_reference->toBe('Engagement-1234-AssetFinance');
    });

    it('dispatches correct request for a commercial trust application', function () {
        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new ClientCredentialsTokenFixture('mycrm/nodifi/auth_request'),
            CreateEntityAssetFinanceEngagement::class => new MockResponse([
                'engagementId' => '1234',
            ]),
        ]);

        $this->mockForrest(function (MockInterface $mock) {
            $mock
                ->shouldReceive('query')
                ->with("SELECT Partner_Contact_Reference_Number1__c FROM Relationship__c WHERE Nodifi_Username__c = 'test.broker'")
                ->andReturn([
                    'totalSize' => 1,
                    'records' => [
                        [
                            'Partner_Contact_Reference_Number1__c' => 'partner-reference',
                        ],
                    ],
                ]);
        }, 'forrest.levin');

        ($application = Models\Application::factory()->owned(
            User::factory()->create(['username' => 'test.broker'])
        )->withTrustLead()->withTrustApplicant()->create())->group()->associate(
            Group::factory()->canOwnApplications()->shouldCreateEngagements()->create()
        )->save();

        app(CreateEngagementForApplication::class)->handle(
            event: new Lead\Created($application->lead)
        );

        Saloon::assertSent(CreateEntityAssetFinanceEngagement::class);

        expect($application->fresh())->source_external_reference->toBe('Engagement-1234-AssetFinance');
    });

    it('dispatches correct request for a commercial partnertship application', function () {
        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new ClientCredentialsTokenFixture('mycrm/nodifi/auth_request'),
            CreateEntityAssetFinanceEngagement::class => new MockResponse([
                'engagementId' => '1234',
            ]),
        ]);

        $this->mockForrest(function (MockInterface $mock) {
            $mock
                ->shouldReceive('query')
                ->with("SELECT Partner_Contact_Reference_Number1__c FROM Relationship__c WHERE Nodifi_Username__c = 'test.broker'")
                ->andReturn([
                    'totalSize' => 1,
                    'records' => [
                        [
                            'Partner_Contact_Reference_Number1__c' => 'partner-reference',
                        ],
                    ],
                ]);
        }, 'forrest.levin');

        ($application = Models\Application::factory()->owned(
            User::factory()->create(['username' => 'test.broker'])
        )->withPartnershipLead()->withPartnershipApplicant()->create())->group()->associate(
            Group::factory()->canOwnApplications()->shouldCreateEngagements()->create()
        )->save();

        app(CreateEngagementForApplication::class)->handle(
            event: new Lead\Created($application->lead)
        );

        Saloon::assertSent(CreateEntityAssetFinanceEngagement::class);

        expect($application->fresh())->source_external_reference->toBe('Engagement-1234-AssetFinance');
    });

    it('creates entity engagements only if enabled to do so', function () {
        config(['features.create_engagement.entity.enabled' => false]);

        Saloon::fake([
            '*' => MockResponse::make(status: 500),
        ]);

        ($application = Models\Application::factory()->owned(
            User::factory()->create(['username' => 'test.broker'])
        )->withCompanyLead()->create())->group()->associate(
            Group::factory()->canOwnApplications()->shouldCreateEngagements()->create()
        )->save();

        app(CreateEngagementForApplication::class)->handle(
            event: new Lead\Created($application->lead)
        );

        Saloon::assertNothingSent();

        expect($application->fresh())->source_external_reference->toBeNull();
    });
});
