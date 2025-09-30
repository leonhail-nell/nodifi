<?php

declare(strict_types=1);

use App\Equifax\Controllers\SubmitApplicationApplyController;
use App\Equifax\Enums\FormRequest\PermissionType;
use App\Equifax\Enums\FormRequest\ReportMethod;
use App\Equifax\Enums\InterfaceScoreCard;
use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\State;
use App\Equifax\Enums\Status;
use App\Equifax\Enums\StreetType;
use App\Jobs\SubmitEquifaxApply;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Gender;
use App\Nodifi\Enum\Values\OccupancySituation;
use App\Nodifi\Enum\Values\ResidentialSituation;
use App\User;
use Illuminate\Support\Facades\Bus;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('Equifax');

beforeEach(function () {
    $this->user = $this->resolveActor('group_app_manager');

    $this->application = Application::factory()->withLoan()
        ->create([
            'owner_user_id' => $this->user->id,
            'group_id' => $this->user->defaultGroup->id,
        ]);

    $this->primaryApplicant = Person::factory()
        ->for($this->application)
        ->applicant()
        ->withCurrentOccupancy()
        ->create();

    $this->primaryApplicant->current_address->update([
        'street_number' => '1A/123',
        'street_name' => 'Main',
        'street_type' => 'Street',
        'suburb' => 'Springfield',
        'state' => 'NSW',
        'postcode' => '2000',
    ]);
});

