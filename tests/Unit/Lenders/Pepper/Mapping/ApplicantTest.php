<?php

declare(strict_types=1);

use App\Actions\Applications\CommitToTerm;
use App\Enums\Applications\NoIncomeReason;
use App\Enums\TermSlug;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\AdditionalIndividualApplicant;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\Employments\Employer;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\PrimaryIndividualApplicant;
use App\Lenders\Integrations\Pepper\Enum\Consumer\EmploymentType;
use App\Lenders\Integrations\Pepper\Enum\Consumer\IncomeStatus;
use App\Lenders\Integrations\Pepper\Enum\Consumer\IndustryType;
use App\Lenders\Integrations\Pepper\Enum\Consumer\Title;
use App\Lenders\Integrations\Pepper\Enum\Format;
use App\Lenders\Integrations\Pepper\Enum\Gender;
use App\Lenders\Integrations\Pepper\Enum\Occupation;
use App\Lenders\Integrations\Pepper\Enum\RelationshipWithPrimaryIndividualApplicant;
use App\Lenders\Integrations\Pepper\Enum\ResidencyStatus;
use App\Lenders\Integrations\Pepper\Enum\ResidentialStatus;
use App\Lenders\Integrations\Pepper\Enum\State;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Models\Application\Occupancy;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\Nodifi\Enum\Values\ResidentialSituation;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Unit\Lenders\Pepper\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Pepper', 'Lenders-Pepper-Mapping');

it('does not include country if primary applicant country is aus', function () {
    $applicant = PrimaryIndividualApplicant::fromModel(
        $this->application->people->first->isPrimaryApplicant()
    );

    $this->assertArrayNotHasKey('country', $applicant->toArray());
});

it('does not include country if primary applicant country is not aus', function () {
    $applicant = $this->application->people->first->isPrimaryApplicant();
    $applicant->primary_country_of_citizenship = 'New Zealand';

    $applicant = PrimaryIndividualApplicant::fromModel($applicant);

    tap($applicant->toArray(), function (array $applicant) {
        expect($applicant)->toHaveKey('country');
        expect($applicant['country'])->toBe('NZL');
    });
});

it('does not include country if secondary applicant country is aus', function () {
    $applicant = AdditionalIndividualApplicant::fromModel(
        $this->application->people->first->isNonPrimaryApplicant()
    );

    $this->assertArrayNotHasKey('country', $applicant->toArray());
});

it('does not include country if non primary applicant country is not aus', function () {
    $applicant = $this->application->people->first->isNonPrimaryApplicant();
    $applicant->primary_country_of_citizenship = 'New Zealand';

    $applicant = AdditionalIndividualApplicant::fromModel($applicant);

    tap($applicant->toArray(), function (array $applicant) {
        expect($applicant)->toHaveKey('country');
        expect($applicant['country'])->toBe('NZL');
    });
});

it('does not include passport if passport is not present', function () {
    $applicant = $this->application->people->first->isPrimaryApplicant();
    $applicant->update([
        'passport_expiry' => null,
        'passport_number' => null,
        'passport_country_of_issue' => null,
    ]);

    expect(PrimaryIndividualApplicant::fromModel($applicant)->passport)->toBeNull();
});

it('does not include drivers licence if drivers licence is not present', function () {
    $applicant = $this->application->people->first->isPrimaryApplicant();
    $applicant->update([
        'drivers_licence_state' => null,
        'drivers_licence_expiry' => null,
        'drivers_licence_number' => null,
    ]);

    expect(PrimaryIndividualApplicant::fromModel($applicant)->driversLicence)->toBeNull();
});

it('does not include passport if passport is not present additional applicant', function () {
    $applicant = $this->application->people->first->isNonPrimaryApplicant();
    $applicant->update([
        'passport_expiry' => null,
        'passport_number' => null,
        'passport_country_of_issue' => null,
    ]);

    expect(AdditionalIndividualApplicant::fromModel($applicant)->passport)->toBeNull();
});

it('does not include drivers licence if drivers licence is not present additional applicant', function () {
    $applicant = $this->application->people->first->isNonPrimaryApplicant();
    $applicant->update([
        'drivers_licence_state' => null,
        'drivers_licence_expiry' => null,
        'drivers_licence_number' => null,
    ]);

    expect(AdditionalIndividualApplicant::fromModel($applicant)->driversLicence)->toBeNull();
});

