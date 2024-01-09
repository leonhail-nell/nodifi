<?php

declare(strict_types=1);

use App\Lenders\Integrations\Wisr\DataTransferObjects\RateEstimate\Declarations;
use App\Models\Application\Application;
use App\Models\Application\Loan;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-Wisr', 'Lenders-Wisr-Actions');

it('correctly sets rate estimate declarations object', function () {
    $application = Application::factory()->withCommitments()->create();
    $application->loan()->save(
        Loan::factory()->make([
            'selected_lender_quote_algorithm_slug' => 'nod-asset-wisr',
        ])
    );

    expect(
        $declarations = Declarations::fromModel($application)->toArray()
    )->toMatchSnapshot();

    expect($declarations['accessSeekerCreditReportConsent'])->toBeTrue();
    expect($declarations['electronicCommunicationConsent'])->toBeTrue();
    expect($declarations['meetsEligibility'])->toBeTrue();
    expect($declarations['privacyConsent'])->toBeTrue();
});

it('handles rate estimate declarations terms per term group', function (string $lender, string $loanType) {
    $application = Application::factory()->withCommitments()->create();
    $application->loan()->save(
        Loan::factory()->make([
            'loan_type' => $loanType,
            'selected_lender_quote_algorithm_slug' => $lender,
        ])
    );

    expect(
        Declarations::fromModel($application)->toArray()
    )->toMatchSnapshot();
})->with('termGroupProvider');

dataset('termGroupProvider', function () {
    return [
        'wisr-asset-submission' => ['nod-personal-wisr', 'Secured'],
        'wisr-personal-submission' => ['nod-personal-wisr', 'Unsecured'],
    ];
});
