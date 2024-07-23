<?php

use App\Models\Application as Models;
use App\Models\Application\Group;
use App\MyCRM\Connector\MyCRMConnector;
use App\MyCRM\Jobs\CreateEngagementForApplication;
use App\MyCRM\Requests\CreateIndividualAssetFinanceEngagement;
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
        $application = Models\Application::factory()->withIndividualLead()->create([
            'id' => '880331743933931520',
            'guid' => 'ec91cdc0-c63a-4aed-82e0-66e0468fcfc9',
        ]);

        expect(CreateIndividualAssetFinanceEngagement::fromApplication($application)->defaultBody())
            ->toMatchSnapshot()
            ->toMatchArray([
                'Title' => 'Consumer - Individual - Asset Finance',
                'NodifiApplicationId' => '880331743933931520',
                'NodifiApplicationGuid' => 'ec91cdc0-c63a-4aed-82e0-66e0468fcfc9',
                'ContactGroup' => [
                    'Persons' => [
                        [
                            'Email' => 'leo.mcgarry@westwing.test',
                            'Gender' => 'Unknown',
                            'Firstname' => 'Leopold',
                            'LastName' => 'McGarry',
                            'MobilePhone' => '0400123456',
                            'PreferredName' => 'Leopold McGarry',
                            'DateOfBirth' => '1970-01-01',
                            'Title' => '',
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

        ($application = Models\Application::factory()->owned(
            User::factory()->create(['username' => 'test.broker'])
        )->withIndividualLead()->create())->group()->associate(
            Group::factory()->canOwnApplications()->shouldCreateEngagements()->create()
        )->save();

        $response = MyCRMConnector::onBehalfOfUser('2435409')
            ->engagement()
            ->createIndividual($application);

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
        )->withIndividualLead()->create())->group()->associate(
            Group::factory()->canOwnApplications()->shouldCreateEngagements()->create()
        )->save();

        CreateEngagementForApplication::dispatch($application->lead);

        Saloon::assertSent(CreateIndividualAssetFinanceEngagement::class);

        expect($application->fresh())->source_external_reference->toBe('Engagement-1234-AssetFinance');
    });
});
