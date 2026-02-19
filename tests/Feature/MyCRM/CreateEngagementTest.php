<?php

use App\Box\Jobs\CreateFoldersForApplication;
use App\Models\Application as Models;
use App\Models\Application\Group;
use App\MyCRM\Jobs\CreateEngagementForApplication;
use App\MyCRM\Requests\Engagements\CreateEngagementWithEntityRequest;
use App\MyCRM\Requests\Engagements\CreateEngagementWithPersonRequest;
use App\NodifiCRM\Jobs\SyncApplicationToNodifiCrm;
use App\NodifiCRM\Jobs\SyncTRODataToNodifiCrm;
use App\User;
use Illuminate\Support\Facades\Queue;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Saloon\Laravel\Saloon;
use Tests\MyCrmFixture;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class
)->group('MyCRM', 'AssetFinance-Engagement');

describe('Create engagement for application', function () {
    it('skips engagement creation when sync is disabled', function () {
        config(['services.mycrm.sync_enabled' => false]);

        Saloon::fake([]);

        $application = Models\Application::factory()->owned(
            User::factory()->create([
                'mycrm_id' => 'partner-reference',
            ])
        )->withPrimaryIndividualApplicant()->create();

        $application->group()->associate(
            Group::factory()->canOwnApplications()->shouldCreateEngagements()->create()
        )->save();

        CreateEngagementForApplication::dispatch($application);

        Saloon::assertNothingSent();

        expect($application->fresh())->engagement_external_reference->toBeNull();
    });

    it('handles failure creating asset finance engagement', function () {
        config(['services.mycrm.sync_enabled' => true]);

        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/auth_request'),
            CreateEngagementWithPersonRequest::class => new MockResponse(status: 400),
        ]);

        $application = Models\Application::factory()->owned(
            User::factory()->create([
                'username' => 'testing.user',
                'mycrm_id' => 'partner-reference',
            ])
        )->withPrimaryIndividualApplicant()->create();

        /** @var \App\Models\Application\Group */
        $application->group()->associate(
            Group::factory()->canOwnApplications()->shouldCreateEngagements()->create()
        )->save();

        CreateEngagementForApplication::dispatch($application);

        Saloon::assertSent(CreateEngagementWithPersonRequest::class);

        expect($application->fresh())->engagement_external_reference->toBeNull();
    })->throws(RuntimeException::class);

    it('handles empty engagement id', function () {
        config(['services.mycrm.sync_enabled' => true]);

        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/auth_request'),
            CreateEngagementWithPersonRequest::class => new MockResponse([
                'engagementId' => null,
            ]),
        ]);

        $application = Models\Application::factory()->owned(
            User::factory()->create([
                'username' => 'testing.user',
                'mycrm_id' => 'partner-reference',
            ])
        )->withPrimaryIndividualApplicant()->create();

        /** @var \App\Models\Application\Group */
        $application->group()->associate(
            Group::factory()->canOwnApplications()->shouldCreateEngagements()->create()
        )->save();

        CreateEngagementForApplication::dispatch($application);

        Saloon::assertSent(CreateEngagementWithPersonRequest::class);

        expect($application->fresh())->engagement_external_reference->toBeNull();
    })->throws(RuntimeException::class);

    it('does not create engagement if the owner group is not enabled', function (Models\Application $application) {
        $application->group()->associate(
            Group::factory()->canOwnApplications()->shouldNotCreateEngagements()->create()
        );

        CreateEngagementForApplication::dispatch($application);

        expect($application->fresh())->engagement_external_reference->toBeNull();

        Saloon::assertNothingSent();
    })->with([
        'Individual' => [
            fn () => Models\Application::factory()->owned()->withIndividualLead()->create(),
        ],
        'Company' => [
            fn () => Models\Application::factory()->owned()->withCompanyLead()->create(),
        ],
        'Trust' => [
            fn () => Models\Application::factory()->owned()->withTrustLead()->create(),
        ],
        'Partnership' => [
            fn () => Models\Application::factory()->owned()->withPartnershipLead()->create(),
        ],
    ]);

    it('does not create engagement if mycrm id is not set', function () {
        config(['services.mycrm.sync_enabled' => true]);

        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/auth_request'),
            CreateEngagementWithPersonRequest::class => new MockResponse([
                'engagementId' => null,
            ]),
        ]);

        $application = Models\Application::factory()->owned(
            User::factory()->create([
                'username' => 'viancs.testing',
                'mycrm_id' => null,
            ])
        )->withIndividualLead()->withPrimaryIndividualApplicant()->create();

        /** @var \App\Models\Application\Group */
        $application->group()->associate(
            Group::factory()->canOwnApplications()->shouldCreateEngagements()->create()
        )->save();

        CreateEngagementForApplication::dispatch($application);

        Saloon::assertNotSent(CreateEngagementWithPersonRequest::class);

        expect($application->fresh())->engagement_external_reference->toBeNull();
    });

    it('does not create an engagement if the broker is not a nodificrm broker', function () {
        $application = Models\Application::factory()
            ->withIndividualLead()
            ->withPrimaryIndividualApplicant()
            ->create();

        $application->group()->associate(
            Group::factory()
                ->mycrm()
                ->create()
        )->save();

        CreateEngagementForApplication::dispatch($application);

        Saloon::assertNothingSent();
    });

    it('does not create an engagement if the broker is using a lender not on panel', function () {
        Saloon::fake([]);
        Queue::fake();

        $application = Models\Application::factory()->owned(
            User::factory()->create([
                'mycrm_id' => '123456',
            ])
        )->withLoan()->withPrimaryIndividualApplicant()->withIndividualLead()->create();

        $application->loan->actualLender()->associate(Models\Lender::factory()->offPanel()->create())->save();

        /** @var \App\Models\Application\Group */
        $application->group()->associate(
            Group::factory()->nodifiCrm()->canOwnApplications()->shouldCreateEngagements()->create()
        )->save();

        $application = $application->refresh();

        CreateEngagementForApplication::dispatch($application);

        Saloon::assertNothingSent();
    });

    it('ensures mycrm id stored in engagement external reference', function () {
        config(['services.mycrm.sync_enabled' => true]);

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

        CreateEngagementForApplication::dispatch($application);

        expect($application->fresh())->engagement_external_reference->toBe('Engagement-1234-AssetFinance');
    });

    it('does not create an engagement if external reference is not empty', function () {
        Saloon::fake([]);
        Queue::fake();

        ($application = Models\Application::factory()->owned(
            User::factory()->create([
                'username' => 'test.broker',
                'mycrm_id' => 'partner-reference',
            ])
        )->withCompanyLead()->withCompanyApplicant()->create([
            'engagement_external_reference' => 'test-engagement-id',
        ]))->group()->associate(
            Group::factory()->canOwnApplications()->nodifiCrm()->shouldCreateEngagements()->create()
        )->save();

        CreateEngagementForApplication::dispatch($application);

        Saloon::assertNothingSent();
    });
});