describe(SubmitApplicationApplyController::class, function () {
    it('authenticates the endpoint', function () {
        postJson(route('api.v2.equifax-reports.reports.apply.create', [
            'application' => $this->application->guid,
        ]))->assertUnauthorized();
    });

    it('prevents access to the endpoint if user does not belong to the application', function () {
        Passport::actingAs(User::factory()->active()->withDefaultGroup([
            'settings' => [
                'canUseEquifax' => true,
            ],
        ])->create());

        postJson(
            uri: route('api.v2.equifax-reports.reports.apply.create', [
                'application' => $this->application->guid,
            ]),
            data: [
                'personId' => $this->primaryApplicant->id,
                'reportMethod' => ReportMethod::FileNumber->value,
                'permissionType' => PermissionType::Consumer->value,
                'fileNumber' => '123456',
                'scorecardId' => [
                    InterfaceScoreCard::OneScore->value,
                    InterfaceScoreCard::Comprehensive->value,
                ],
                'creditFileConsent' => true,
                'consumerCommercialConsent' => true,
            ],
        )->assertForbidden();
    });

    it('prevents access to the endpoint if user does not have Equifax Access', function () {
        Passport::actingAs($this->user);

        postJson(
            uri: route('api.v2.equifax-reports.reports.apply.create', [
                'application' => $this->application->guid,
            ]),
            data: [
                'personId' => $this->primaryApplicant->id,
                'permissionType' => PermissionType::Consumer->value,
                'reportMethod' => ReportMethod::PersonalDetails->value,
                'firstName' => 'John',
                'middleName' => 'Doe',
                'lastName' => 'Smith',
                'dateOfBirth' => '1980-01-01',
                'gender' => Gender::male()->value,
                'scorecardId' => [
                    InterfaceScoreCard::OneScore->value,
                    InterfaceScoreCard::Comprehensive->value,
                ],
                'creditFileConsent' => true,
                'consumerCommercialConsent' => true,
            ],
        )->assertForbidden();
    });

    it('creates an application scoped report with personal details report type', function () {
        Bus::fake(SubmitEquifaxApply::class);

        $this->user->defaultGroup->update([
            'settings' => [
                'canUseEquifax' => true,
            ],
        ]);

        Passport::actingAs($this->user);

        postJson(
            uri: route('api.v2.equifax-reports.reports.apply.create', [
                'application' => $this->application->guid,
            ]),
            data: [
                'personId' => $this->primaryApplicant->id,
                'permissionType' => PermissionType::Consumer->value,
                'reportMethod' => ReportMethod::PersonalDetails->value,
                'fullName' => 'John Doe Smith',
                'firstName' => 'John',
                'middleName' => 'Doe',
                'lastName' => 'Smith',
                'dateOfBirth' => '1980-01-01',
                'gender' => Gender::male()->value,
                'driversLicenceNumber' => '123456789',
                'scorecardId' => [
                    InterfaceScoreCard::OneScore->value,
                    InterfaceScoreCard::Comprehensive->value,
                ],
                'creditFileConsent' => true,
                'consumerCommercialConsent' => false,
            ],
        )->assertCreated()
            ->tap(fn (TestResponse $response) => expect($response->json())
                ->reportMethod->toBe(ReportMethod::PersonalDetails->value)
                ->reportType->toBe(ReportType::Apply->value)
                ->status->toBe(Status::Pending->value)
                ->selectedScorecards->toBe([
                    InterfaceScoreCard::OneScore->value,
                    InterfaceScoreCard::Comprehensive->value,
                ])
                ->creditFileConsent->toBeTrue()
                ->consumerCommercialConsent->toBeFalse()
                ->and($response->json('individualData'))
                ->firstName->toBe('John')
                ->middleName->toBe('Doe')
                ->lastName->toBe('Smith')
                ->dateOfBirth->toBe('1980-01-01')
                ->gender->toBe(Gender::male()->value)
                ->driversLicenceNumber->toBe('123456789')
                ->and($response->json('currentAddress'))
                ->unitNumber->toBe('1A')
                ->streetNumber->toBe('123')
                ->streetName->toBe('Main')
                ->streetType->toBe(StreetType::Street->name)
                ->suburb->toBe('Springfield')
                ->state->toBe(State::NewSouthWales->value)
                ->postcode->toBe('2000')
                ->countryCode->toBe('AUS')
                ->fullAddress->toBe('1A 123 Main Street, Springfield 2000')
            );
    });

    it('creates an application scoped report with file number report type', function () {
        Bus::fake(SubmitEquifaxApply::class);

        $this->user->defaultGroup->update([
            'settings' => [
                'canUseEquifax' => true,
            ],
        ]);

        Passport::actingAs($this->user);

        postJson(
            uri: route('api.v2.equifax-reports.reports.apply.create', [
                'application' => $this->application->guid,
            ]),
            data: [
                'personId' => $this->primaryApplicant->id,
                'permissionType' => PermissionType::Consumer->value,
                'reportMethod' => ReportMethod::FileNumber->value,
                'fileNumber' => '123456',
                'scorecardId' => [
                    InterfaceScoreCard::OneScore->value,
                    InterfaceScoreCard::Comprehensive->value,
                ],
                'creditFileConsent' => true,
                'consumerCommercialConsent' => false,
            ],
        )->assertCreated()
            ->tap(fn (TestResponse $response) => expect($response->json())
                ->fileNumber->toBe('123456')
                ->reportMethod->toBe(ReportMethod::FileNumber->value)
                ->reportType->toBe(ReportType::Apply->value)
                ->status->toBe(Status::Pending->value)
                ->selectedScorecards->toBe([
                    InterfaceScoreCard::OneScore->value,
                    InterfaceScoreCard::Comprehensive->value,
                ])
                ->creditFileConsent->toBeTrue()
                ->consumerCommercialConsent->toBeFalse()
            );
    });

    it('validated the request to ensure the expected fields are provided', function () {
        $this->user->defaultGroup->update([
            'settings' => [
                'canUseEquifax' => true,
            ],
        ]);

        Passport::actingAs($this->user);
        postJson(
            uri: route('api.v2.equifax-reports.reports.apply.create', [
                'application' => $this->application->guid,
            ]),
            data: [
                'personId' => null,
                'permissionType' => null,
                'reportMethod' => ReportMethod::PersonalDetails->value,
                'fullName' => null,
                'firstName' => null,
                'lastName' => null,
                'dateOfBirth' => 'as',
                'gender' => 'Unknown',
                'scorecardId' => [],
                'creditFileConsent' => false,
                'consumerCommercialConsent' => false,
            ],
        )->assertUnprocessable()
            ->assertValidationFields(
                'personId',
                'permissionType',
                'fullName',
                'firstName',
                'lastName',
                'dateOfBirth',
                'gender',
                'scorecardId',
                'creditFileConsent',
            );
    });

    it('prevents the submission if the user does not have a current address', function () {
        $this->user->defaultGroup->update([
            'settings' => [
                'canUseEquifax' => true,
            ],
        ]);

        $this->primaryApplicant->current_address->delete();

        Passport::actingAs($this->user);
        postJson(
            uri: route('api.v2.equifax-reports.reports.apply.create', [
                'application' => $this->application->guid,
            ]),
            data: [
                'personId' => $this->primaryApplicant->id,
                'permissionType' => PermissionType::Consumer->value,
                'reportMethod' => ReportMethod::PersonalDetails->value,
                'fullName' => 'John Doe Smith',
                'firstName' => 'John',
                'middleName' => 'Doe',
                'lastName' => 'Smith',
                'dateOfBirth' => '1980-01-01',
                'gender' => Gender::male()->value,
                'scorecardId' => [
                    InterfaceScoreCard::OneScore->value,
                    InterfaceScoreCard::Comprehensive->value,
                ],
                'creditFileConsent' => true,
                'consumerCommercialConsent' => false,
            ],
        )->assertUnprocessable()
            ->assertValidationFields(
                'currentAddress',
            );
    });

    it('creates an application scoped report with previous address if one exists', function () {
        Bus::fake(SubmitEquifaxApply::class);

        $address = Address::factory()->create([
            'street_number' => '2A/123',
            'street_name' => 'Main',
            'street_type' => 'Street',
            'suburb' => 'Springfield',
            'state' => 'NSW',
            'postcode' => '2000',
        ]);

        $this->primaryApplicant->occupancies()->forceCreate([
            'start_date' => now()->subMonths(6),
            'end_date' => now()->subMonths(4),
            'residential_situation' => ResidentialSituation::renterAgent()->value,
            'occupancy_situation' => OccupancySituation::previous()->value,
            'address_id' => $address->id,
        ]);

        $this->user->defaultGroup->update([
            'settings' => [
                'canUseEquifax' => true,
            ],
        ]);

        Passport::actingAs($this->user);

        postJson(
            uri: route('api.v2.equifax-reports.reports.apply.create', [
                'application' => $this->application->guid,
                'person' => $this->primaryApplicant->id,
            ]),
            data: [
                'personId' => $this->primaryApplicant->id,
                'permissionType' => PermissionType::Consumer->value,
                'reportMethod' => ReportMethod::PersonalDetails->value,
                'fullName' => 'John Doe Smith',
                'firstName' => 'John',
                'middleName' => 'Doe',
                'lastName' => 'Smith',
                'dateOfBirth' => '1980-01-01',
                'gender' => Gender::male()->value,
                'driversLicenceNumber' => '123456789',
                'scorecardId' => [
                    InterfaceScoreCard::OneScore->value,
                    InterfaceScoreCard::Comprehensive->value,
                ],
                'creditFileConsent' => true,
                'consumerCommercialConsent' => false,
            ],
        )->assertCreated()
            ->tap(fn (TestResponse $response) => expect($response->json())
                ->reportMethod->toBe(ReportMethod::PersonalDetails->value)
                ->reportType->toBe(ReportType::Apply->value)
                ->status->toBe(Status::Pending->value)
                ->selectedScorecards->toBe([
                    InterfaceScoreCard::OneScore->value,
                    InterfaceScoreCard::Comprehensive->value,
                ])
                ->creditFileConsent->toBeTrue()
                ->consumerCommercialConsent->toBeFalse()
                ->and($response->json('individualData'))
                ->firstName->toBe('John')
                ->middleName->toBe('Doe')
                ->lastName->toBe('Smith')
                ->dateOfBirth->toBe('1980-01-01')
                ->gender->toBe(Gender::male()->value)
                ->driversLicenceNumber->toBe('123456789')
                ->and($response->json('currentAddress'))
                ->unitNumber->toBe('1A')
                ->streetNumber->toBe('123')
                ->streetName->toBe('Main')
                ->streetType->toBe(StreetType::Street->name)
                ->suburb->toBe('Springfield')
                ->state->toBe(State::NewSouthWales->value)
                ->postcode->toBe('2000')
                ->countryCode->toBe('AUS')
                ->fullAddress->toBe('1A 123 Main Street, Springfield 2000')
                ->and($response->json('previousAddress'))
                ->unitNumber->toBe('2A')
                ->streetNumber->toBe('123')
                ->streetName->toBe('Main')
                ->streetType->toBe(StreetType::Street->name)
                ->suburb->toBe('Springfield')
                ->state->toBe(State::NewSouthWales->value)
                ->postcode->toBe('2000')
                ->countryCode->toBe('AUS')
                ->fullAddress->toBe('2A 123 Main Street, Springfield 2000')
            );
    });

    it('will exclude providing the address if required information missing', function () {
        Bus::fake(SubmitEquifaxApply::class);

        $address = Address::factory()->create([
            'street_number' => '2A/123',
            'street_name' => null,
            'street_type' => null,
            'suburb' => 'Springfield',
            'state' => null,
            'postcode' => '2000',
        ]);

        $this->primaryApplicant->occupancies()->forceCreate([
            'start_date' => now()->subMonths(6),
            'end_date' => now()->subMonths(4),
            'residential_situation' => ResidentialSituation::renterAgent()->value,
            'occupancy_situation' => OccupancySituation::previous()->value,
            'address_id' => $address->id,
        ]);

        $this->user->defaultGroup->update([
            'settings' => [
                'canUseEquifax' => true,
            ],
        ]);

        Passport::actingAs($this->user);

        postJson(
            uri: route('api.v2.equifax-reports.reports.apply.create', [
                'application' => $this->application->guid,
            ]),
            data: [
                'personId' => $this->primaryApplicant->id,
                'permissionType' => PermissionType::Consumer->value,
                'reportMethod' => ReportMethod::PersonalDetails->value,
                'fullName' => 'John Doe Smith',
                'firstName' => 'John',
                'middleName' => 'Doe',
                'lastName' => 'Smith',
                'dateOfBirth' => '1980-01-01',
                'gender' => Gender::male()->value,
                'driversLicenceNumber' => '123456789',
                'scorecardId' => [
                    InterfaceScoreCard::OneScore->value,
                    InterfaceScoreCard::Comprehensive->value,
                ],
                'creditFileConsent' => true,
                'consumerCommercialConsent' => false,
            ],
        )->assertCreated()
            ->tap(fn (TestResponse $response) => expect($response->json())
                ->reportMethod->toBe(ReportMethod::PersonalDetails->value)
                ->reportType->toBe(ReportType::Apply->value)
                ->status->toBe(Status::Pending->value)
                ->selectedScorecards->toBe([
                    InterfaceScoreCard::OneScore->value,
                    InterfaceScoreCard::Comprehensive->value,
                ])
                ->creditFileConsent->toBeTrue()
                ->consumerCommercialConsent->toBeFalse()
                ->and($response->json('individualData'))
                ->firstName->toBe('John')
                ->middleName->toBe('Doe')
                ->lastName->toBe('Smith')
                ->dateOfBirth->toBe('1980-01-01')
                ->gender->toBe(Gender::male()->value)
                ->driversLicenceNumber->toBe('123456789')
                ->and($response->json('currentAddress'))
                ->unitNumber->toBe('1A')
                ->streetNumber->toBe('123')
                ->streetName->toBe('Main')
                ->streetType->toBe(StreetType::Street->name)
                ->suburb->toBe('Springfield')
                ->state->toBe(State::NewSouthWales->value)
                ->postcode->toBe('2000')
                ->countryCode->toBe('AUS')
                ->fullAddress->toBe('1A 123 Main Street, Springfield 2000')
                ->and($response->json('previousAddress'))
                ->streetType->toBeNull()
                ->state->toBeNull()
            );
    });

    it('will link an equifax report instance to a person', function () {
        Bus::fake(SubmitEquifaxApply::class);

        $this->user->defaultGroup->update([
            'settings' => [
                'canUseEquifax' => true,
            ],
        ]);

        Passport::actingAs($this->user);

        postJson(
            uri: route('api.v2.equifax-reports.reports.apply.create', [
                'application' => $this->application->guid,
            ]),
            data: [
                'personId' => $this->primaryApplicant->id,
                'permissionType' => PermissionType::Consumer->value,
                'reportMethod' => ReportMethod::FileNumber->value,
                'fileNumber' => '123456',
                'scorecardId' => [
                    InterfaceScoreCard::OneScore->value,
                    InterfaceScoreCard::Comprehensive->value,
                ],
                'creditFileConsent' => true,
                'consumerCommercialConsent' => false,
            ],
        )
            ->assertCreated()
            ->tap(fn (TestResponse $response) => expect($this->primaryApplicant->equifaxReports)
                ->toHaveCount(1)
                ->first()
                ->id->toBe($response->json('id'))
            );
    });
});
