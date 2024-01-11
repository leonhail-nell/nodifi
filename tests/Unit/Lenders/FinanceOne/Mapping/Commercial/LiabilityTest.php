<?php

declare(strict_types=1);

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\Liability as FinanceOneLiability;
use App\Lenders\Integrations\FinanceOne\Enum\CreditFacility;
use App\Lenders\Integrations\FinanceOne\Enum\StandardLiability;
use App\Models\Application\Expense;
use App\Models\Application\Liability;
use App\Nodifi\Enum\Kinds\Liability as LiabilityKind;
use App\Nodifi\Money\Money;
use Tests\Unit\Lenders\FinanceOne\Commercial\ApplicationSubmission;

uses(ApplicationSubmission::class)->group(
    'Lenders',
    'Lenders-Submission',
    'Lenders-FinanceOne',
    'Lenders-FinanceOne-Mapping'
);

it('correctly maps the general liability', function (string $standardLiability, string $expected) {
    $business = $this->application->primaryBusiness();

    $business->liabilities()->save(
        Liability::factory()->create([
            'kind_id' => LiabilityKind::{$standardLiability}()->value,
            'interest_rate' => 3.75,
            'to_be_paid_out' => 'Yes',
            'financial_institution' => 'AMP',
            'amount_owing' => 4000,
        ])
    );

    $expense = $business->expenses()->save(
        Expense::factory()->mortgageOwner()->create()
    );

    $this->application->expenses()->save($expense);

    $liability = FinanceOneLiability::fromBusiness(
        $this->application->primaryBusiness()
    );

    expect($liability->general[0]->type)->toBe(StandardLiability::{$expected}());
    expect($liability->general[0]->balance)->toEqual(Money::make(4000));
    expect($liability->general[0]->owedTo)->toBe('AMP');
    expect($liability->general[0]->monthlyPayment)->toEqual(Money::make(0));
})->with('standardLiabilityProvider');

it('correctly maps the credit facilities liability', function (string $creditFacility, string $expected) {
    $business = $this->application->primaryBusiness();
    $business->liabilities()->save(
        Liability::factory()->create([
            'kind_id' => LiabilityKind::{$creditFacility}()->value,
            'interest_rate' => 5,
            'to_be_paid_out' => 'No',
            'financial_institution' => 'Latitude',
            'credit_limit' => 80000,
            'amount_owing' => 1000,
        ])
    );
    $expense = $business->expenses()->save(
        Expense::factory()->fuelCard()->create()
    );

    $this->application->expenses()->save($expense);

    $liability = FinanceOneLiability::fromBusiness(
        $this->application->primaryBusiness()
    );

    expect($liability->creditFacilities[0]->type)->toBe(CreditFacility::{$expected}());
    expect($liability->creditFacilities[0]->creditLimit)->toEqual(Money::make(80000));
    expect($liability->creditFacilities[0]->balance)->toEqual(Money::make(1000));
    expect($liability->creditFacilities[0]->owedTo)->toBe('Latitude');
})->with('creditCardProvider');

dataset('creditCardProvider', function () {
    return [
        'Credit Card' => ['creditCard', 'creditCard'],
        'Line of Credit Secured' => ['lineOfCreditUnsecured', 'creditCard'],
        'Store Card' => ['storeCard', 'storeCard'],
    ];
});

dataset('standardLiabilityProvider', function () {
    return [
        'Other Liability' => ['otherLiability', 'otherLiability'],
        'Mortgage' => ['mortgageInvestment', 'mortgage'],
        'Payday Loan' => ['payDayLoan', 'payDayLoan'],
    ];
});
