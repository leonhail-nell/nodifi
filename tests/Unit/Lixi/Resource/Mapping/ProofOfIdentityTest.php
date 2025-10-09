<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\ProofOfIdentity;
use Illuminate\Support\Arr;
use Illuminate\Testing\Assert;
use Tests\Unit\Lixi\Resource\Mapping;

uses(Mapping::class)
    ->group('Lixi', 'Lixi-Mapping');

it('identifies a drivers licence', function () {
    $proof = new ProofOfIdentity($this->fixture('drivers-licence'));

    expect($proof->isAustralianDriversLicence())->toBeTrue();
    expect($proof->stateOfIssue()->isSA())->toBeTrue();

    Assert::assertArraySubset([
        'drivers_licence_number' => 'BT12234',
        'drivers_licence_state' => 'South Australia',
        'drivers_licence_card_number' => null,
        'drivers_licence_expiry' => '2023-11-03',
    ], $proof->toNodifi());
});

it('identifies a drivers licence by document type', function () {
    $proof = new ProofOfIdentity($this->fixture('drivers-licence-by-document-type'));

    expect($proof->isAustralianDriversLicence())->toBeTrue();
    expect($proof->stateOfIssue()->isSA())->toBeTrue();

    Assert::assertArraySubset([
        'drivers_licence_number' => 'BT12234',
        'drivers_licence_state' => 'South Australia',
        'drivers_licence_card_number' => null,
        'drivers_licence_expiry' => '2023-11-03',
    ], $proof->toNodifi());
});

it('identifies a passport', function () {
    $proof = new ProofOfIdentity($this->fixture('passport'));

    expect($proof->isPassport())->toBeTrue();
    expect($proof->stateOfIssue()->isVIC())->toBeTrue();

    Assert::assertArraySubset([
        'passport_number' => '987665',
        'passport_expiry' => '2022-09-07',
        'passport_issue_date' => '2015-05-21',
        'passport_country_of_issue' => 'Australia',
    ], $proof->toNodifi());
});

it('identifies a passport by document type', function () {
    $proof = new ProofOfIdentity($this->fixture('passport-by-document-type'));

    expect($proof->isPassport())->toBeTrue();
    expect($proof->stateOfIssue()->isVIC())->toBeTrue();

    Assert::assertArraySubset([
        'passport_number' => '987665',
        'passport_expiry' => '2022-09-07',
        'passport_issue_date' => '2015-05-21',
        'passport_country_of_issue' => 'Australia',
    ], $proof->toNodifi());
});

it('identifies a medicare card', function () {
    $proof = new ProofOfIdentity($this->fixture('medicare-card'));

    expect($proof->isMedicare())->toBeTrue();

    Assert::assertArraySubset([
        'medicare_number' => '12345678 1',
        'medicare_expiry' => '2022-09-07',
    ], $proof->toNodifi());
});

it('identifies a medicare card without individual reference number', function () {
    $fixture = tap($this->fixture('medicare-card'), function (&$fixture) {
        Arr::forget($fixture, 'MedicareCard.@IndividualReferenceNumber');
    });

    $proof = new ProofOfIdentity($fixture);

    expect($proof->isMedicare())->toBeTrue();

    Assert::assertArraySubset([
        'medicare_number' => '12345678',
        'medicare_expiry' => '2022-09-07',
    ], $proof->toNodifi());
});

it('handles missing drivers licence expiry', function () {
    $proof = new ProofOfIdentity([
        '@DocumentType' => 'Other',
        '@OtherDescription' => 'Drivers Licence Australia',
        '@PlaceOfIssue' => 'QLD',
    ]);

    Assert::assertArraySubset([
        'drivers_licence_state' => 'Queensland',
        'drivers_licence_expiry' => null,
    ], $proof->toNodifi());
});

it('handles missing passport expiry', function () {
    $proof = new ProofOfIdentity([
        '@DocumentType' => 'Australian Passport',
    ]);

    Assert::assertArraySubset([
        'passport_expiry' => null,
    ], $proof->toNodifi());
});

it('handles valid drivers licence state', function () {
    $proof = new ProofOfIdentity([
        '@DocumentType' => 'Other',
        '@OtherDescription' => 'Drivers Licence Australia',
        '@PlaceOfIssue' => 'QLD',
    ]);

    expect($proof->toNodifi())
        ->{'drivers_licence_state'}
        ->toBe('Queensland');
});

it('handles invalid drivers licence state', function () {
    $proof = new ProofOfIdentity([
        '@DocumentType' => 'Other',
        '@OtherDescription' => 'Drivers Licence Australia',
        '@PlaceOfIssue' => 'AUSTRALIA',
    ]);

    expect($proof->toNodifi())
        ->{'drivers_licence_state'}
        ->toBeNull();
});
