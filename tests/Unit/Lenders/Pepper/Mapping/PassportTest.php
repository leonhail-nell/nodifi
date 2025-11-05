<?php

declare(strict_types=1);

use App\Lenders\Integrations\Pepper\ApplicantIdentifiers\Passport;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values;
use Tests\Unit\Lenders\Pepper\ApplicationSubmission;

uses(ApplicationSubmission::class);

it('maps from a passport', function () {
    $person = Person::factory()->create([
        'passport_country_of_issue' => Values\Country::australia()->value,
        'passport_number' => '111',
        'passport_expiry' => '2030-05-25',
    ]);

    expect(Passport::fromModel($person)->toArray())
        ->number->toBe('111')
        ->expiry->toBe('2030-05-25')
        ->country->toBe('AUS');
});

it('maps `null` from a passport', function () {
    $person = Person::factory()->create([
        'passport_country_of_issue' => null,
        'passport_number' => null,
        'passport_expiry' => null,
    ]);

    expect(Passport::fromModel($person)->toArray())
        ->number->toBeNull()
        ->expiry->toBeNull()
        ->country->toBeNull();
});
