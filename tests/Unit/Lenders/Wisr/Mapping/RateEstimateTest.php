<?php

declare(strict_types=1);

use App\Lenders\Integrations\Wisr\DataTransferObjects\RateEstimate;
use Tests\Unit\Lenders\Wisr\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-Wisr', 'Lenders-Wisr-Actions');

it('correctly sets loan purpose', function (string $loanType, string $purpose, string $expected) {
    $application = $this->traveler->getApplication();
    $application->loan->update([
        'loan_type' => $loanType,
        'personal_loan_reason' => $purpose,
    ]);

    expect(RateEstimate::fromModel($application)->toArray()['loanPurpose'])->toBe($expected);
})->with('loanDataProvider');

it('returns null secured asset details when app is unsecured', function () {
    $application = $this->traveler->getApplication();
    $application->loan->update([
        'loan_type' => 'Unsecured',
    ]);

    expect(RateEstimate::fromModel($application)->toArray()['securedAssetDetails'])->toBeNull();
});

dataset('loanDataProvider', function () {
    return [
        'Secured' => ['Asset Finance', 'Motor or Leisure Vehicle', 'car'],
        'Unsecured' => ['Unsecured', 'Home Improvements', 'home-improvements'],
        'Unsecured - Vehicle Repairs' => ['Unsecured', 'Vehicle Repairs', 'car'],
    ];
});
