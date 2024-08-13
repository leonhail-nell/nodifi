<?php

declare(strict_types=1);

use App\Equifax\Data\ScoreSeeker\DriversLicenseData;
use Tests\Fakes\Equifax\FakeScoreSeekerRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps drivers license data correctly', function () {
    expect(DriversLicenseData::from(new FakeScoreSeekerRequest()))
        ->toArray()->toMatchSnapshot()

        ->driversLicenceNumber->toBe('758811G');
});

it('maps null drivers license', function (?string $driversLicenceNumber) {
    expect(DriversLicenseData::from(new FakeScoreSeekerRequest([
        'driversLicenceNumber' => $driversLicenceNumber,
    ]))->toArray())
        ->toEqual([
            'scor:number' => null,
        ]);
})->with([
    'Null input' => [null],
    'Empty input' => [''],
    'Only whitespace' => [' '],
]);
