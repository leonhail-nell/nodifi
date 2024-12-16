<?php

declare(strict_types=1);

use App\Enablement\Actions\GetBrokerDetails;
use App\Http\Controllers\SalesforceDataController;
use App\Models\Application\Application;
use App\MyCRM\Requests\GetCreditLicenseRequest;
use App\MyCRM\Requests\GetTopLendersRequest;
use App\User;
use Illuminate\Testing\Assert;
use Laravel\Passport\Passport;
use Mockery\MockInterface;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Tests\Fakes\Fixtures\ClientCredentialsTokenFixture;
use Tests\Fakes\Nodifi\Salesforce\FakeSalesforceController;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(GetBrokerDetails::class, function () {
    it('gets brokers data from salesforce', function () {
        $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

        /** @var \App\User $user */
        Passport::actingAs($user = User::factory()->active()->create([
            'username' => 'testing.bidbroker.065099',
        ]));

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->consumerIndividual()->create([
            'owner_user_id' => $user->id,
        ]);

        $user->userSetting->update([
            'can_use_document_data_via_mycrm' => false,
        ]);

        /** @var \App\Enablement\Data\BrokerDetailsData */
        $brokerDetails = app(GetBrokerDetails::class)->__invoke(
            application: $application
        );

        Assert::assertEquals($brokerDetails->name, 'TestCompany-Contact');
        Assert::assertEquals($brokerDetails->brokerGroup->name, 'Test Partner');
        Assert::assertEquals($brokerDetails->brokerGroup->fullAddress, '1/262 Marion Road, Netley SA 5037');
        Assert::assertEquals($brokerDetails->brokerGroup->creditAuthDetails, null);
        Assert::assertEquals($brokerDetails->brokerGroup->abn, '12345678901');
        Assert::assertEquals($brokerDetails->brokerGroup->creditType, 'Yes');
        Assert::assertEquals($brokerDetails->brokerGroup->legalEntityName, '');
        Assert::assertEquals($brokerDetails->licensee->name, 'Test Partner');
        Assert::assertEquals($brokerDetails->licensee->fullAddress, '1/262 Marion Road, Netley SA 5037');
        Assert::assertEquals($brokerDetails->licensee->abn, null);
        Assert::assertEquals($brokerDetails->licensee->email, null);
        Assert::assertEquals($brokerDetails->licensee->number, 'Test License Number');
    });

    it('gets brokers data from myCRM', function () {
        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new ClientCredentialsTokenFixture('mycrm/nodifi/auth_request'),
            GetCreditLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license'),
            GetTopLendersRequest::class => MockResponse::fixture('mycrm/nodifi/top_lenders'),
        ]);

        /** @var \App\User $user */
        Passport::actingAs($user = User::factory()->active()->create([
            'first_name' => 'Junior',
            'last_name' => 'Johns',
            'username' => 'testing.bidbroker.065099',
            'mycrm_id' => '123456',
        ]));

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->consumerIndividual()->create([
            'owner_user_id' => $user->id,
        ]);

        $user->userSetting->update([
            'can_use_document_data_via_mycrm' => true,
        ]);

        $application->group->update([
            'name' => 'Nodifi',
            'abn' => '63605295234',
        ]);

        /** @var \App\Enablement\Data\BrokerDetailsData */
        $brokerDetails = app(GetBrokerDetails::class)->__invoke(
            application: $application
        );

        Assert::assertEquals($brokerDetails->name, 'Junior Johns');
        Assert::assertEquals($brokerDetails->brokerGroup->name, 'Nodifi');
        Assert::assertEquals($brokerDetails->brokerGroup->fullAddress, null);
        Assert::assertEquals($brokerDetails->brokerGroup->creditAuthDetails, '475676');
        Assert::assertEquals($brokerDetails->brokerGroup->abn, '63605295234');
        Assert::assertEquals($brokerDetails->brokerGroup->creditType, '');
        Assert::assertEquals($brokerDetails->brokerGroup->legalEntityName, 'Nodifi');
        Assert::assertEquals($brokerDetails->licensee->name, 'Entourage Finance Pty Ltd');
        Assert::assertEquals($brokerDetails->licensee->fullAddress, 'Level 5, 9-11 Cremorne St, Cremorne VIC 3121');
        Assert::assertEquals($brokerDetails->licensee->abn, '63605295234');
        Assert::assertEquals($brokerDetails->licensee->email, 'damien@entourage.com.au');
        Assert::assertEquals($brokerDetails->licensee->number, '475676');
    });

    it('throws if broker data is not returned from salesforce', function () {
        $this->instance(
            SalesforceDataController::class,
            Mockery::mock(SalesforceDataController::class, function (MockInterface $mock) {
                $mock->shouldReceive('getBrokerId')->andReturn(null);
                $mock->shouldReceive('fetchBrokerContactById')->andReturn([0 => (object) ['Id' => '123']]);
                $mock->shouldReceive('fetchReferralCompanyContactById')->andReturn([]);
            })
        );

        /** @var \App\User $user */
        Passport::actingAs($user = User::factory()->active()->create([
            'username' => 'testing.bidbroker',
        ]));

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->consumerIndividual()->create([
            'owner_user_id' => $user->id,
        ]);

        $user->userSetting->update([
            'can_use_document_data_via_mycrm' => false,
        ]);

        app(GetBrokerDetails::class)->__invoke(
            application: $application
        );
    })->throws(RuntimeException::class, 'Broker data not found for application');

    it('throws if broker data is not returned from mycrm', function () {
        /** @var \App\User $user */
        Passport::actingAs($user = User::factory()->active()->create([
            'username' => 'testing.bidbroker.065099',
        ]));

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->consumerIndividual()->create([
            'owner_user_id' => $user->id,
        ]);

        $user->userSetting->update([
            'can_use_document_data_via_mycrm' => true,
        ]);

        app(GetBrokerDetails::class)->__invoke(
            application: $application
        );
    })->throws(RuntimeException::class, 'Broker ID does not exist for application');
});
