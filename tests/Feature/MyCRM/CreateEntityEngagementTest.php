<?php

use App\Box\Jobs\CreateFoldersForApplication;
use App\Enums\MyCRM\Engagement\EntityPartyType;
use App\Models\Application as Models;
use App\Models\Application\Group;
use App\MyCRM\Data\Engagements\CreateEngagementWithEntityData;
use App\MyCRM\Enums\PartyType;
use App\MyCRM\Jobs\CreateEngagementForApplication;
use App\MyCRM\MyCrm;
use App\MyCRM\Requests\Engagements\CreateEngagementWithEntityRequest;
use App\Nodifi\CalculationEngine;
use App\NodifiCRM\Jobs\SyncApplicationToNodifiCrm;
use App\NodifiCRM\Jobs\SyncTRODataToNodifiCrm;
use App\User;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Saloon\Laravel\Saloon;
use Tests\Concerns\MocksForrest;
use Tests\MyCrmFixture;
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

        expect(CreateEngagementWithEntityData::fromApplication($application)->toArray())
            ->toMatchArray([
                'title' => 'Commercial - Company - Collier Mills',
                'nodifiApplicationId' => '882774021928599552',
                'nodifiApplicationGuid' => 'a7058e15-674b-439f-ad34-c675c622fd6a',
                'entity' => [
                    'name' => 'Collier Mills',
                    'partyType' => PartyType::Company->value,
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

        expect(CreateEngagementWithEntityData::fromApplication($application)->toArray())
            ->toMatchArray([
                'title' => 'Commercial - Trust - Company Trustee - Collier Mills',
                'nodifiApplicationId' => '882832184190124032',
                'nodifiApplicationGuid' => '88abbbcb-f40f-4375-8e0e-c93f03ca0955',
                'entity' => [
                    'name' => 'Collier Mills',
                    'partyType' => EntityPartyType::Trust->value,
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

        expect(CreateEngagementWithEntityData::fromApplication($application)->toArray())
            ->toMatchArray([
                'title' => 'Commercial - Partnership - Collier Mills',
                'nodifiApplicationId' => '882832186572488704',
                'nodifiApplicationGuid' => '8c743a8b-d9c5-4535-a901-4ccd0ad34272',
                'entity' => [
                    'name' => 'Collier Mills',
                    'partyType' => EntityPartyType::Partnership->value,
                ],
            ]);
    });

    it('creates a company application to create engagement request', function () {
        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/auth_request'),
            CreateEngagementWithEntityRequest::class => MockResponse::fixture('mycrm/nodifi/create_company_engagement'),
        ]);

        ($application = Models\Application::factory()->owned(
            User::factory()->create(['username' => 'test.broker'])
        )->withCompanyLead()->withCompanyApplicant()->create())->group()->associate(
            Group::factory()->canOwnApplications()->shouldCreateEngagements()->create()
        )->save();

        CalculationEngine::calculateValuesInApplication($application);

        $response = app(MyCrm::class)->onBehalfOfUser(2435409)
            ->engagements()
            ->createWithEntity(CreateEngagementWithEntityData::fromApplication($application));

        expect($response)->getResponse()->ok()->toBeTrue();

        expect($response)
            ->engagementId->toBe(22894)
            ->familyId->toBe(8589364)
            ->familyAssociatedEntityId->toBe(401517);
    });

    it('creates a trust application to create engagement request', function () {
        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/create_trust_engagement_auth'),
            CreateEngagementWithEntityRequest::class => MockResponse::fixture('mycrm/nodifi/create_trust_engagement'),
        ]);

        ($application = Models\Application::factory()->owned(
            User::factory()->create(['username' => 'test.broker'])
        )->withTrustLead()->withTrustApplicant()->create())->group()->associate(
            Group::factory()->canOwnApplications()->shouldCreateEngagements()->create()
        )->save();

        CalculationEngine::calculateValuesInApplication($application);

        $response = app(MyCrm::class)->onBehalfOfUser(2435409)
            ->engagements()
            ->createWithEntity(CreateEngagementWithEntityData::fromApplication($application));

        expect($response)->getResponse()->ok()->toBeTrue();

        expect($response)
            ->engagementId->toBe(22896)
            ->familyId->toBe(8589364)
            ->familyAssociatedEntityId->toBe(401517);
    });

    it('creates a partner application to create engagement request', function () {
        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/create_partner_engagement_auth'),
            CreateEngagementWithEntityRequest::class => MockResponse::fixture('mycrm/nodifi/create_partner_engagement'),
        ]);

        ($application = Models\Application::factory()->owned(
            User::factory()->create([
                'username' => 'test.broker',
                'mycrm_id' => 'partner-reference',
            ])
        )->withPartnershipLead()->withPartnershipApplicant()->create())->group()->associate(
            Group::factory()->canOwnApplications()->shouldCreateEngagements()->create()
        )->save();

        CalculationEngine::calculateValuesInApplication($application);

        $response = app(MyCrm::class)->onBehalfOfUser(2435409)
            ->engagements()
            ->createWithEntity(CreateEngagementWithEntityData::fromApplication($application));

        expect($response)->getResponse()->ok()->toBeTrue();

        expect($response)
            ->engagementId->toBe(22899)
            ->familyId->toBe(8589364)
            ->familyAssociatedEntityId->toBe(401517);
    });

    it('dispatches correct request for a commercial company application', function () {
        Queue::fake([
            SyncApplicationToNodifiCrm::class,
            SyncTRODataToNodifiCrm::class,
            CreateFoldersForApplication::class,
        ]);

        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new MockResponse([
                'access_token' => 'REDACTED',
            ]),
            CreateEngagementWithEntityRequest::class => new MockResponse([
                'engagementId' => '1234',
                'familyId' => '2345',
                'familyAssociatedEntityId' => '3456',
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

        $application = $application->refresh();

        $application->loan->actualLender()->associate(Models\Lender::factory()->onPanel()->create())->save();

        CreateEngagementForApplication::dispatch($application->lead);

        Saloon::assertSent(CreateEngagementWithEntityRequest::class);

        expect($application->fresh())->engagement_external_reference->toBe('Engagement-1234-AssetFinance');
    });

    it('dispatches correct request for a commercial trust application', function () {
        Queue::fake([
            SyncApplicationToNodifiCrm::class,
            SyncTRODataToNodifiCrm::class,
            CreateFoldersForApplication::class,
        ]);

        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new MockResponse([
                'access_token' => 'REDACTED',
            ]),
            CreateEngagementWithEntityRequest::class => new MockResponse([
                'engagementId' => '1234',
                'familyId' => '2345',
                'familyAssociatedEntityId' => '3456',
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

        $application->loan->actualLender()->associate(Models\Lender::factory()->onPanel()->create())->save();
        $application->loan->refresh();

        CreateEngagementForApplication::dispatch($application->lead);

        Saloon::assertSent(CreateEngagementWithEntityRequest::class);

        expect($application->fresh())->engagement_external_reference->toBe('Engagement-1234-AssetFinance');
    });

    it('dispatches correct request for a commercial partnertship application', function () {
        Queue::fake([
            SyncApplicationToNodifiCrm::class,
            SyncTRODataToNodifiCrm::class,
            CreateFoldersForApplication::class,
        ]);

        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new MockResponse([
                'access_token' => 'REDACTED',
            ]),
            CreateEngagementWithEntityRequest::class => new MockResponse([
                'engagementId' => '1234',
                'familyId' => '2345',
                'familyAssociatedEntityId' => '3456',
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

        $application->loan->actualLender()->associate(Models\Lender::factory()->onPanel()->create())->save();
        $application->loan->refresh();

        CreateEngagementForApplication::dispatch($application->lead);

        Saloon::assertSent(CreateEngagementWithEntityRequest::class);

        expect($application->fresh())->engagement_external_reference->toBe('Engagement-1234-AssetFinance');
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

        expect($application->fresh())->engagement_external_reference->toBeNull();
    });

    it('handles an application being created without a company applicant', function () {
        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()->create([
            'id' => '882774021928599552',
            'guid' => 'a7058e15-674b-439f-ad34-c675c622fd6a',
        ]);

        CalculationEngine::calculateValuesInApplication($application);

        expect(CreateEngagementWithEntityData::fromApplication($application)->toArray())
            ->toMatchArray([
                'title' => 'Application 882774021928599552',
                'nodifiApplicationId' => '882774021928599552',
                'nodifiApplicationGuid' => 'a7058e15-674b-439f-ad34-c675c622fd6a',
                'entity' => [
                    'name' => '',
                    'partyType' => 'Unknown',
                ],
            ]);
    });

    it('maps the title of entity data correctly', function () {
        $application = Models\Application::factory()->withCompanyApplicant()->create([
            'id' => '882774021928599552',
            'guid' => 'a7058e15-674b-439f-ad34-c675c622fd6a',
        ]);

        expect($application->calculations)->toBeNull();

        expect(CreateEngagementWithEntityData::fromApplication($application))
            ->title->toBe('Commercial - Company - Collier Mills');
    });
});
