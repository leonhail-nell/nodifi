<?php

declare(strict_types=1);

use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\AdditionalIndividualApplicant;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\PrimaryIndividualApplicant;
use App\Lenders\Integrations\Pepper\Enum\RelationshipWithPrimaryIndividualApplicant;
use App\Models\Application\Application;
use Database\Seeders\Tests\Applications\Consumer\PepperSeeder;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Unit\Lenders\Pepper\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Pepper', 'Lenders-Pepper-Mapping');

beforeEach(function () {
    $this->seed(PepperSeeder::class);

    $this->application = Application::firstWhere('guid', PepperSeeder::APPLICATION_SECURED_PEPPER);
});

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

it('correctly maps relationship with primary applicant for additional applicant', function (callable $relationshipEnum, string $relationship) {
    $applicant = $this->application->people->first->isNonPrimaryApplicant();
    $applicant->update([
        'lender_pepper_relationship' => $relationship,
    ]);

    EnumAssertions::assertSameEnum(
        $relationshipEnum(),
        AdditionalIndividualApplicant::fromModel($applicant)->relationshipWithprimaryIndividualApplicant
    );
})->with('relationshipProvider');

dataset('relationshipProvider', function () {
    yield 'De Facto' => [
        fn () => RelationshipWithPrimaryIndividualApplicant::deFacto(),
        'Defacto',
    ];

    yield 'Spouse' => [
        fn () => RelationshipWithPrimaryIndividualApplicant::spouse(),
        'Spouse',
    ];
});