it('correctly maps relationship with primary applicant for additional applicant', function (callable $relationshipEnum, string $maritalStatus) {
    $applicant = $this->application->people->first->isNonPrimaryApplicant();
    $applicant->update([
        'marital_status' => $maritalStatus,
    ]);

    EnumAssertions::assertSameEnum(
        $relationshipEnum(),
        AdditionalIndividualApplicant::fromModel($applicant)->relationshipWithprimaryIndividualApplicant
    );
})->with('relationshipProvider');

it('resolves applicant fields', function () {
    $application = Application::factory()
        ->owned()
        ->consumerIndividual()
        ->create([
            'guid' => 'app-guid',
        ]);

    $primary = tap($application->primaryApplicant())->update([
        'drivers_licence_number' => '111',
        'drivers_licence_expiry' => '2030-05-25',
        'drivers_licence_state' => Values\State::southAustralia()->value,
        'drivers_licence_card_number' => '222',
        'passport_country_of_issue' => Values\Country::australia()->value,
        'passport_number' => '111',
        'passport_expiry' => '2030-05-25',
        'gender' => Values\Gender::female()->value,
        'marital_status' => Values\MaritalStatus::married(),
        'other_phone' => '08 8000 0000',
        'mobile_phone' => '0400 000 000',
        'primary_country_of_citizenship' => Values\Country::australia()->value,
        'other_first_name' => null,
        'other_middle_name' => null,
        'other_last_name' => null,
    ]);

    app(CommitToTerm::class)->__invoke(
        application: $application,
        committer: $application->owner,
        committed: $primary,
        termSlug: TermSlug::PepperPrivacy001,
    );

    expect(PrimaryIndividualApplicant::fromModel($primary->refresh())->toArray())
        ->applicantId->toContain('app-guid-people')
        ->driversLicence->not->toBeNull()
        ->passport->not->toBeNull()
        ->gender->toBe(Gender::female()->value)
        ->homePhone->toBe('0880000000')
        ->mobile->toBe('0400000000')
        ->jointIncomeDeclaration->toBeNull()
        ->privacyFlag->toBeTrue()
        ->residencyStatus->toBe(ResidencyStatus::citizen()->value)
        ->title->toBe(Title::Mrs->value)
        ->otherName->toBeNull();
});

it('resolves the additional applicant fields', function () {
    $application = Application::factory()
        ->owned()
        ->consumerJoint()
        ->create([
            'guid' => 'app-guid',
        ]);

    $secondary = tap($application->secondaryPerson())->update([
        'drivers_licence_number' => '111',
        'drivers_licence_expiry' => '2030-05-25',
        'drivers_licence_state' => Values\State::southAustralia()->value,
        'drivers_licence_card_number' => '222',
        'passport_country_of_issue' => Values\Country::australia()->value,
        'passport_number' => '111',
        'passport_expiry' => '2030-05-25',
        'gender' => Values\Gender::female()->value,
        'marital_status' => Values\MaritalStatus::married(),
        'other_phone' => '08 8000 0000',
        'mobile_phone' => '0400 000 000',
        'primary_country_of_citizenship' => Values\Country::australia()->value,
        'other_first_name' => null,
        'other_middle_name' => null,
        'other_last_name' => null,
    ]);

    app(CommitToTerm::class)->__invoke(
        application: $application,
        committer: $application->owner,
        committed: $secondary,
        termSlug: TermSlug::PepperPrivacy001,
    );

    expect(AdditionalIndividualApplicant::fromModel($secondary->refresh())->toArray())
        ->applicantId->toContain('app-guid-people')
        ->driversLicence->not->toBeNull()
        ->passport->not->toBeNull()
        ->gender->toBe(Gender::female()->value)
        ->homePhone->toBe('0880000000')
        ->mobile->toBe('0400000000')
        ->jointIncomeDeclaration->toBeNull()
        ->privacyFlag->toBeTrue()
        ->residencyStatus->toBe(ResidencyStatus::citizen()->value)
        ->title->toBe(Title::Mrs->value)
        ->otherName->toBeNull();
});

it('maps gender', function (?Values\Gender $value, ?Gender $expected) {
    $application = Application::factory()
        ->owned()
        ->consumerIndividual()
        ->create();

    $primary = tap($application->primaryApplicant())->update([
        'gender' => $value?->value,
    ]);

    expect(PrimaryIndividualApplicant::fromModel($primary->refresh())->toArray())
        ->gender->toBe($expected?->value);
})->with([
    'male' => [
        fn () => Values\Gender::male(),
        fn () => Gender::male(),
    ],
    'female' => [
        fn () => Values\Gender::male(),
        fn () => Gender::male(),
    ],
    'other' => [
        fn () => Values\Gender::other(),
        fn () => null,
    ],
    'null' => [
        fn () => null,
        fn () => null,
    ],
]);

