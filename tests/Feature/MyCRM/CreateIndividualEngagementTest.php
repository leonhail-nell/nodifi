<?php

use App\Box\Jobs\CreateFoldersForApplication;
use App\Models\Application as Models;
use App\Models\Application\Group;
use App\MyCRM\Data\Engagements\CreateEngagementWithPersonData;
use App\MyCRM\Jobs\CreateEngagementForApplication;
use App\MyCRM\MyCrm;
use App\MyCRM\Requests\Engagements\CreateEngagementWithPersonRequest;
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

describe('Create individual applicant engagement', function () {
    it('transforms an individual application to create engagement request', function () {
        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()
            ->withPrimaryIndividualApplicant()
            ->create([
                'id' => '880331743933931520',
                'guid' => 'ec91cdc0-c63a-4aed-82e0-66e0468fcfc9',
            ]);

        expect(CreateEngagementWithPersonData::fromApplication($application)->toArray())
            ->toMatchArray([
                'title' => 'Consumer - Individual - Asset Finance',
                'nodifiApplicationId' => '880331743933931520',
                'nodifiApplicationGuid' => 'ec91cdc0-c63a-4aed-82e0-66e0468fcfc9',
                'contactGroup' => [
                    'persons' => [
                        [
                            'email' => 'leo.mcgarry@westwing.test',
                            'firstName' => 'Leopold',
                            'middleName' => '',
                            'lastName' => 'McGarry',
                            'mobilePhone' => '0400123456',
                            'preferredName' => null,
                            'dateOfBirth' => null,
                            'title' => null,
                            'gender' => 'Unknown',
                            'consentOptions' => [
                                'consentMarketing' => false,
                                'electronicMessaging' => false,
                                'privacyActSigned' => false,
                                'thirdPartyDisclosure' => false,
                            ],
                        ],
                    ],
                ],
            ]);
    });

    it('creates an individual engagement in mycrm', function () {
        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/create_individual_engagement_auth'),
            CreateEngagementWithPersonRequest::class => MockResponse::fixture('mycrm/nodifi/create_individual_engagement'),
        ]);

        ($application = Models\Application::factory()->owned(
            User::factory()->create(['username' => 'test.broker'])
        )->withPrimaryIndividualApplicant()->create())->group()->associate(
            Group::factory()->canOwnApplications()->shouldCreateEngagements()->create()
        )->save();

        $response = app(MyCrm::class)->onBehalfOfUser(2435409)
            ->engagements()
            ->createWithPerson(CreateEngagementWithPersonData::fromApplication($application));

        expect($response)->getResponse()->ok()->toBeTrue();

        expect($response)
            ->engagementId->toBe(22901)
            ->contact->familyId->toBe(8589369)
            ->contact->people->{0}->id->toBe(10754193);
    });

    it('dispatches correct request for an individual application', function () {
        Queue::fake([
            SyncApplicationToNodifiCrm::class,
            SyncTRODataToNodifiCrm::class,
            CreateFoldersForApplication::class,
        ]);

        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new MockResponse([
                'access_token' => 'REDACTED',
            ]),
            CreateEngagementWithPersonRequest::class => new MockResponse([
                'engagementId' => '1234',
                'contactGroup' => [
                    'familyId' => '2345',
                    'persons' => [
                        ['clientId' => '3456'],
                    ],
                ],
            ]),
        ]);

        ($application = Models\Application::factory()->owned(
            User::factory()->create([
                'username' => 'test.broker',
                'mycrm_id' => 'partner-reference',
            ])
        )->withLoan()->withIndividualLead()->withPrimaryIndividualApplicant()->create())->group()->associate(
            Group::factory()->canOwnApplications()->nodifiCrm()->shouldCreateEngagements()->create()
        )->save();

        $application->loan->actualLender()->associate(Models\Lender::factory()->onPanel()->create())->save();
        $application->loan->refresh();

        CreateEngagementForApplication::dispatch($application->lead);

        Saloon::assertSent(CreateEngagementWithPersonRequest::class);

        expect($application->fresh())->engagement_external_reference->toBe('Engagement-1234-AssetFinance');
    });

    it('transforms a sole trader application to create engagement request', function () {
        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()->commercialIndividual()->create([
            'id' => '950197358750326784',
            'guid' => 'a96225ed-7042-4630-ad53-c7bebf4adb37',
        ]);

        $application->primaryApplicant()->update([
            'email' => 'johnsmith@emailaddress.com',
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'middle_name' => '',
            'mobile_phone' => '0413688492',
        ]);

        expect(CreateEngagementWithPersonData::fromApplication($application->fresh())->toArray())
            ->toMatchArray([
                'title' => 'Commercial - Sole Trader - Asset Finance',
                'nodifiApplicationId' => '950197358750326784',
                'nodifiApplicationGuid' => 'a96225ed-7042-4630-ad53-c7bebf4adb37',
                'contactGroup' => [
                    'persons' => [
                        [
                            'email' => 'johnsmith@emailaddress.com',
                            'gender' => 'Unknown',
                            'firstName' => 'Jane',
                            'middleName' => '',
                            'lastName' => 'Smith',
                            'mobilePhone' => '0413688492',
                            'preferredName' => null,
                            'title' => null,
                            'dateOfBirth' => null,
                            'consentOptions' => [
                                'consentMarketing' => false,
                                'electronicMessaging' => false,
                                'privacyActSigned' => false,
                                'thirdPartyDisclosure' => false,
                            ],
                        ],
                    ],
                ],
            ]);
    });

    it('creates an individual engagement for sole trader in mycrm', function () {
        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/create_individual_engagement_sole_trader_auth'),
            CreateEngagementWithPersonRequest::class => MockResponse::fixture('mycrm/nodifi/create_individual_engagement_sole_trader'),
        ]);

        ($application = Models\Application::factory()->owned(
            User::factory()->create(['username' => 'test.broker'])
        )->commercialIndividual()->create())->group()->associate(
            Group::factory()->canOwnApplications()->shouldCreateEngagements()->create()
        )->save();

        $response = app(MyCrm::class)->onBehalfOfUser('2435409')
            ->engagements()
            ->createWithPerson(CreateEngagementWithPersonData::fromApplication($application));

        expect($response)->getResponse()->ok()->toBeTrue();

        expect($response)
            ->engagementId->toBe(22902)
            ->contact->familyId->toBe(8589370)
            ->contact->people->{0}->id->toBe(10754194);
    });

    it('transforms a PAYG chattel mortgage application to create engagement request', function () {
        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()->commercialPaygChattelMortgage()->create([
            'id' => '217478947179565056',
            'guid' => 'a96225ed-7042-4630-ad53-c7bebf4adb37',
        ]);

        $application->primaryApplicant()->update([
            'email' => 'mickeymousehere@disneytest.com',
            'first_name' => 'Mickey',
            'last_name' => 'Mouse',
            'middle_name' => '',
            'mobile_phone' => '0412345678',
        ]);

        expect(CreateEngagementWithPersonData::fromApplication($application)->toArray())
            ->toMatchArray([
                'title' => 'Commercial - PAYG Chattel Mortgage - Asset Finance',
                'nodifiApplicationId' => '217478947179565056',
                'nodifiApplicationGuid' => 'a96225ed-7042-4630-ad53-c7bebf4adb37',
                'contactGroup' => [
                    'persons' => [
                        [
                            'email' => 'mickeymousehere@disneytest.com',
                            'gender' => 'Unknown',
                            'firstName' => 'Mickey',
                            'middleName' => '',
                            'lastName' => 'Mouse',
                            'mobilePhone' => '0412345678',
                            'title' => null,
                            'preferredName' => null,
                            'dateOfBirth' => null,
                            'consentOptions' => [
                                'consentMarketing' => false,
                                'electronicMessaging' => false,
                                'privacyActSigned' => false,
                                'thirdPartyDisclosure' => false,
                            ],
                        ],
                    ],
                ],
            ]);
    });

    it('creates an individual engagement for PAYG chattel mortgage in mycrm', function () {
        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/create_individual_engagement_payg_chattel_mortgage_auth'),
            CreateEngagementWithPersonRequest::class => MockResponse::fixture('mycrm/nodifi/create_individual_engagement_payg_chattel_mortgage'),
        ]);

        ($application = Models\Application::factory()->owned(
            User::factory()->create(['username' => 'test.broker'])
        )->commercialPaygChattelMortgage()->create())->group()->associate(
            Group::factory()->canOwnApplications()->shouldCreateEngagements()->create()
        )->save();

        $response = app(MyCrm::class)->onBehalfOfUser('2435409')
            ->engagements()
            ->createWithPerson(CreateEngagementWithPersonData::fromApplication($application));

        expect($response)->getResponse()->ok()->toBeTrue();

        expect($response)
            ->engagementId->toBe(22904)
            ->contact->familyId->toBe(8589372)
            ->contact->people->{0}->id->toBe(10754195);
    });
});
