<?php

use App\Box\Jobs\CreateFoldersForApplication;
use App\Enums\MyCRM\Engagement\EntityPartyType;
use App\Models\Application as Models;
use App\Models\Application\Group;
use App\MyCRM\Connector\MyCRMConnector;
use App\MyCRM\Jobs\CreateEngagementForApplication;
use App\MyCRM\Requests\CreateEntityAssetFinanceEngagement;
use App\Nodifi\CalculationEngine;
use App\NodifiCRM\Jobs\SyncApplicationToNodifiCrm;
use App\NodifiCRM\Jobs\SyncTRODataToNodifiCrm;
use App\User;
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

        ($application = Models\Application::factory()->owned(
            User::factory()->create(['username' => 'test.broker'])
        )->withCompanyLead()->withCompanyApplicant()->create())->group()->associate(
            Group::factory()->canOwnApplications()->shouldCreateEngagements()->create()
        )->save();

        $response = MyCRMConnector::onBehalfOfUser('2435409')
            ->engagement()
            ->createEntity($application);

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

        ($application = Models\Application::factory()->owned(
            User::factory()->create(['username' => 'test.broker'])
        )->withTrustLead()->withTrustApplicant()->create())->group()->associate(
            Group::factory()->canOwnApplications()->shouldCreateEngagements()->create()
        )->save();

        $response = MyCRMConnector::onBehalfOfUser('2435409')
            ->engagement()
            ->createEntity($application);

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

        ($application = Models\Application::factory()->owned(
            User::factory()->create([
                'username' => 'test.broker',
                'mycrm_id' => 'partner-reference',
            ])
        )->withPartnershipLead()->withPartnershipApplicant()->create())->group()->associate(
            Group::factory()->canOwnApplications()->shouldCreateEngagements()->create()
        )->save();

        $response = MyCRMConnector::onBehalfOfUser('2435409')
            ->engagement()
            ->createEntity($application);

        expect($response)->ok()->toBeTrue();

        expect($response->json())
            ->engagementId->toBe(3721)
            ->familyId->toBe(7809829)
            ->familyAssociatedEntityId->toBe(371974);
    });

    it('dispatches correct request for a commercial company application', function () {
        Queue::fake([
            SyncApplicationToNodifiCrm::class,
            SyncTRODataToNodifiCrm::class,
            CreateFoldersForApplication::class,
        ]);

        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new ClientCredentialsTokenFixture('mycrm/nodifi/auth_request'),
            CreateEntityAssetFinanceEngagement::class => new MockResponse([
                'engagementId' => '1234',
            ]),
        ]);

        ($application = Models\Application::factory()->owned(
            User::factory()->create([
                'username' => 'test.broker',
                'mycrm_id' => 'partner-reference',
            ])
        )->withCompanyLead()->withCompanyApplicant()->create())->group()->associate(
            Group::factory()->canOwnApplications()->nodifiCrm()->shouldCreateEngagements()->create()
        )->save();

        CreateEngagementForApplication::dispatch($application->lead);

        Saloon::assertSent(CreateEntityAssetFinanceEngagement::class);

        expect($application->fresh())->source_external_reference->toBe('Engagement-1234-AssetFinance');
    });

    it('dispatches correct request for a commercial trust application', function () {
        Queue::fake([
            SyncApplicationToNodifiCrm::class,
            SyncTRODataToNodifiCrm::class,
            CreateFoldersForApplication::class,
        ]);

        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new ClientCredentialsTokenFixture('mycrm/nodifi/auth_request'),
            CreateEntityAssetFinanceEngagement::class => new MockResponse([
                'engagementId' => '1234',
            ]),
        ]);

        ($application = Models\Application::factory()->owned(
            User::factory()->create([
                'username' => 'test.broker',
                'mycrm_id' => 'partner-reference',
            ])
        )->withTrustLead()->withTrustApplicant()->create())->group()->associate(
            Group::factory()->canOwnApplications()->nodifiCrm()->shouldCreateEngagements()->create()
        )->save();

        CreateEngagementForApplication::dispatch($application->lead);

        Saloon::assertSent(CreateEntityAssetFinanceEngagement::class);

        expect($application->fresh())->source_external_reference->toBe('Engagement-1234-AssetFinance');
    });

    it('dispatches correct request for a commercial partnertship application', function () {
        Queue::fake([
            SyncApplicationToNodifiCrm::class,
            SyncTRODataToNodifiCrm::class,
            CreateFoldersForApplication::class,
        ]);

        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new ClientCredentialsTokenFixture('mycrm/nodifi/auth_request'),
            CreateEntityAssetFinanceEngagement::class => new MockResponse([
                'engagementId' => '1234',
            ]),
        ]);

        ($application = Models\Application::factory()->owned(
            User::factory()->create([
                'username' => 'test.broker',
                'mycrm_id' => 'partner-reference',
            ])
        )->withPartnershipLead()->withPartnershipApplicant()->create())->group()->associate(
            Group::factory()->canOwnApplications()->nodifiCrm()->shouldCreateEngagements()->create()
        )->save();

        CreateEngagementForApplication::dispatch($application->lead);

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

        CreateEngagementForApplication::dispatch($application->lead);

        Saloon::assertNothingSent();

        expect($application->fresh())->source_external_reference->toBeNull();
    });

    it('handles an application being created without a company applicant', function () {
        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()->create([
            'id' => '882774021928599552',
            'guid' => 'a7058e15-674b-439f-ad34-c675c622fd6a',
        ]);

        CalculationEngine::calculateValuesInApplication($application);

        expect(CreateEntityAssetFinanceEngagement::fromApplication($application)->defaultBody())
            ->toMatchArray([
                'Title' => ' - ',
                'NodifiApplicationId' => '882774021928599552',
                'NodifiApplicationGuid' => 'a7058e15-674b-439f-ad34-c675c622fd6a',
                'Entity' => [
                    'Name' => '',
                    'PartyType' => 'Unknown',
                ],
            ]);
    });
});
