<?php

declare(strict_types=1);

namespace Tests\Unit\Documents;

use App\Data\Groups\GroupSettingsData;
use App\Documents\Actions\CreditGuideAndQuote;
use App\Documents\Exceptions\DocumentGenerationFailed;
use App\Features\DocumentDataViaMyCRM;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\MyCRM\Requests\Brokers\GetBrokerLicenseRequest;
use App\MyCRM\Requests\Brokers\GetBrokerTopLendersRequest;
use App\User;
use Illuminate\Support\Facades\Date;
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
    'Slow',
    'DocumentGeneration',
    'DocumentGeneration-CreditGuide'
);

beforeEach(function () {
    Date::setTestNow('2024-01-10');
});

it('maps a partner that is a credit representative', function () {
    $this->mockPartnerLookup('partner_credit_rep', 'PLAN.070543', 'a4F9p00000b7kqQEAQ', 'a489p0000006G8XAAU');

    $user = User::factory()->create(['username' => 'PLAN.070543']);
    $user->userSetting->update(['can_use_document_data_via_mycrm' => false]);
    $application = Application::factory()->consumerIndividual()->create(['owner_user_id' => $user->id]);

    $creditGuideAndQuote = app(CreditGuideAndQuote::class)($application->primaryApplicant())->data();

    unset($creditGuideAndQuote['logoPath']);

    expect($creditGuideAndQuote)->toMatchSnapshot();
});

it('maps an introducer that is a credit rep of a licensee', function () {
    $this->mockPartnerLookup('introducer_credit_rep_of_licensee', 'PLAN.070541', 'a4F9p00000b7fh8EAA', 'a489p0000006FyrAAE');

    $user = User::factory()->create(['username' => 'PLAN.070541']);
    $user->userSetting->update(['can_use_document_data_via_mycrm' => false]);
    $application = Application::factory()->consumerIndividual()->create(['owner_user_id' => $user->id]);

    $creditGuideAndQuote = app(CreditGuideAndQuote::class)($application->primaryApplicant())->data();

    unset($creditGuideAndQuote['logoPath']);

    expect($creditGuideAndQuote)->toMatchSnapshot();
});

it('maps an introducer that is an employee of a credit licensee', function () {
    $this->mockPartnerLookup('introducer_employee_of_licensee', 'PLAN.070545', 'a4F9p00000b7k4DEAQ', 'a489p0000006FyrAAE');

    $user = User::factory()->create(['username' => 'PLAN.070545']);
    $user->userSetting->update(['can_use_document_data_via_mycrm' => false]);
    $application = Application::factory()->consumerIndividual()->create(['owner_user_id' => $user->id]);

    $creditGuideAndQuote = app(CreditGuideAndQuote::class)($application->primaryApplicant())->data();

    unset($creditGuideAndQuote['logoPath']);

    expect($creditGuideAndQuote)->toMatchSnapshot();
});

it('gets data from mycrm and generates a credit guide and quote', function () {
    Feature::define(DocumentDataViaMyCRM::class, true);

    Saloon::fake([
        GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/auth_request'),
        GetBrokerLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license'),
        GetBrokerTopLendersRequest::class => MockResponse::fixture('mycrm/nodifi/top_lenders'),
    ]);

    $group = Group::factory()->withTopSixLenders()->create([
        'name' => 'Bobs Finance House Pty Ltd',
        'abn' => '22233445566',
        'address' => '123 Main Street, ADELAIDE SA 5000 Australia',
        'phone' => '1300 000 000',
    ]);

    $user = User::factory()->create([
        'first_name' => 'Jane',
        'last_name' => 'Smith',
        'phone' => '0404000000',
        'email' => 'jane@bobsfinancehouse.net.au',
        'username' => 'PLAN.070545',
        'mycrm_id' => '123456',
        'default_group_id' => $group->id,
    ]);

    $group->users()->attach($user);

    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => $user->id,
        'group_id' => $group->id,
    ]);

    $creditGuideAndQuote = app(CreditGuideAndQuote::class)($application->primaryApplicant())->data();

    unset($creditGuideAndQuote['logoPath']);

    expect($creditGuideAndQuote)->toMatchSnapshot();
});

it('throws if top six lenders not set on user', function () {
    Feature::define(DocumentDataViaMyCRM::class, true);

    Saloon::fake([
        GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/auth_request'),
        GetBrokerLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license'),
        GetBrokerTopLendersRequest::class => MockResponse::fixture('mycrm/nodifi/top_lenders'),
    ]);

    $user = User::factory()->create([
        'first_name' => 'Jane',
        'last_name' => 'Smith',
        'phone' => '0404000000',
        'email' => 'jane@bobsfinancehouse.net.au',
        'username' => 'PLAN.070545',
        'mycrm_id' => '123456',
    ]);

    $group = tap(Group::factory()->create([
        'name' => 'Bobs Finance House Pty Ltd',
        'abn' => '22233445566',
        'address' => '123 Main Street, ADELAIDE SA 5000 Australia',
        'phone' => '1300 000 000',
    ]), fn (Group $group) => $group->users()->attach($user));

    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => $user->id,
        'group_id' => $group->id,
    ]);

    app(CreditGuideAndQuote::class)->__invoke($application->primaryApplicant())->data();
})->expectException(DocumentGenerationFailed::class);

it('throws if not all top six lenders are set', function () {
    Feature::define(DocumentDataViaMyCRM::class, true);

    Saloon::fake([
        GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/auth_request'),
        GetBrokerLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license'),
        GetBrokerTopLendersRequest::class => MockResponse::fixture('mycrm/nodifi/top_lenders'),
    ]);

    $user = User::factory()->create([
        'first_name' => 'Jane',
        'last_name' => 'Smith',
        'phone' => '0404000000',
        'email' => 'jane@bobsfinancehouse.net.au',
        'username' => 'PLAN.070545',
        'mycrm_id' => '123456',
    ]);

    $group = tap(Group::factory()->create([
        'name' => 'Bobs Finance House Pty Ltd',
        'abn' => '22233445566',
        'address' => '123 Main Street, ADELAIDE SA 5000 Australia',
        'phone' => '1300 000 000',
        'settings' => GroupSettingsData::fromArray([
            'lenders' => [
                'topSix' => [
                    'Commonwealth Bank',
                ],
            ],
        ]),
    ]), fn (Group $group) => $group->users()->attach($user));

    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => $user->id,
        'group_id' => $group->id,
    ]);

    app(CreditGuideAndQuote::class)->__invoke($application->primaryApplicant())->data();
})->expectException(DocumentGenerationFailed::class);
