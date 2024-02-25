<?php

use App\Events\Application;
use App\Models\Application as Models;
use App\Models\Application\Group;
use App\MyCRM\Listeners\CreateEngagementForApplication;
use App\MyCRM\Requests\CreateIndividualAssetFinanceEngagement;
use App\User;
use Illuminate\Support\Facades\Event;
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

describe('Create engagement for application', function () {
    it('handles no partner from salesforce', function (array $query) {
        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new ClientCredentialsTokenFixture('mycrm/nodifi/auth_request'),
            CreateIndividualAssetFinanceEngagement::class => new MockResponse([
                'engagementId' => '1234',
            ]),
        ]);

        $this->mockForrest(function (MockInterface $mock) use ($query) {
            $mock
                ->shouldReceive('query')
                ->with("SELECT Partner_Contact_Reference_Number1__c FROM Relationship__c WHERE Nodifi_Username__c = 'test.broker'")
                ->andReturn($query);
        }, 'forrest.levin');

        $application = Models\Application::factory()->owned(
            User::factory()->create(['username' => 'test.broker'])
        )->withIndividualLead()->create();
        $application->group()->associate(
            Group::factory()->canOwnApplications()->shouldCreateEngagements()->create()
        );

        app(CreateEngagementForApplication::class)->handle(
            event: new Application\Created($application)
        );

        Saloon::assertNothingSent(CreateIndividualAssetFinanceEngagement::class);

        expect($application->fresh())->source_external_reference->toBeNull();
    })->throws(RuntimeException::class)->with([
        'Empty response' => [
            [
                'totalSize' => 1,
                [
                    'records' => [
                        [
                            'Partner_Contact_Reference_Number1__c' => 'a result',
                        ],
                    ],
                ],
            ],
        ],
        'Null partner reference' => [
            [
                'totalSize' => 1,
                [
                    'records' => [
                        [
                            'Partner_Contact_Reference_Number1__c' => 'a result',
                        ],
                    ],
                ],
            ],
        ],
        'No query response' => [
            [],
        ],
        'No query results' => [
            [
                'totalSize' => 0,
            ],
        ],
        'Too many query results' => [
            [
                'totalSize' => 2,
            ],
        ],
    ]);

    it('handles failure creating asset finance engagement', function () {
        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new ClientCredentialsTokenFixture('mycrm/nodifi/auth_request'),
            CreateIndividualAssetFinanceEngagement::class => new MockResponse(status: 400),
        ]);

        $this->mockForrest(function (MockInterface $mock) {
            $mock
                ->shouldReceive('query')
                ->with("SELECT Id FROM Relationship__c WHERE Nodifi_Username__c = 'testing.user'")
                ->andReturn([
                    [
                        'totalSize' => 1,
                        [
                            'records' => [
                                [
                                    'Id' => 'partner-reference',
                                ],
                            ],
                        ],
                    ],
                ]);

            $mock->shouldReceive('sobjects')->once()->andReturn([
                'Partner_Contact_Reference_Number1__c' => 'partner-reference',
            ]);
        });

        $application = Models\Application::factory()->owned(
            User::factory()->create(['username' => 'testing.user'])
        )->withPrimaryIndividualApplicant()->create();

        /** @var \App\Models\Application\Group */
        $application->group()->associate(
            Group::factory()->canOwnApplications()->shouldCreateEngagements()->create()
        );

        app(CreateEngagementForApplication::class)->handle(
            event: new Application\Created($application)
        );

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

        $this->mockForrest(function (MockInterface $mock) {
            $mock
                ->shouldReceive('query')
                ->with("SELECT Id FROM Relationship__c WHERE Nodifi_Username__c = 'testing.user'")
                ->andReturn([
                    [
                        'totalSize' => 1,
                        [
                            'records' => [
                                [
                                    'Id' => 'partner-reference',
                                ],
                            ],
                        ],
                    ],
                ]);

            $mock->shouldReceive('sobjects')->once()->andReturn([
                'Partner_Contact_Reference_Number1__c' => 'partner-reference',
            ]);
        });

        $application = Models\Application::factory()->owned(
            User::factory()->create(['username' => 'testing.user'])
        )->withPrimaryIndividualApplicant()->create();

        /** @var \App\Models\Application\Group */
        $application->group()->associate(
            Group::factory()->canOwnApplications()->shouldCreateEngagements()->create()
        );

        app(CreateEngagementForApplication::class)->handle(
            event: new Application\Created($application)
        );

        Saloon::assertSent(CreateIndividualAssetFinanceEngagement::class);

        expect($application->fresh())->source_external_reference->toBeNull();
    })->throws(RuntimeException::class);

    // This asserts the listener dispatches a job, not that the job was executed
    it('dispatches job when an application is created', function ($application) {
        Event::fake();

        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()->owned()->withPrimaryIndividualApplicant()->create();

        event(new Application\Created($application));

        Event::assertListening(Application\Created::class, CreateEngagementForApplication::class);
    })->with([
        'Individual' => [
            fn () => Models\Application::factory()->owned()->withPrimaryIndividualApplicant()->create(),
        ],
        'Company' => [
            fn () => Models\Application::factory()->owned()->withCompanyApplicant()->create(),
        ],
        'Trust' => [
            fn () => Models\Application::factory()->owned()->withTrustApplicant()->create(),
        ],
        'Partnership' => [
            fn () => Models\Application::factory()->owned()->withPartnershipApplicant()->create(),
        ],
    ]);

    it('does not create engagement if the owner group is not enabled', function (Models\Application $application) {
        $application->group()->associate(
            Group::factory()->canOwnApplications()->shouldNotCreateEngagements()->create()
        );

        app(CreateEngagementForApplication::class)->handle(
            event: new Application\Created($application)
        );

        expect($application->fresh())->source_external_reference->toBeNull();

        Saloon::assertNothingSent();
    })->with([
        'Individual' => [
            fn () => Models\Application::factory()->owned()->withPrimaryIndividualApplicant()->create(),
        ],
        'Company' => [
            fn () => Models\Application::factory()->owned()->withCompanyApplicant()->create(),
        ],
        'Trust' => [
            fn () => Models\Application::factory()->owned()->withTrustApplicant()->create(),
        ],
        'Partnership' => [
            fn () => Models\Application::factory()->owned()->withPartnershipApplicant()->create(),
        ],
    ]);

    it('does not create engagement if there is no lead', function (Models\Application $application) {
        $application->group()->associate(
            Group::factory()->canOwnApplications()->shouldCreateEngagements()->create()
        );

        app(CreateEngagementForApplication::class)->handle(
            event: new Application\Created($application)
        );

        expect($application->fresh())->source_external_reference->toBeNull();

        Saloon::assertNothingSent();
    })->with([
        'Individual' => [
            fn () => Models\Application::factory()->owned()->withPrimaryIndividualApplicant()->create(),
        ],
        'Company' => [
            fn () => Models\Application::factory()->owned()->withCompanyApplicant()->create(),
        ],
        'Trust' => [
            fn () => Models\Application::factory()->owned()->withTrustApplicant()->create(),
        ],
        'Partnership' => [
            fn () => Models\Application::factory()->owned()->withPartnershipApplicant()->create(),
        ],
    ]);
});
