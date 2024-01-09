<?php

declare(strict_types=1);

use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Declarations;
use App\Models\Application\Application;
use App\Models\Application\Loan;
use App\Models\Application\Person;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-Wisr', 'Lenders-Wisr-Actions');

it('correctly sets declarations object', function () {
    $application = Application::factory()->withCommitments()->create();
    $person = $application->people()->save(
        Person::factory()->primaryPerson()->make()
    );
    $application->loan()->save(
        Loan::factory()->make([
            'selected_lender_quote_algorithm_slug' => 'nod-asset-wisr',
        ])
    );

    expect(
        $declarations = Declarations::fromModel($person)->toArray()
    )->toMatchSnapshot();

    expect($declarations['acknowledgeWisrLendingCriteria'])->toBeTrue();
    expect($declarations['electronicCommunicationConsent'])->toBeTrue();
    expect($declarations['hardCreditEnquiryConsent'])->toBeTrue();
    expect($declarations['identityCheckConsent'])->toBeTrue();
    expect($declarations['legalAuthorityToSubmit'])->toBeTrue();
    expect($declarations['privacyConsent'])->toBeTrue();
});

it('handles submit application declarations terms per term group', function (string $lender, string $loanType) {
    $application = Application::factory()->withCommitments()->create();
    $person = $application->people()->save(
        Person::factory()->primaryPerson()->make()
    );
    $application->loan()->save(
        Loan::factory()->make([
            'loan_type' => $loanType,
            'selected_lender_quote_algorithm_slug' => $lender,
        ])
    );

    expect(
        Declarations::fromModel($person)->toArray()
    )->toMatchSnapshot();
})->with('termGroupProvider');

dataset('termGroupProvider', function () {
    return [
        'wisr-asset-submission' => ['nod-personal-wisr', 'Secured'],
        'wisr-personal-submission' => ['nod-personal-wisr', 'Unsecured'],
    ];
});
