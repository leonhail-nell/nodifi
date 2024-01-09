<?php

declare(strict_types=1);

use App\Lenders\Integrations\Wisr\DataTransferObjects\Applicant\Identities\DriverLicence;
use App\Lenders\Integrations\Wisr\DataTransferObjects\Applicant\Identities\Medicare;
use App\Lenders\Integrations\Wisr\DataTransferObjects\Applicant\Identities\Passport;
use App\Models\Application\Person;
use Illuminate\Support\Carbon;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-Wisr', 'Lenders-Wisr-Actions');

beforeEach(function () {
    Carbon::setTestNow('2023-02-21');
});

it('handles applicant with drivers licence details', function () {
    /** @var \App\Models\Application\Person */
    $person = Person::factory()->withDriversLicence()->make();

    expect($dto = DriverLicence::fromModel($person)->toArray())->toMatchSnapshot();

    expect($dto['expiryDate'])->toBe('31/12/2023');
    expect($dto['state'])->toBe('sa');
});

it('handles applicant without drivers licence details', function () {
    expect(DriverLicence::fromModel(
        /** @var \App\Models\Application\Person */
        Person::factory()->withoutDriversLicence()->make()
    ))->toBeNull();
});

it('handles applicant with medicare details', function () {
    /** @var \App\Models\Application\Person */
    $person = Person::factory()->withMedicare()->make([
        'middle_name' => 'drake',
    ]);

    expect(
        $dto = Medicare::fromModel($person)->toArray()
    )->toMatchSnapshot();

    expect($dto['cardColour'])->toBe('Green');
    expect($dto['expiryDate'])->toBe('12/2023');
    expect($dto['middleNameInitial'])->toBe('D');
});

it('handles without medicare details', function () {
    expect(Medicare::fromModel(
        /** @var \App\Models\Application\Person */
        Person::factory()->withoutMedicare()->make()
    ))->toBeNull();
});

it('handles applicant middle name for medicare', function (?string $middleName, ?string $expected) {
    /** @var \App\Models\Application\Person */
    $person = Person::factory()->withMedicare()->make([
        'middle_name' => $middleName,
    ]);

    expect(
        $dto = Medicare::fromModel($person)->toArray()
    )->toMatchSnapshot();

    expect($dto['cardColour'])->toBe('Green');
    expect($dto['expiryDate'])->toBe('12/2023');
    expect($dto['middleNameInitial'])->toBe($expected);
})->with('middleNameProvider');

it('handles applicant with passport details', function () {
    /** @var \App\Models\Application\Person */
    $person = Person::factory()->withPassport()->make();

    expect(
        $dto = Passport::fromModel($person)->toArray()
    )->toMatchSnapshot();

    expect($dto['country'])->toBe('australia');
});

it('handles without passport details', function () {
    expect(Passport::fromModel(
        /** @var \App\Models\Application\Person */
        Person::factory()->withoutPassport()->make()
    ))->toBeNull();
});

dataset('middleNameProvider', function () {
    return [
        'null' => [null, null],
        'empty string' => ['', null],
        'actual value' => ['Drake', 'D'],
    ];
});
