<?php

declare(strict_types=1);

use App\ApplicationForms\Enums\IdInformationType;
use App\ApplicationForms\People\Actions\DeletePersonIdInformation;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Country;
use App\Nodifi\Enum\Values\MedicareColourOfCard;
use App\Nodifi\Enum\Values\State;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->action = app(DeletePersonIdInformation::class);

    $this->person = Person::factory()->create([
        'drivers_licence_number' => 'DL123456',
        'drivers_licence_expiry' => '2025-12-31',
        'drivers_licence_state' => State::victoria()->value,
        'drivers_licence_card_number' => 'CARD123',
        'medicare_number' => '1234567890',
        'medicare_expiry' => '2025-12-31',
        'medicare_position_on_card' => 1,
        'medicare_colour_of_card' => MedicareColourOfCard::green()->value,
        'passport_number' => 'PA123456',
        'passport_expiry' => '2025-12-31',
        'passport_issue_date' => '2020-01-01',
        'passport_country_of_issue' => Country::australia()->value,
        'proof_of_age_card_number' => 'POA123',
        'proof_of_age_card_state' => State::southAustralia()->value,
    ]);
});

it('deletes drivers licence information only', function () {
    $this->action->__invoke($this->person, IdInformationType::DriversLicence);

    expect($this->person->refresh())
        ->drivers_licence_number->toBeNull()
        ->drivers_licence_expiry->toBeNull()
        ->drivers_licence_state->toBeNull()
        ->drivers_licence_card_number->toBeNull()
        ->medicare_number->toBe('1234567890')
        ->medicare_expiry->format('Y-m-d')->toBe('2025-12-31')
        ->medicare_position_on_card->toBe(1)
        ->medicare_colour_of_card->toBe(MedicareColourOfCard::green())
        ->passport_number->toBe('PA123456')
        ->passport_expiry->format('Y-m-d')->toBe('2025-12-31')
        ->passport_issue_date->format('Y-m-d')->toBe('2020-01-01')
        ->passport_country_of_issue->toBe(Country::australia())
        ->proof_of_age_card_number->toBe('POA123')
        ->proof_of_age_card_state->toBe(State::southAustralia()->value);
});

it('deletes medicare information only', function () {
    $this->action->__invoke($this->person, IdInformationType::Medicare);

    expect($this->person->refresh())
        ->medicare_number->toBeNull()
        ->medicare_expiry->toBeNull()
        ->medicare_position_on_card->toBeNull()
        ->medicare_colour_of_card->toBeNull()
        ->drivers_licence_number->toBe('DL123456')
        ->drivers_licence_expiry->format('Y-m-d')->toBe('2025-12-31')
        ->drivers_licence_state->toBe((string) State::victoria())
        ->drivers_licence_card_number->toBe('CARD123')
        ->passport_number->toBe('PA123456')
        ->passport_expiry->format('Y-m-d')->toBe('2025-12-31')
        ->passport_issue_date->format('Y-m-d')->toBe('2020-01-01')
        ->passport_country_of_issue->toBe(Country::australia())
        ->proof_of_age_card_number->toBe('POA123')
        ->proof_of_age_card_state->toBe((string) State::southAustralia());
});

it('deletes passport information only', function () {
    $this->action->__invoke($this->person, IdInformationType::Passport);

    expect($this->person->refresh())
        ->passport_number->toBeNull()
        ->passport_country_of_issue->toBeNull()
        ->passport_issue_date->toBeNull()
        ->passport_expiry->toBeNull()
        ->drivers_licence_number->toBe('DL123456')
        ->drivers_licence_expiry->format('Y-m-d')->toBe('2025-12-31')
        ->drivers_licence_state->toBe((string) State::victoria())
        ->drivers_licence_card_number->toBe('CARD123')
        ->medicare_number->toBe('1234567890')
        ->medicare_expiry->format('Y-m-d')->toBe('2025-12-31')
        ->medicare_position_on_card->toBe(1)
        ->medicare_colour_of_card->toBe(MedicareColourOfCard::green())
        ->proof_of_age_card_number->toBe('POA123')
        ->proof_of_age_card_state->toBe(State::southAustralia()->value);
});

it('deletes proof of age information only', function () {
    $this->action->__invoke($this->person, IdInformationType::ProofOfAge);

    expect($this->person->refresh())
        ->proof_of_age_card_number->toBeNull()
        ->proof_of_age_card_state->toBeNull()
        ->drivers_licence_number->toBe('DL123456')
        ->drivers_licence_expiry->format('Y-m-d')->toBe('2025-12-31')
        ->drivers_licence_state->toBe((string) State::victoria())
        ->drivers_licence_card_number->toBe('CARD123')
        ->medicare_number->toBe('1234567890')
        ->medicare_expiry->format('Y-m-d')->toBe('2025-12-31')
        ->medicare_position_on_card->toBe(1)
        ->medicare_colour_of_card->toBe(MedicareColourOfCard::green())
        ->passport_number->toBe('PA123456')
        ->passport_expiry->format('Y-m-d')->toBe('2025-12-31')
        ->passport_issue_date->format('Y-m-d')->toBe('2020-01-01')
        ->passport_country_of_issue->toBe(Country::australia());
});

it('handles deletion when id information is already null', function () {
    $personWithNulls = Person::factory()->create([
        'drivers_licence_number' => null,
        'drivers_licence_expiry' => null,
        'drivers_licence_state' => null,
        'drivers_licence_card_number' => null,
        'medicare_number' => '1234567890',
    ]);

    $this->action->__invoke($personWithNulls, IdInformationType::DriversLicence);

    expect($personWithNulls->refresh())
        ->drivers_licence_number->toBeNull()
        ->drivers_licence_expiry->toBeNull()
        ->drivers_licence_state->toBeNull()
        ->drivers_licence_card_number->toBeNull()
        ->medicare_number->toBe('1234567890');
});
