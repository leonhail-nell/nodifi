<?php

declare(strict_types=1);

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Consumer\IndividualApplicant;
use App\Lenders\Integrations\Macquarie\Enum\ApplicantType;
use App\Models\Application\Address;
use App\Models\Application\Occupancy;
use App\Nodifi\Enum\Values\ApplicationType;
use Illuminate\Support\Facades\Date;
use Tests\Unit\Lenders\Macquarie\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Macquarie', 'Lenders-Macquarie-Mapping');

it('correctly maps individual applicant', function () {
    $this->application->calculation->forceFill([
        'application_type' => (string) ApplicationType::consumerIndividual(),
    ])->save();

    $individualApplicant = IndividualApplicant::fromPerson($this->application->getPrimaryPerson())->toArray();

    expect($individualApplicant)->toHaveKey('employment');
    expect($individualApplicant)->toHaveKey('financial_statement');
    expect($individualApplicant)->toMatchSnapshot();
});

it('returns correct individual application type', function () {
    $this->application->calculation->forceFill([
        'application_type' => (string) ApplicationType::consumerIndividual(),
    ])->save();

    $individualApplicant = IndividualApplicant::fromPerson($this->application->getPrimaryPerson())->toArray();

    expect(ApplicantType::individual()->value)->toBe($individualApplicant['individual_applicant_type']);
});

it('has zero values for spouse income', function () {
    $this->application->calculation->forceFill([
        'application_type' => (string) ApplicationType::consumerIndividual(),
    ])->save();

    $individualApplicant = IndividualApplicant::fromPerson($this->application->getPrimaryPerson())->toArray();

    expect($individualApplicant['financial_statement']['financial_income']['spouse_gross_income'])->toBe('0.00');
    expect($individualApplicant['financial_statement']['financial_income']['spouse_net_income'])->toBe('0.00');
});

it('does not return previous address if person has no previous address', function () {
    $this->application->getPrimaryPerson()->occupancies()->delete();

    $currentOccupancy = $this->application->getPrimaryPerson()->occupancies()->save(
        Occupancy::factory()->ownerOccupied()->current()->create([
            'start_date' => Date::parse('2018-01-01'),
            'application_id' => $this->application->id,
        ])
    );

    $currentAddress = $this->application->addresses()->save(
        Address::factory()->create([
            'street_number' => '6',
            'street_name' => 'Halton',
            'street_type' => 'St',
            'suburb' => 'Balcatta',
            'state' => 'Western Australia',
            'postcode' => '6021',
            'country' => 'Australia',
        ])
    );
    $currentAddress->occupancies()->save($currentOccupancy);

    $this->assertArrayNotHasKey('previous_address', IndividualApplicant::fromPerson($this->application->getPrimaryPerson())->toArray());
});

it('does not return previous address if current years at address greater than 3', function () {
    $this->application->getPrimaryPerson()->occupancies()->delete();

    $currentOccupancy = $this->application->getPrimaryPerson()->occupancies()->save(
        Occupancy::factory()->ownerOccupied()->current()->create([
            'start_date' => Date::parse('2018-01-01'),
            'application_id' => $this->application->id,
        ])
    );

    $previousOccupancy = $this->application->getPrimaryPerson()->occupancies()->save(
        Occupancy::factory()->ownerOccupied()->previous()->create([
            'start_date' => Date::parse('2013-01-01'),
            'end_date' => Date::parse('2020-03-01'),
            'application_id' => $this->application->id,
        ])
    );

    $currentAddress = $this->application->addresses()->save(
        Address::factory()->create([
            'street_number' => '6',
            'street_name' => 'Halton',
            'street_type' => 'St',
            'suburb' => 'Balcatta',
            'state' => 'Western Australia',
            'postcode' => '6021',
            'country' => 'Australia',
        ])
    );
    $currentAddress->occupancies()->save($currentOccupancy);

    $previousAddress = $this->application->addresses()->save(
        Address::factory()->create([
            'street_number' => '111',
            'street_name' => 'Haydn',
            'street_type' => 'Road',
            'suburb' => 'Payneham South',
            'state' => 'South Australia',
            'postcode' => '5070',
            'country' => 'Australia',
        ])
    );
    $previousAddress->occupancies()->save($previousOccupancy);

    $this->assertArrayNotHasKey('previous_address', IndividualApplicant::fromPerson($this->application->getPrimaryPerson())->toArray());
});
