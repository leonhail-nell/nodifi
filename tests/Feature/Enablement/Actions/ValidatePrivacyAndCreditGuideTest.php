<?php

declare(strict_types=1);

use App\Enablement\Actions\ValidatePrivacyAndCreditGuide;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Person;
use App\MyCRM\Requests\GetCreditLicenseRequest;
use App\MyCRM\Requests\GetTopLendersRequest;
use App\User;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
use Laravel\Passport\Passport;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Tests\Fakes\Fixtures\ClientCredentialsTokenFixture;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(ValidatePrivacyAndCreditGuide::class, function () {
    beforeEach(function () {
        $this->user = User::factory()->create([
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'phone' => '0404000000',
            'email' => 'jane@bobsfinancehouse.net.au',
            'username' => 'PLAN.070545',
            'mycrm_id' => '123456',
            'contractor_abn' => '12345678901',
        ]);
    });

    it('successfully validates privacy data + credit guide data', function () {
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
                'creditRepresentativeNumber' => 'abc123',
                'creditRepCrn' => '321321',
                'isBrokerCreditRepresentative' => true,
                'orgCreditRepresentativeNumber' => '321321',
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
            'settings' => [
                'lenders' => [
                    'topSix' => [
                        'Lender 1',
                        'Lender 2',
                        'Lender 3',
                        'Lender 4',
                        'Lender 5',
                        'Lender 6',
                    ],
                ],
            ],
        ]), fn (Group $group) => $group->users()->attach($this->user));

        $this->user->forceFill([
            'default_group_id' => $group->id,
        ])->save();

        /** @var Application $application */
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

        $result = app(ValidatePrivacyAndCreditGuide::class)->__invoke(
            application: $application,
            person: $person,
        );

        expect($result)->toBeTrue();
    });

    it('successfully validates privacy data', function () {
        Config::set('features.document_data_via_mycrm.enabled', true);

        $group = tap(Group::factory()->create([
            'name' => 'Bobs Finance House Pty Ltd',
            'abn' => '22233445566',
            'address' => '123 Main Street, ADELAIDE SA 5000 Australia',
            'suburb' => 'Adelaide',
            'state' => 'SA',
            'postcode' => '5000',
            'phone' => '1300 000 000',
        ]), fn (Group $group) => $group->users()->attach($this->user));

        $this->user->forceFill([
            'default_group_id' => $group->id,
        ])->save();

        /** @var Application $application */
        $application = Application::factory()->commercialIndividual()->create([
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

        /** @var Response $response */
        $result = app(ValidatePrivacyAndCreditGuide::class)->__invoke(
            application: $application,
            person: $person,
        );

        expect($result)->toBeTrue();
    });

    it('throws when privacy data validation fails', function () {
        Config::set('features.document_data_via_mycrm.enabled', true);

        $group = tap(Group::factory()->create([
            'address' => '123 Main Street, ADELAIDE SA 5000 Australia',
            'suburb' => 'Adelaide',
            'state' => 'SA',
            'postcode' => '5000',
            'phone' => '1300 000 000',
        ]), fn (Group $group) => $group->users()->attach($this->user));

        $this->user->forceFill([
            'default_group_id' => $group->id,
        ])->save();

        /** @var Application $application */
        $application = Application::factory()->commercialIndividual()->create([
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

        expect(fn () => app(ValidatePrivacyAndCreditGuide::class)->__invoke(
            application: $application,
            person: $person,
        )
        )->toThrow(ValidationException::class);
    });

    it('throws when credit guide data validation fails', function () {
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
                'creditRepCrn' => '',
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
            'settings' => [
                'lenders' => [
                    'topSix' => [
                        'Lender 1',
                        'Lender 2',
                        'Lender 3',
                        'Lender 4',
                        'Lender 5',
                        'Lender 6',
                    ],
                ],
            ],
        ]), fn (Group $group) => $group->users()->attach($this->user));

        $this->user->forceFill([
            'default_group_id' => $group->id,
        ])->save();

        /** @var Application $application */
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

        expect(fn () => app(ValidatePrivacyAndCreditGuide::class)->__invoke(
            application: $application,
            person: $person,
        )
        )->toThrow(ValidationException::class);
    });

    it('throws exception when missing licensee top six lenders', function () {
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
                'creditRepCrn' => '',
                'isBrokerCreditRepresentative' => true,
                'orgCreditRepresentativeNumber' => '',
                'isOrgCreditRepresentative' => true,
            ]),
            GetTopLendersRequest::class => MockResponse::fixture('mycrm/nodifi/top_lenders_missing'),
        ]);

        $group = tap(Group::factory()->create([
            'name' => 'Bobs Finance House Pty Ltd',
            'abn' => '22233445566',
            'address' => '123 Main Street, ADELAIDE SA 5000 Australia',
            'suburb' => 'Adelaide',
            'state' => 'SA',
            'postcode' => '5000',
            'phone' => '1300 000 000',
            'settings' => [
                'lenders' => [
                    'topSix' => [
                        'Lender 1',
                        'Lender 2',
                        'Lender 3',
                        'Lender 4',
                        'Lender 5',
                        'Lender 6',
                    ],
                ],
            ],
        ]), fn (Group $group) => $group->users()->attach($this->user));

        $this->user->forceFill([
            'default_group_id' => $group->id,
        ])->save();

        /** @var Application $application */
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

        expect(fn () => app(ValidatePrivacyAndCreditGuide::class)->__invoke(
            application: $application,
            person: $person,
        )
        )->toThrow(RuntimeException::class, 'Missing required licensee data.');
    });
});
