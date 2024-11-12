<?php

use App\Models\Application as Models;
use App\Models\Application\Group;
use App\MyCRM\Jobs\CreateEngagementForApplication;
use App\MyCRM\Requests\CreateIndividualAssetFinanceEngagement;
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

describe('Create engagement for application', function () {
    it('handles failure creating asset finance engagement', function () {
        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new ClientCredentialsTokenFixture('mycrm/nodifi/auth_request'),
            CreateIndividualAssetFinanceEngagement::class => new MockResponse(status: 400),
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

        CreateEngagementForApplication::dispatch($application->lead);

        Saloon::assertSent(CreateIndividualAssetFinanceEngagement::class);

        expect($application->fresh())->source_external_reference->toBeNull();
    })->throws(RuntimeException::class);

    it('handles empty engagement id', function () {
        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new ClientCredentialsTokenFixture('mycrm/nodifi/auth_request'),
            CreateIndividualAssetFinanceEngagement::class => new MockResponse([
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

        CreateEngagementForApplication::dispatch($application->lead);

        Saloon::assertSent(CreateIndividualAssetFinanceEngagement::class);

        expect($application->fresh())->source_external_reference->toBeNull();
    })->throws(RuntimeException::class);

    it('does not create engagement if the owner group is not enabled', function (Models\Application $application) {
        $application->group()->associate(
            Group::factory()->canOwnApplications()->shouldNotCreateEngagements()->create()
        );

        CreateEngagementForApplication::dispatch($application->lead);

        expect($application->fresh())->source_external_reference->toBeNull();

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

    it('does not create engagement if there is no application', function (Models\Lead $lead) {
        CreateEngagementForApplication::dispatch($lead);

        Saloon::assertNothingSent();
    })->with([
        'Individual' => [
            fn () => Models\Lead::factory()->withoutApplication()->consumerIndividual()->create(),
        ],
        'Company' => [
            fn () => Models\Lead::factory()->withoutApplication()->commercialCompany()->create(),
        ],
        'Trust - Individual' => [
            fn () => Models\Lead::factory()->withoutApplication()->commercialTrustIndividualTrustee()->create(),
        ],
        'Trust - Company' => [
            fn () => Models\Lead::factory()->withoutApplication()->commercialTrustCompanyTrustee()->create(),
        ],
        'Partnership' => [
            fn () => Models\Lead::factory()->withoutApplication()->commercialPartnership()->create(),
        ],
    ]);

    it('does not create engagement if mycrm id is not set', function () {
        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new ClientCredentialsTokenFixture('mycrm/nodifi/auth_request'),
            CreateIndividualAssetFinanceEngagement::class => new MockResponse([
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

        CreateEngagementForApplication::dispatch($application->lead);

        Saloon::assertNotSent(CreateIndividualAssetFinanceEngagement::class);

        expect($application->fresh())->source_external_reference->toBeNull();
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

        CreateEngagementForApplication::dispatch($application->lead);

        Saloon::assertNothingSent();
    });
});
