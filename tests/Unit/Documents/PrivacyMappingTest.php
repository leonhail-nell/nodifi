<?php

declare(strict_types=1);

namespace Tests\Unit\Documents;

use App\Documents\Actions\PrivacyForApplicant;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\MyCRM\Requests\Brokers\GetBrokerLicenseRequest;
use App\MyCRM\Requests\Brokers\GetBrokerTopLendersRequest;
use App\User;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Saloon\Laravel\Facades\Saloon;
use Tests\Concerns\MocksForrest;
use Tests\MyCrmFixture;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MocksForrest::class,
)->group(
    'DocumentGeneration',
    'DocumentGeneration-PrivacyDisclosure'
);

/**
 * These tests interact with SalesForce with "live" (test) data that
 * can be modified at any time during manual testing. As such, we
 * skip running these tests if the SalesForce API is disabled.
 */
beforeEach(function () {
    $this->travelTo('2017-06-15');
});

it('gets data from mycrm to generate a privacy disclosure', function () {
    Saloon::fake([
        GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/auth_request'),
        GetBrokerLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license'),
        GetBrokerTopLendersRequest::class => MockResponse::fixture('mycrm/nodifi/top_lenders'),
    ]);

    $group = Group::factory()->create([
        'name' => 'Bobs Finance House Pty Ltd',
        'abn' => '22233445566',
        'address' => '123 Main Street, ADELAIDE SA 5000 Australia',
        'phone' => '1300 000 000',
    ]);

    $user = User::factory()->create([
        'username' => 'PLAN.070545',
        'mycrm_id' => '123456',
        'default_group_id' => $group->id,
    ]);

    $group->users()->attach($user);

    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => $user->id,
        'group_id' => $group->id,
    ]);

    $privacy = (new PrivacyForApplicant())($application->primaryApplicant())->data();

    unset($privacy['logoPath']);
    unset($privacy['lenders']);
    expect($privacy)->toEqualCanonicalizing([
        'currentDate' => '15-06-2017',
        'partnerLegalEntityName' => 'Bobs Finance House Pty Ltd',
        'partnerAbn' => '22233445566',
        'partnerFullAddress' => '123 Main Street, ADELAIDE SA 5000 Australia',
        'partnerPhone' => '1300 000 000',
        'customerName' => 'Jane Smith',
        'customerSignature' => '[[s|1]]',
        'dateSigned' => '[[d|1]]',
        'isCommercial' => false,
    ]);
});
