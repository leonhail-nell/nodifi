<?php

declare(strict_types=1);

use App\Enums\Applications\ProductType;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds;
use App\NodifiCRM\Data\TROGenerator;
use Illuminate\Support\Str;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('generates a report for all product types', function (ProductType $productType) {
    Saloon::fake([
        LoginApiUser::class => MockResponse::fixture('salesforce/user/auth'),
        ExecuteQuery::class => MockResponse::make([
            'totalSize' => 1,
            'done' => true,
            'records' => [
                [
                    'Id' => 'testOwnerId1029',
                ],
            ],
        ]),
    ]);

    $application = Application::factory()
        ->withLoan([
            'product_type' => $productType,
        ])
        ->create();

    expect(app(TROGenerator::class)->fromApplication($application))
        ->toBeArray()
        ->OwnerId->toBe('testOwnerId1029');
})
    ->with([
        'Chattel Mortgage' => [
            ProductType::ChattelMortgageSSA,
        ],
        'Consumer Loan' => [
            ProductType::ConsumerLoan,
        ],
        'Personal Loan' => [
            ProductType::PersonalLoan,
        ],
        '(Novated) Lease' => [
            ProductType::LeaseNovatedLease,
        ],
        'Rental Operating Lease' => [
            ProductType::RentalOperatingLease,
        ],
        'Business Funding' => [
            ProductType::BusinessFunding,
        ],
        'Insurance Premium Funding' => [
            ProductType::InsurancePremiumFunding,
        ],
    ]);

it('excludes policy purchases when setting the loan description', function () {
    Saloon::fake([
        LoginApiUser::class => MockResponse::fixture('salesforce/user/auth'),
        ExecuteQuery::class => MockResponse::make([
            'totalSize' => 1,
            'done' => true,
            'records' => [
                [
                    'Id' => 'policyPurchaseOwner2021',
                ],
            ],
        ]),
    ]);

    $application = Application::factory()
        ->withLoan()
        ->withPurchases([
            'kind_id' => Kinds\Purchase::insurance()->value,
            'description' => 'Policy Insurance Purchase',
            'purchase_price' => 3000.00,
        ])
        ->withPurchases([
            'kind_id' => Kinds\Purchase::warranty()->value,
            'description' => 'Policy Warranty Purchase',
            'purchase_price' => 3000.00,
        ])
        ->withPurchases([
            'kind_id' => Kinds\Purchase::motorVehicle()->value,
            'description' => 'Vehicle',
            'purchase_price' => 3000.00,
            'year_of_manufacture' => '2021',
            'make' => 'Toyota',
            'model' => 'Corolla',
            'variant' => 'Ascent Sport',
        ])
        ->create();

    expect(app(TROGenerator::class)->fromApplication($application))
        ->toBeArray()
        ->Loan_Description__c->toBe('2021 Toyota Corolla Ascent Sport')
        ->Purchase_Price_Sum__c->toBe(3000.00);
});

it('trims characters of loan description', function () {
    Saloon::fake([
        LoginApiUser::class => MockResponse::fixture('salesforce/user/auth'),
        ExecuteQuery::class => MockResponse::make([
            'totalSize' => 1,
            'done' => true,
            'records' => [
                [
                    'Id' => 'characterTrimmer2025',
                ],
            ],
        ]),
    ]);

    $application = Application::factory()
        ->amortisation()
        ->withPurchases([
            'kind_id' => Kinds\Purchase::motorVehicle()->value,
            'purchase_price' => 3000.00,
            'year_of_manufacture' => '2021',
            'make' => Str::random(200),
            'model' => Str::random(200),
            'variant' => 'Ascent Sport',
        ])
        ->create();

    expect(app(TROGenerator::class)->fromApplication($application))
        ->toBeArray()
        ->Loan_Description__c->toHaveLength(255);
});

it('returns expected values', function () {
    Saloon::fake([
        LoginApiUser::class => MockResponse::fixture('salesforce/user/auth'),
        ExecuteQuery::class => MockResponse::make([
            'totalSize' => 1,
            'done' => true,
            'records' => [
                [
                    'Id' => 'expectedValue2025',
                ],
            ],
        ]),
    ]);

    $application = Application::factory()
        ->balancedAmortisation()
        ->create();

    expect(app(TROGenerator::class)->fromApplication($application))
        ->Calculator_Brokerage_Dollar__c->toBe('2000.00')
        ->Calculator_Brokerage_Percentage__c->toBe('0.0307692')
        ->Calculator_Product_Type__c->toBe('Chattel Mortgage / SSA');
});

it('uses the adjusted repayment if the repayment is adjusted', function () {
    Saloon::fake([
        LoginApiUser::class => MockResponse::fixture('salesforce/user/auth'),
        ExecuteQuery::class => MockResponse::make([
            'totalSize' => 1,
            'done' => true,
            'records' => [
                [
                    'Id' => 'adjustedRepayment2025',
                ],
            ],
        ]),
    ]);

    $application = Application::factory()
        ->balancedAmortisation()
        ->create();

    $application->loan->forceFill([
        'actual_monthly_payments' => '1234.56',
        'is_regular_repayment_adjusted' => true,
        'regular_repayment' => '1234.56',
    ])->save();

    expect(app(TROGenerator::class)->fromApplication($application))
        ->Monthly_Repayment__c->toBe(1234.56)
        ->CalculatorModel_Loan_Repayment__c->toBe(1234.56);
});

it('uses the calculated repayment when the repayment is not adjusted', function () {
    Saloon::fake([
        LoginApiUser::class => MockResponse::fixture('salesforce/user/auth'),
        ExecuteQuery::class => MockResponse::make([
            'totalSize' => 1,
            'done' => true,
            'records' => [
                [
                    'Id' => 'calculatedRepayment2025',
                ],
            ],
        ]),
    ]);

    $application = Application::factory()
        ->balancedAmortisation()
        ->create();

    $application->loan->forceFill([
        'actual_monthly_payments' => '1234.56',
        'is_regular_repayment_adjusted' => false,
        'regular_repayment' => '1234.56',
    ])->save();

    expect(app(TROGenerator::class)->fromApplication($application))
        ->Monthly_Repayment__c->toBe(1234.56)
        ->CalculatorModel_Loan_Repayment__c->toBe(1207.26);
});
