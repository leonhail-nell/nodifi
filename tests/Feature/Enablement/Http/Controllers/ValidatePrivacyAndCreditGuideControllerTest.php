<?php

declare(strict_types=1);

use App\Enablement\Http\Controllers\ValidatePrivacyAndCreditGuideController;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Person;
use App\MyCRM\Requests\GetCreditLicenseRequest;
use App\MyCRM\Requests\GetTopLendersRequest;
use App\User;
use Laravel\Passport\Passport;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Tests\Fakes\Fixtures\ClientCredentialsTokenFixture;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(ValidatePrivacyAndCreditGuideController::class, function () {
    beforeEach(function () {
        $this->user = User::factory()->withDefaultGroup([
            'abn' => '12345678910',
            'address' => '123 Fake Street, Adelaide SA 5000',
        ])->create([
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'phone' => '0404000000',
            'email' => 'jane@bobsfinancehouse.net.au',
            'username' => 'PLAN.070545',
            'mycrm_id' => '123456',
        ]);
    });

    it('authorises the endpoint', function () {
        $application = Application::factory()->commercialIndividual()->create([
            'owner_user_id' => ($this->resolveActor('user'))->id,
        ]);

        getJson(route('api.v2.applications.enablement.privacy-credit-guide.validate', [
            'application' => $application->guid,
            'person' => $application->primaryApplicant()->id,
        ]))->assertUnauthorized();
    });

    it('returns ok when all privacy data is available', function () {
        $group = tap(Group::factory()->create([
            'name' => 'Bobs burgers',
            'abn' => '2221232123',
            'address' => '123 Main Street, ADELAIDE SA 5000 Australia',
            'phone' => '1300 000 000',
        ]), fn (Group $group) => $group->users()->attach($this->user));

        /** @var Application $application */
        $application = Application::factory()->commercialIndividual()->create([
            'owner_user_id' => $this->user->id,
            'group_id' => $group->id,
        ]);

        Passport::actingAs($this->user);

        getJson(route('api.v2.applications.enablement.privacy-credit-guide.validate', [
            'application' => $application->guid,
            'person' => $application->primaryApplicant()->id,
        ]))
            ->assertOk();
    });

    it('returns error when privacy data is missing', function () {
        $group = tap(Group::factory()->create([
            'name' => '',
            'abn' => null,
            'address' => null,
            'phone' => null,
        ]), fn (Group $group) => $group->users()->attach($this->user));

        $this->user->forceFill([
            'default_group_id' => $group->id,
        ])->save();

        /** @var Application $application */
        $application = Application::factory()->commercialIndividual()->create([
            'owner_user_id' => $this->user->id,
            'group_id' => $group->id,
        ]);

        Passport::actingAs($this->user);

        getJson(route('api.v2.applications.enablement.privacy-credit-guide.validate', [
            'application' => $application->guid,
            'person' => $application->primaryApplicant()->id,
        ]))
            ->assertUnprocessable()
            ->assertValidationFields(
                'companyLegalEntityName',
                'companyAbn',
                'companyFullAddress',
            );
    });

    it('returns ok when all privacy and credit guide data is available', function () {
        Config::set('features.document_data_via_mycrm.enabled', true);

        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new ClientCredentialsTokenFixture('mycrm/nodifi/auth_request'),
            GetCreditLicenseRequest::class => MockResponse::make([
                'creditLicenseNumber' => '475676',
                'name' => 'Entourage Finance Pty Ltd',
                'companyNumber' => '605295234',
                'businessNumber' => '63605295234',
                'email' => 'damien@entourage.com.au',
                'phone' => '394211651',
                'address' => 'Level 5, 9-11 Cremorne St, Cremorne VIC 3121',
                'idrComplaintsOfficer' => 'LM Broker Services Complaints',
                'idrAddress' => 'GPO Box 5200, Sydney NSW 2001',
                'idrEmail' => 'resolutions@loanmarketgroup.com',
                'idrPhone' => '1800 763 486 (free call)',
                'creditRepresentativeNumber' => '',
                'creditRepCrn' => '321321',
                'isBrokerCreditRepresentative' => true,
                'orgCreditRepresentativeNumber' => '123',
                'isOrgCreditRepresentative' => true,
            ]),
            GetTopLendersRequest::class => MockResponse::fixture('mycrm/nodifi/top_lenders'),
        ]);

        $group = tap(Group::factory()->create([
            'name' => 'Bobs Finance House Pty Ltd',
            'abn' => '22233445566',
            'address' => '123 Main Street, ADELAIDE SA 5000 Australia',
            'suburb' => 'Adelaide',
            'state' => 'SA',
            'postcode' => '5000',
            'phone' => '1300 000 000',
        ]), fn (Group $group) => $group->users()->attach($this->user));

        /** @var Application $application */
        $application = Application::factory()->commercialPartnership()->create([
            'owner_user_id' => $this->user->id,
            'group_id' => $group->id,
        ]);

        /** @var Application $application */
        $application->people()->save(
            $person = Person::factory()->create([
                'first_name' => 'John',
                'last_name' => 'Doe',
            ])
        );

        Passport::actingAs($this->user);

        getJson(route('api.v2.applications.enablement.privacy-credit-guide.validate', [
            'application' => $application->guid,
            'person' => $person->id,
        ]))
            ->assertOk();
    });

    it('returns error when missing licensee data', function () {
        Config::set('features.document_data_via_mycrm.enabled', true);

        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new ClientCredentialsTokenFixture('mycrm/nodifi/auth_request'),
            GetCreditLicenseRequest::class => MockResponse::make([
                'creditLicenseNumber' => '475676',
                'name' => 'Entourage Finance Pty Ltd',
                'companyNumber' => '605295234',
                'businessNumber' => '63605295234',
                'email' => 'damien@entourage.com.au',
                'phone' => '394211651',
                'address' => 'Level 5, 9-11 Cremorne St, Cremorne VIC 3121',
                'idrComplaintsOfficer' => 'LM Broker Services Complaints',
                'idrAddress' => 'GPO Box 5200, Sydney NSW 2001',
                'idrEmail' => 'resolutions@loanmarketgroup.com',
                'creditRepresentativeNumber' => '',
                'isBrokerCreditRepresentative' => true,
                'orgCreditRepresentativeNumber' => '',
                'isOrgCreditRepresentative' => true,
            ]),
            GetTopLendersRequest::class => MockResponse::fixture('mycrm/nodifi/top_lenders'),
        ]);

        $group = tap(Group::factory()->create([
            'name' => 'Bobs Finance House Pty Ltd',
            'abn' => '22233445566',
            'address' => '123 Main Street, ADELAIDE SA 5000 Australia',
            'suburb' => 'Adelaide',
            'state' => 'SA',
            'postcode' => '5000',
            'phone' => '1300 000 000',
        ]), fn (Group $group) => $group->users()->attach($this->user));

        $application = Application::factory()->consumerIndividual()->create([
            'owner_user_id' => $this->user->id,
            'group_id' => $group->id,
        ]);

        /** @var Application $application */
        $application->people()->save(
            $person = Person::factory()->create([
                'first_name' => 'John',
                'last_name' => 'Doe',
            ])
        );

        Passport::actingAs($this->user);

        getJson(route('api.v2.applications.enablement.privacy-credit-guide.validate', [
            'application' => $application->guid,
            'person' => $person,
        ]))
            ->assertServerError();
    });

    it('returns errors when credit guide data is missing', function () {
        Config::set('features.document_data_via_mycrm.enabled', true);

        $user = User::factory()->create([
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'phone' => '0404000000',
            'email' => '',
            'username' => 'PLAN.bbb',
            'mycrm_id' => '123456',
        ]);

        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new ClientCredentialsTokenFixture('mycrm/nodifi/auth_request'),
            GetCreditLicenseRequest::class => MockResponse::make([
                'creditLicenseNumber' => '475676',
                'name' => 'Entourage Finance Pty Ltd',
                'companyNumber' => '605295234',
                'businessNumber' => '63605295234',
                'email' => '',
                'phone' => '394211651',
                'address' => 'Level 5, 9-11 Cremorne St, Cremorne VIC 3121',
                'idrComplaintsOfficer' => 'LM Broker Services Complaints',
                'idrAddress' => 'GPO Box 5200, Sydney NSW 2001',
                'idrEmail' => 'resolutions@loanmarketgroup.com',
                'idrPhone' => '1800 763 486 (free call)',
                'creditRepresentativeNumber' => '',
                'creditRepCrn' => '321321',
                'isBrokerCreditRepresentative' => true,
                'orgCreditRepresentativeNumber' => '123',
                'isOrgCreditRepresentative' => true,
            ]),
            GetTopLendersRequest::class => MockResponse::fixture('mycrm/nodifi/top_lenders'),
        ]);

        $group = tap(Group::factory()->create([
            'name' => 'Bobs Finance House Pty Ltd',
            'abn' => '22233445566',
            'address' => '',
            'suburb' => 'Adelaide',
            'state' => 'SA',
            'postcode' => '5000',
            'phone' => '1300 000 000',
        ]), fn (Group $group) => $group->users()->attach($user));

        $user->forceFill([
            'default_group_id' => $group->id,
        ])->save();

        /** @var Application $application */
        $application = Application::factory()->commercialPartnership()->create([
            'owner_user_id' => $user->id,
            'group_id' => $group->id,
        ]);

        /** @var Application $application */
        $application->people()->save(
            $person = Person::factory()->create([
                'first_name' => 'John',
                'last_name' => 'Doe',
            ])
        );

        Passport::actingAs($user);

        getJson(route('api.v2.applications.enablement.privacy-credit-guide.validate', [
            'application' => $application->guid,
            'person' => $person->id,
        ]))
            ->assertUnprocessable()
            ->assertValidationFields(
                'companyFullAddress',
            );
    });
});
