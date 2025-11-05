<?php

declare(strict_types=1);

use App\Lenders\Integrations\Pepper\ApplicantIdentifiers\DriversLicence;
use App\Lenders\Integrations\Pepper\Enum\State;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values;
use Tests\Unit\Lenders\Pepper\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Pepper', 'Lenders-Pepper-Mapping');

it('maps from a drivers licence', function () {
    $person = Person::factory()->create([
        'drivers_licence_number' => '111',
        'drivers_licence_expiry' => '2030-05-25',
        'drivers_licence_state' => Values\State::southAustralia()->value,
        'drivers_licence_card_number' => '222',
    ]);

    expect(DriversLicence::fromModel($person)->toArray())
        ->number->toBe('111')
        ->expiry->toBe('2030-05-25')
        ->state->toBe(State::SA()->value)
        ->cardNumber->toBe('222');
});

it('maps `null` from a drivers licence', function () {
    $person = Person::factory()->create([
        'drivers_licence_number' => null,
        'drivers_licence_expiry' => null,
        'drivers_licence_state' => null,
        'drivers_licence_card_number' => null,
    ]);

    expect(DriversLicence::fromModel($person))
        ->number->toBeNull()
        ->expiry->toBeNull()
        ->state->toBeNull()
        ->cardNumber->toBeNull();
});