it('maps residency status', function (
    ?Values\Country $country,
    ?Values\Country $otherCountry,
    ?ResidencyStatus $residency,
    ?ResidencyStatus $expected,
) {
    $application = Application::factory()
        ->owned()
        ->consumerIndividual()
        ->create();

    $primary = tap($application->primaryApplicant())->update([
        'primary_country_of_citizenship' => $country?->value,
        'secondary_country_of_citizenship' => $otherCountry?->value,
        'lender_pepper_residency' => $residency?->value,
    ]);

    expect(PrimaryIndividualApplicant::fromModel($primary->refresh())->toArray())
        ->residencyStatus->toBe($expected?->value);
})->with([
    'austalia' => [
        fn () => Values\Country::australia(),
        null,
        null,
        fn () => ResidencyStatus::citizen(),
    ],
    'other country' => [
        fn () => Values\Country::austria(),
        null,
        fn () => ResidencyStatus::pr(),
        fn () => ResidencyStatus::pr(),
    ],
    'secondary australia' => [
        fn () => Values\Country::austria(),
        fn () => Values\Country::australia(),
        fn () => ResidencyStatus::pr(),
        fn () => ResidencyStatus::citizen(),
    ],
    'country not filled in' => [
        null,
        null,
        fn () => ResidencyStatus::pr(),
        fn () => ResidencyStatus::pr(),
    ],
]);

it('maps title', function (
    ?Values\Gender $gender,
    ?Values\MaritalStatus $maritalStatus,
    ?Title $expected,
) {
    $application = Application::factory()
        ->owned()
        ->consumerIndividual()
        ->create();

    $primary = tap($application->primaryApplicant())->update([
        'gender' => $gender?->value,
        'marital_status' => $maritalStatus?->value,
    ]);

    expect(PrimaryIndividualApplicant::fromModel($primary->refresh())->toArray())
        ->title->toBe($expected?->value);
})->with([
    'married man' => [
        fn () => Values\Gender::male(),
        fn () => Values\MaritalStatus::married(),
        fn () => Title::Mr,
    ],
    'married woman' => [
        fn () => Values\Gender::female(),
        fn () => Values\MaritalStatus::married(),
        fn () => Title::Mrs,
    ],
    'single woman' => [
        fn () => Values\Gender::female(),
        fn () => Values\MaritalStatus::deFacto(),
        fn () => Title::Ms,
    ],
    'other' => [
        fn () => Values\Gender::other(),
        fn () => Values\MaritalStatus::deFacto(),
        null,
    ],
]);

it('maps other name', function () {
    $application = Application::factory()
        ->owned()
        ->consumerIndividual()
        ->create();

    $primary = tap($application->primaryApplicant())->update([
        'other_first_name' => null,
        'other_middle_name' => 'boo!',
        'other_last_name' => null,
    ]);

    expect(PrimaryIndividualApplicant::fromModel($primary->refresh())->toArray())
        ->otherName->not->toBeNull();
});

it('maps current address', function () {
    Date::setTestNow('2021-01-01');

    $application = Application::factory()
        ->owned()
        ->consumerIndividual()
        ->create();

    $primary = $application->primaryApplicant();

    $primary->occupancies()->delete();
    $primary->incomes()->delete();
    $primary->assets()->delete();
    $application->addresses()->delete();
    $application->incomes()->delete();

    $primary->occupancies()->save(Occupancy::factory()
        ->current()
        ->create([
            'residential_situation' => ResidentialSituation::renterAgent()->value,
            'address_id' => Address::factory()->fakeStreet(),
            'start_date' => '2020-01-01',
        ])
    );

    expect(PrimaryIndividualApplicant::fromModel($primary->refresh())->toArray())
        ->addresses->currentAddress->addressId->toContain($primary->current_occupancy->address->id)
        ->addresses->currentAddress->mailingAsResidential->toBeTrue()
        ->addresses->currentAddress->format->toBe(Format::nonStandard()->value)
        ->addresses->currentAddress->addressLine1->toBe('123 Fake Street')
        ->addresses->currentAddress->suburb->toBe('Adelaide')
        ->addresses->currentAddress->state->toBe(State::SA()->value)
        ->addresses->currentAddress->postcode->toBe('5000')
        ->addresses->currentAddress->timeAtAddressInMonths->toBe(12)
        ->addresses->currentAddress->residentialStatus->toBe(ResidentialStatus::renter()->value);
});

