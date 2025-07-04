<?php

declare(strict_types=1);

use App\Enablement\Actions\GetBrokerDetails;
use App\Models\Application\Application;
use App\MyCRM\Requests\Brokers\GetBrokerLicenseRequest;
use App\MyCRM\Requests\Brokers\GetBrokerTopLendersRequest;
use App\User;
use Illuminate\Testing\Assert;
use Laravel\Passport\Passport;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Tests\MyCrmFixture;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(GetBrokerDetails::class, function () {
    it('gets brokers data from myCRM', function () {
        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/auth_request'),
            GetBrokerLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license'),
            GetBrokerTopLendersRequest::class => MockResponse::fixture('mycrm/nodifi/top_lenders'),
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
