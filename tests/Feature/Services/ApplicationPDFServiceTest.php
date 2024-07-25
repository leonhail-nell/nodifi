<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Nodifi\Enum\Kinds\Loan as LoanKind;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Enum\Values\MedicareColourOfCard;
use App\Nodifi\Enum\Values\SaleType;
use App\Traits\AppPDF;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    AppPDF::class,
)->group('Services');

it('should only include fields starts with living', function () {
    /** @var \App\Models\Application\Application */
    $application = Application::factory()->consumerIndividual()->create();

    $appPDFResult = self::getExpenses($application->expenses);

    expect($appPDFResult)->toBe([
        [
            [
                'Type' => 'Living Child Care Fees',
                'Owners' => 'Jane Smith',
                'Amount' => '$100',
            ],
            [
                'Type' => 'Living Education',
                'Owners' => 'Jane Smith',
                'Amount' => '$100',
            ],
            [
                'Type' => 'Living Family Maintenance',
                'Owners' => 'Jane Smith',
                'Amount' => '$100',
            ],
            [
                'Type' => 'Living Food And Clothing',
                'Owners' => 'Jane Smith',
                'Amount' => '$100',
            ],
            [
                'Type' => 'Living Insurance',
                'Owners' => 'Jane Smith',
                'Amount' => '$100',
            ],
            [
                'Type' => 'Living Lifestyle',
                'Owners' => 'Jane Smith',
                'Amount' => '$100',
            ],
            [
                'Type' => 'Living Other Living Expenses',
                'Owners' => 'Jane Smith',
                'Amount' => '$100',
            ],
            [
                'Type' => 'Living Transport',
                'Owners' => 'Jane Smith',
                'Amount' => '$100',
            ],
            [
                'Type' => 'Living TV And Communications',
                'Owners' => 'Jane Smith',
                'Amount' => '$100',
            ],
            [
                'Type' => 'Living Utilities And Rates',
                'Owners' => 'Jane Smith',
                'Amount' => '$100',
            ],
        ],
        '$1,000',
    ]);
});

it('includes drivers license details', function () {
    /** @var \App\Models\Application\Application */
    $application = Application::factory()->consumerIndividual()->create();
    $application->primaryApplicant()->update([
        'drivers_licence_state' => 'South Australia',
        'drivers_licence_expiry' => Date::parse('2023-12-31'),
        'drivers_licence_number' => 'AB1234',
        'drivers_licence_card_number' => '10293847',
    ]);

    $appPDFResult = self::getRoleData($application->primaryApplicant(), $application->primaryApplicant()->name(), $application, 'Asset Finance');

    expect($appPDFResult['Detailed Information']['Identification']['Drivers Licence State'])->toBe('South Australia');
    expect($appPDFResult['Detailed Information']['Identification']['Drivers Licence Number'])->toBe('AB1234');
    expect($appPDFResult['Detailed Information']['Identification']['Drivers Licence Card Number'])->toBe('10293847');
    expect($appPDFResult['Detailed Information']['Identification']['Drivers Licence Expiry'])->toBe('31 Dec 2023');
});

it('includes medicare details', function () {
    /** @var \App\Models\Application\Application */
    $application = Application::factory()->consumerIndividual()->create();
    $application->primaryApplicant()->update([
        'medicare_number' => '1029384756',
        'medicare_expiry' => today()->endOfYear(),
        'medicare_colour_of_card' => MedicareColourOfCard::green(),
        'medicare_position_on_card' => 1,
    ]);

    $appPDFResult = self::getRoleData($application->primaryApplicant(), $application->primaryApplicant()->name(), $application, 'Asset Finance');

    expect($appPDFResult['Detailed Information']['Identification']['Medicare Number'])->toBe('1029384756');
    expect($appPDFResult['Detailed Information']['Identification']['Medicare Position On Card'])->toBe(1);
});

it('correctly computes expenses based on frequency', function () {
    /** @var \App\Models\Application\Application */
    $application = Application::factory()->consumerIndividual()->create();
    $application->primaryApplicant()->update([
        'medicare_number' => '1029384756',
        'medicare_expiry' => today()->endOfYear(),
        'medicare_colour_of_card' => MedicareColourOfCard::green(),
        'medicare_position_on_card' => 1,
    ]);

    $application->expenses()->delete();

    $expenses = $application->expenses()->saveMany([
        Expense::factory()->renterAgent()->create([
            'payment_frequency' => (string) Frequency::fortnightly(),
            'payment_amount' => 800,
        ]),
        Expense::factory()->livingExpenses()->create([
            'payment_frequency' => (string) Frequency::monthly(),
            'payment_amount' => 1010,
            'living_food_and_clothing' => 100,
            'living_transport' => 100,
            'living_utilities_and_rates' => 100,
            'living_lifestyle' => 100,
            'living_tv_and_communications' => 100,
            'living_child_care_fees' => 100,
            'living_family_maintenance' => 100,
            'living_insurance' => 100,
            'living_education' => 110,
            'living_other_living_expenses' => 100,
        ]),
    ]);

    $appPDFResult = self::getExpenses($application->expenses);

    expect($appPDFResult[0])
        ->toContain([
            'Type' => 'Renter - Agent',
            'Owners' => '',
            'Amount' => '$1,733',
        ]);

    expect($appPDFResult[1])->toBe('$2,743');
});

it('correctly pull out loan actual fields data', function () {
    /** @var \App\Models\Application\Application */
    $application = Application::factory()->consumerIndividual()->create();
    $application->loan->update([
        'kind_id' => (string) LoanKind::individual(),
        'loan_type' => (string) LoanType::assetFinance(),
        'actual_required_loan_amount' => '45000',
        'actual_term_months' => '60',
        'sale_type' => (string) SaleType::dealer(),
        'actual_payment_frequency' => 'Monthly',
        'actual_payment_terms' => 'In Arrears',
        'actual_monthly_payments' => '12345',
        'actual_balloon' => '10000',
    ]);

    $appPDFResult = self::getLoanData($application);

    expect($appPDFResult)
        ->toEqualCanonicalizing([
            'Kind' => 'Individual',
            'Loan Type' => 'Asset Finance',
            'Required Loan Amount' => '$45,000',
            'Requested Loan Term' => '60 Months',
            'Vendor Type' => 'Dealer',
            'Requested Payment Frequency' => 'Monthly',
            'Payment Terms' => 'In Arrears',
            'Budget Payment Amount' => '$12,345',
            'Balloon' => '$10,000',
        ]);
});