it('maps current address for the additional applicant', function () {
    Date::setTestNow('2021-01-01');

    $application = Application::factory()
        ->owned()
        ->consumerJoint()
        ->create();

    $secondary = $application->primaryApplicant();

    $secondary->occupancies()->delete();
    $secondary->incomes()->delete();
    $secondary->assets()->delete();
    $application->addresses()->delete();
    $application->incomes()->delete();

    $secondary->occupancies()->save(Occupancy::factory()
        ->current()
        ->create([
            'residential_situation' => ResidentialSituation::renterAgent()->value,
            'address_id' => Address::factory()->fakeStreet(),
            'start_date' => '2020-01-01',
        ])
    );

    expect(AdditionalIndividualApplicant::fromModel($secondary->refresh())->toArray())
        ->addresses->currentAddress->addressId->toBeNull()
        ->addresses->currentAddress->mailingAsResidential->toBeTrue()
        ->addresses->currentAddress->timeAtAddressInMonths->toBe(12)
        ->addresses->currentAddress->residentialStatus->toBe(ResidentialStatus::renter()->value);
});

it('maps previous addresses', function () {
    Date::setTestNow('2021-01-01');

    $application = Application::factory()
        ->owned()
        ->consumerIndividual()
        ->create();

    $primary = $application->primaryApplicant();

    $primary->occupancies()->delete();
    $primary->incomes()->delete();
    $primary->assets()->delete();
    $application->addresses()->delete();
    $application->incomes()->delete();

    $primary->occupancies()->save(Occupancy::factory()
        ->current()
        ->create([
            'residential_situation' => ResidentialSituation::renterAgent()->value,
            'address_id' => Address::factory()->fakeStreet(),
            'start_date' => '2020-01-01',
        ])
    );

    $address1 = $primary->occupancies()->save(Occupancy::factory()
        ->previous()
        ->create([
            'residential_situation' => ResidentialSituation::renterAgent()->value,
            'address_id' => Address::factory()->fakeStreet(),
            'start_date' => '2020-01-01',
            'end_date' => '2020-06-01',
        ])
    );

    $address2 = $primary->occupancies()->save(Occupancy::factory()
        ->previous()
        ->create([
            'residential_situation' => ResidentialSituation::renterAgent()->value,
            'address_id' => Address::factory()->fakeStreet(),
            'start_date' => '2019-01-01',
            'end_date' => '2019-12-31',
        ])
    );

    expect(PrimaryIndividualApplicant::fromModel($primary->refresh())->toArray())
        ->addresses->previousAddress->toHaveCount(2)
        ->addresses->previousAddress->{0}->addressId->toContain($address1->address->id)
        ->addresses->previousAddress->{0}->format->toBe(Format::nonStandard()->value)
        ->addresses->previousAddress->{0}->addressLine1->toBe('123 Fake Street')
        ->addresses->previousAddress->{0}->suburb->toBe('Adelaide')
        ->addresses->previousAddress->{0}->state->toBe(State::SA()->value)
        ->addresses->previousAddress->{0}->postcode->toBe('5000')
        ->addresses->previousAddress->{0}->timeAtAddressInMonths->toBe(5)
        ->addresses->previousAddress->{0}->residentialStatus->toBe(ResidentialStatus::renter()->value)
        ->addresses->previousAddress->{1}->addressId->toContain($address2->address->id)
        ->addresses->previousAddress->{1}->timeAtAddressInMonths->toBe(12);
});

