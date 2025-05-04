<?php

declare(strict_types=1);

namespace Tests\Unit\Documents;

use App\Documents\Actions\PrivacyForApplicant;
use App\Features\DocumentDataViaMyCRM;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\MyCRM\Requests\Brokers\GetBrokerLicenseRequest;
use App\MyCRM\Requests\Brokers\GetBrokerTopLendersRequest;
use App\User;
use Laravel\Pennant\Feature;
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

it('maps partner that is a credit licensee', function () {
    $this->mockPartnerLookup('partner_credit_rep', 'PLAN.070543', 'a4F9p00000b7kqQEAQ', 'a489p0000006G8XAAU');

    /** @var \App\Models\Application\Application $application */
    $application = User::factory()->create(['username' => 'PLAN.070543'])->ownedApplications()->save(
        Application::factory()->consumerIndividual()->create()
    );

    $application->loan_writer->userSetting->update([
        'can_use_document_data_via_mycrm' => false,
    ]);

    $privacy = (new PrivacyForApplicant())($application->primaryApplicant())->data();

    unset($privacy['logoPath']);
    unset($privacy['lenders']);

    expect($privacy)->toEqualCanonicalizing([
        'currentDate' => '15-06-2017',
        'partnerAbn' => '9988778899',
        'customerName' => 'Jane Smith',
        'partnerLegalEntityName' => 'Janes Finance Pty Ltd',
        'partnerPhone' => '0400000000',
        'partnerFullAddress' => '123 Fake Street, ADELAIDE SA 5000 Australia',
        'customerSignature' => '[[s|1]]',
        'dateSigned' => '[[d|1]]',
    ]);
});

it('maps an introducer that is a credit rep of a license', function () {
    $this->mockPartnerLookup('introducer_credit_rep_of_licensee', 'PLAN.070541', 'a4F9p00000b7fh8EAA', 'a489p0000006FyrAAE');

    $user = User::factory()->create(['username' => 'PLAN.070541']);
    $application = Application::factory()->consumerIndividual()->create(['owner_user_id' => $user->id]);

    $application->loan_writer->userSetting->update([
        'can_use_document_data_via_mycrm' => false,
    ]);

    $privacy = (new PrivacyForApplicant())($application->primaryApplicant())->data();

    unset($privacy['logoPath']);
    unset($privacy['lenders']);

    expect($privacy)->toEqualCanonicalizing([
        'currentDate' => '15-06-2017',
        'partnerFullAddress' => '123 Main Street, ADELAIDE SA 5000 Australia',
        'partnerAbn' => '22233445566',
        'partnerLegalEntityName' => 'Bobs Finance House Pty Ltd',
        'customerName' => 'Jane Smith',
        'partnerPhone' => 'N/A',
        'customerSignature' => '[[s|1]]',
        'dateSigned' => '[[d|1]]',
    ]);
});

it('maps an introducer that is an employee of a credit license', function () {
    $this->mockPartnerLookup('introducer_employee_of_licensee', 'PLAN.070545', 'a4F9p00000b7k4DEAQ', 'a489p0000006FyrAAE');

    $user = User::factory()->create(['username' => 'PLAN.070545']);
    $application = Application::factory()->consumerIndividual()->create(['owner_user_id' => $user->id]);

    $application->loan_writer->userSetting->update([
        'can_use_document_data_via_mycrm' => false,
    ]);

    $privacy = (new PrivacyForApplicant())($application->primaryApplicant())->data();

    unset($privacy['logoPath']);
    unset($privacy['lenders']);

    expect($privacy)->toEqualCanonicalizing([
        'currentDate' => '15-06-2017',
        'partnerFullAddress' => '123 Main Street, ADELAIDE SA 5000 Australia',
        'partnerAbn' => '22233445566',
        'partnerLegalEntityName' => 'Bobs Finance House Pty Ltd',
        'customerName' => 'Jane Smith',
        'partnerPhone' => 'N/A',
        'customerSignature' => '[[s|1]]',
        'dateSigned' => '[[d|1]]',
    ]);
});

it('gets data from mycrm to generate a privacy disclosure', function () {
    Feature::define(DocumentDataViaMyCRM::class, true);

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
    ]);
});
