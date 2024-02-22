<?php

use App\Events\Application;
use App\Models\Application as Models;
use App\Models\Application\Group;
use App\MyCRM\Listeners\CreateEngagementForApplication;
use App\MyCRM\Requests\CreateIndividualAssetFinanceEngagement;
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

describe('Create individual applicant engagement', function () {
    it('transforms an individual application to create engagement request', function () {
        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()->withPrimaryIndividualApplicant()->create([
            'id' => '880331743933931520',
            'guid' => 'ec91cdc0-c63a-4aed-82e0-66e0468fcfc9',
        ]);

        CalculationEngine::calculateValuesInApplication($application);

        expect(CreateIndividualAssetFinanceEngagement::fromApplication($application)->defaultBody())
            ->toMatchSnapshot()
            ->toMatchArray([
                'Title' => 'Consumer - Individual - Leopold McGarry',
                'NodifiApplicationId' => '880331743933931520',
                'NodifiApplicationGuid' => 'ec91cdc0-c63a-4aed-82e0-66e0468fcfc9',
                'ContactGroup' => [
                    'Persons' => [
                        [
                            'Email' => 'leo.mcgarry@westwing.test',
                            'Gender' => 'Male',
                            'Firstname' => 'Leopold',
                            'LastName' => 'McGarry',
                            'MobilePhone' => '0400123456',
                            'PreferredName' => 'Leopold McGarry',
                            'DateOfBirth' => '1948-02-05',
                            'Title' => 'Mr',
                        ],
                    ],
                ],
            ]);
    });

    it('creates an individual engagement in mycrm', function () {
        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new ClientCredentialsTokenFixture('mycrm/nodifi/auth_request'),
            CreateIndividualAssetFinanceEngagement::class => MockResponse::fixture('mycrm/nodifi/create_individual_engagement'),
        ]);

        $request = CreateIndividualAssetFinanceEngagement::make(
            userId: '2435409',
            applicationTitle: 'This is a test engagement',
            applicationId: '880325726262411264',
            applicationGuid: '8e30e935-8789-43f7-8620-52e4d7bf79d7',
            email: 'sam@samgreenwood.me',
            gender: 'Male',
            firstName: 'Sam',
            lastName: 'Greenwood',
            mobilePhone: '0423350768',
            preferredName: 'Sam',
            dateOfBirth: '1990-10-30',
            applicantTitle: 'Mr'
        );

        $response = $request->send();

        expect($response)->ok()->toBeTrue();

        expect($response->json())
            ->engagementId->toBe(3706)
            ->contactGroup->familyId->toBe(7809825)
            ->contactGroup->persons->{0}->clientId->toBe(9613827);
    });

    it('dispatches correct request for an individual application', function () {
        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new ClientCredentialsTokenFixture('mycrm/nodifi/auth_request'),
            CreateIndividualAssetFinanceEngagement::class => new MockResponse([
                'engagementId' => '1234',
            ]),
        ]);

        $this->mockForrest(function (MockInterface $mock) {
            $mock
                ->shouldReceive('query')
                ->with("SELECT Id FROM Relationship__c WHERE Nodifi_Username__c = 'test.broker'")
                ->andReturn([
                    'totalSize' => 1,
                    'records' => [
                        [
                            'Id' => 'relationship-id',
                        ],
                    ],
                ]);

            $mock->shouldReceive('sobjects')->with('Relationship__c/relationship-id')->andReturn([
                'Partner__c' => 'partner-id',
            ]);

            $mock->shouldReceive('sobjects')->with('Partner__c/partner-id')->andReturn([
                'Partner_Contact_Reference_Number1__c' => 'partner-reference',
            ]);
        }, 'forrest.levin');

        ($application = Models\Application::factory()->owned(
            User::factory()->create(['username' => 'test.broker'])
        )->withPrimaryIndividualApplicant()->create())->group()->associate(
            Group::factory()->canOwnApplications()->shouldCreateEngagements()->create()
        );

        app(CreateEngagementForApplication::class)->handle(
            event: new Application\Created($application)
        );

        Saloon::assertSent(CreateIndividualAssetFinanceEngagement::class);

        expect($application->fresh())->source_external_reference->toBe('Engagement-1234-AssetFinance');
    });
});