it('maps employments', function () {
    Date::setTestNow('2021-01-01');

    $application = Application::factory()
        ->owned()
        ->consumerIndividual()
        ->create();

    $primary = $application->primaryApplicant();

    $primary->occupancies()->delete();
    $primary->incomes()->delete();
    $primary->assets()->delete();
    $application->addresses()->delete();
    $application->incomes()->delete();

    $primary->occupancies()->save(Occupancy::factory()
        ->current()
        ->create([
            'residential_situation' => ResidentialSituation::renterAgent()->value,
            'address_id' => Address::factory()->fakeStreet(),
            'start_date' => '2020-01-01',
        ])
    );

    $current = $primary->incomes()->save(Income::factory()->currentPaygEmployment()->make([
        'employment_job_status' => EmploymentJobStatus::fullTime()->value,
        'lender_pepper_occupation' => Occupation::AdvertisingManager->value,
        'start_date' => '2019-02-02',
    ]));

    $secondary = $primary->incomes()->save(Income::factory()->currentPaygEmployment()->make([
        'income_situation' => IncomeSituation::secondary()->value,
        'employment_job_status' => EmploymentJobStatus::fullTime()->value,
        'start_date' => '2019-01-01',
    ]));

    $previous = $primary->incomes()->save(Income::factory()->previousPaygEmployment()->make([
        'employment_job_status' => EmploymentJobStatus::partTime()->value,
        'start_date' => '2018-04-04',
        'end_date' => '2018-06-06',
    ]));

    expect(PrimaryIndividualApplicant::fromModel($primary->refresh())->toArray())
        ->employments->{0}->employmentId->toContain($current->id)
        ->employments->{0}->type->toBe(EmploymentType::fullTime()->value)
        ->employments->{0}->status->toBe(IncomeStatus::current()->value)
        ->employments->{0}->occupation->toBe(Occupation::AdvertisingManager->value)
        ->employments->{0}->timeAtEmploymentInMonths->toBe(23)
        ->employments->{1}->employmentId->toContain($secondary->id)
        ->employments->{1}->type->toBe(EmploymentType::fullTime()->value)
        ->employments->{1}->status->toBe(IncomeStatus::current()->value)
        ->employments->{1}->timeAtEmploymentInMonths->toBe(24)
        ->employments->{2}->employmentId->toContain($previous->id)
        ->employments->{2}->type->toBe(EmploymentType::partTime()->value)
        ->employments->{2}->status->toBe(IncomeStatus::previous()->value)
        ->employments->{2}->timeAtEmploymentInMonths->toBe(2);
});

it('only maps mappable employments (the rest are displayed as incomes in serviceability)', function (Kinds\Income $kind, int $expected) {
    $application = Application::factory()
        ->owned()
        ->consumerIndividual()
        ->create();

    $primary = $application->primaryApplicant();

    $primary->occupancies()->delete();
    $primary->incomes()->delete();
    $primary->assets()->delete();
    $application->addresses()->delete();
    $application->incomes()->delete();

    $primary->occupancies()->save(Occupancy::factory()
        ->current()
        ->create([
            'residential_situation' => ResidentialSituation::renterAgent()->value,
            'address_id' => Address::factory()->fakeStreet(),
            'start_date' => '2020-01-01',
        ])
    );

    $primary->incomes()->save(Income::factory()->currentPaygEmployment()->make([
        'kind_id' => $kind->value,
        'employment_job_status' => EmploymentJobStatus::fullTime()->value,
        'lender_pepper_occupation' => Occupation::AdvertisingManager->value,
        'start_date' => '2019-02-02',
        'no_income_reason' => NoIncomeReason::Student->value,
    ]));

    expect(PrimaryIndividualApplicant::fromModel($primary->refresh())->toArray())
        ->employments->toHaveCount($expected);
})->with([
    'self employed' => [fn () => Kinds\Income::selfEmployed(), 1],
    'no income' => [fn () => Kinds\Income::noIncome(), 1],
    'centrelink' => [fn () => Kinds\Income::childCareBenefit(), 1],
    'something else' => [fn () => Kinds\Income::businessIncome(), 0],
]);

it('maps an employer', function () {
    $income = Income::factory()->currentPaygEmployment()->create([
        'address_id' => Address::factory()->fakeStreet(),
        'employment_contact_person' => 'Mr Foo Bar',
        'employer_name' => 'Foo Bar Business',
        'abn' => '11 111 111 111',
        'contact_person_direct_mobile' => '0400 000 000',
        'employment_contact_phone' => '08 8000 0000',
        'lender_pepper_industry' => IndustryType::AccommodationAndFoodServices->value,
    ]);

    expect(Employer::fromModel($income)->toArray())
        ->address->not->toBeNull()
        ->contactName->toBe('Mr Foo Bar')
        ->name->toBe('Foo Bar Business')
        ->industry->toBe(IndustryType::AccommodationAndFoodServices->value)
        ->ABN->toBe('11111111111')
        ->mobile->toBe('0400000000')
        ->phone->toBe('0880000000');
});

dataset('relationshipProvider', function () {
    yield 'De Facto' => [
        fn () => RelationshipWithPrimaryIndividualApplicant::deFacto(),
        'DeFacto',
    ];

    yield 'Spouse' => [
        fn () => RelationshipWithPrimaryIndividualApplicant::spouse(),
        'Married',
    ];
});
