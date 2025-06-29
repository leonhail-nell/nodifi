<?php

declare(strict_types=1);

use App\Enums\LivingExpenseType;
use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\SubmitApplication;
use App\Lenders\Integrations\MoneyPlace\Enum\CovidImpact;
use App\Lenders\Integrations\MoneyPlace\Enum\Industry;
use App\Models\Application\Asset;
use App\Models\Application\Expense;
use App\Models\Application\Income;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Kinds\Asset as AssetKind;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use App\Nodifi\Money\Money;
use Illuminate\Support\Arr;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Unit\Lenders\MoneyPlace\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-MoneyPlace', 'Lenders-MoneyPlace-Actions');

it('correctly sets estimate offer payload', function () {
    expect(
        Arr::except(
            SubmitApplication::fromApplication($this->traveler->getApplication())->toArray(),
            ['email']
        )
    )->toMatchSnapshot();
});

it('defaults the covid impact to no impact', function () {
    $submitApp = SubmitApplication::fromApplication($this->traveler->getApplication());

    expect($submitApp->covidImpact)->toBeArray();
    EnumAssertions::assertSameEnum(CovidImpact::noImpact(), $submitApp->covidImpact[0]);
});

it('defaults the asset type to car when secured', function () {
    $application = $this->traveler->getApplication();
    $application->loan->update([
        'loan_type' => (string) LoanType::assetFinance(),
    ]);
    $submitApp = SubmitApplication::fromApplication($application);

    expect($submitApp->assetType)->toBe('Car');
});

it('correctly computes the sum of assets', function () {
    $application = $this->traveler->getApplication();
    $application->primaryApplicant()->assets()->delete();
    $application->primaryApplicant()->assets()->save(
        Asset::factory()->personalAccount()->create([
            'asset_value' => 54321,
        ])
    );
    $application->primaryApplicant()->assets()->save(
        Asset::factory()->create([
            'kind_id' => (string) AssetKind::investmentProperty(),
            'asset_value' => 354210,
        ])
    );
    $application->primaryApplicant()->assets()->save(
        Asset::factory()->create([
            'kind_id' => (string) AssetKind::superannuation(),
            'asset_value' => 12650,
        ])
    );
    $application->primaryApplicant()->assets()->save(
        Asset::factory()->create([
            'kind_id' => (string) AssetKind::motorVehicle(),
            'asset_value' => 87546,
        ])
    );
    $application->primaryApplicant()->assets()->save(
        Asset::factory()->create([
            'kind_id' => (string) AssetKind::homeContents(),
            'asset_value' => 322154,
        ])
    );
    $application->primaryApplicant()->assets()->save(
        Asset::factory()->create([
            'kind_id' => (string) AssetKind::goodwillOfBusiness(),
            'asset_value' => 45216,
        ])
    );

    $submitApp = SubmitApplication::fromApplication($application)->toArray();

    expect($submitApp['assets_savings'])->toBe(54321);
    expect($submitApp['assets_property'])->toBe(354210);
    expect($submitApp['assets_superannuation'])->toBe(12650);
    expect($submitApp['assets_vehicles'])->toBe(87546);
    expect($submitApp['assets_investments'])->toBe(45216);
    expect($submitApp['assets_home_contents'])->toBe(322154);
});

it('omits asset details when unsecured', function () {
    $application = $this->traveler->getApplication();
    $application->purchases()->delete();
    $application->loan->update([
        'loan_type' => (string) LoanType::unsecured(),
        'personal_loan_reason' => (string) PersonalLoanReason::homeImprovements(),
    ]);
    $submitApp = SubmitApplication::fromApplication($application)->toArray();

    $this->assertArrayNotHasKey('asset_type', $submitApp);
    $this->assertArrayNotHasKey('asset_year', $submitApp);
    $this->assertArrayNotHasKey('asset_registration_number', $submitApp);
    $this->assertArrayNotHasKey('asset_registration_state', $submitApp);
    $this->assertArrayNotHasKey('asset_seller_company', $submitApp);
    $this->assertArrayNotHasKey('asset_seller_name', $submitApp);
    $this->assertArrayNotHasKey('asset_seller_phone', $submitApp);
    $this->assertArrayNotHasKey('asset_seller_email', $submitApp);
});

it('correctly sets the asset details when secured', function () {
    $application = $this->traveler->getApplication();
    $application->loan->update([
        'loan_type' => (string) LoanType::assetFinance(),
        'personal_loan_reason' => null,
    ]);
    $application->purchases->first()->update([
        'year_of_manufacture' => '2021',
        'registration_number' => 'AA123Z',
        'registration_state' => 'South Australia',
        'lender' => [
            'moneyPlace' => [
                'assetSellerCompany' => 'Company Group',
            ],
        ],
        'vendor_name' => 'possimus',
        'vendor_email' => 'vhoppe@yahoo.com',
        'vendor_phone' => '0484371494',
    ]);
    $submitApp = SubmitApplication::fromApplication($application)->toArray();

    expect($submitApp['asset_type'])->toBe('Car');
    expect($submitApp['asset_year'])->toBe('2021');
    expect($submitApp['asset_registration_number'])->toBe('AA123Z');
    expect($submitApp['asset_registration_state'])->toBe('SA');
    expect($submitApp['asset_seller_company'])->toBe('Company Group');
    expect($submitApp['asset_seller_name'])->toBe('possimus');
    expect($submitApp['asset_seller_phone'])->toBe('0484371494');
    expect($submitApp['asset_seller_email'])->toBe('vhoppe@yahoo.com');
});

it('correctly sets the asset seller name and asset seller email when vendor known is yes', function () {
    $application = $this->traveler->getApplication();
    $application->purchases->first()->update([
        'vendor_name' => 'possimus',
        'vendor_email' => 'vhoppe@yahoo.com',
        'vendor_known' => 'Yes',
    ]);
    $submitApp = SubmitApplication::fromApplication($application)->toArray();

    expect($submitApp['asset_seller_name'])->toBe('possimus');
    expect($submitApp['asset_seller_email'])->toBe('vhoppe@yahoo.com');
});

it('omits the asset seller name and asset seller email when vendor known is yes', function () {
    $application = $this->traveler->getApplication();
    $application->purchases->first()->update([
        'vendor_name' => null,
        'vendor_email' => null,
        'vendor_known' => 'No',
    ]);
    $submitApp = SubmitApplication::fromApplication($application)->toArray();

    $this->assertArrayNotHasKey('asset_seller_name', $submitApp);
    $this->assertArrayNotHasKey('asset_seller_email', $submitApp);
});

it('correctly computes the sum of expenses fixed', function () {
    $application = $this->traveler->getApplication();

    /** @var \App\Models\Application\Expense $livingExpenses */
    $livingExpenses = $application->primaryApplicant()->expenses->first(fn (Expense $e) => $e->isLivingExpenses());

    $livingExpenses->livingExpenses()->updateOrCreate(
        attributes: ['type' => LivingExpenseType::GroceriesFoodAndAlcohol],
        values: [
            'type' => LivingExpenseType::GroceriesFoodAndAlcohol,
            'amount' => Money::make(265.00),
            'frequency' => App\Nodifi\Enum\Values\Frequency::monthly(),
        ]
    );

    $livingExpenses->livingExpenses()->updateOrCreate(
        attributes: ['type' => LivingExpenseType::MotorVehicleMaintenance],
        values: [
            'type' => LivingExpenseType::MotorVehicleMaintenance,
            'amount' => Money::make(123.00),
            'frequency' => App\Nodifi\Enum\Values\Frequency::monthly(),
        ]
    );

    $livingExpenses->livingExpenses()->updateOrCreate(
        attributes: ['type' => LivingExpenseType::Electricity],
        values: [
            'type' => LivingExpenseType::Electricity,
            'amount' => Money::make(200.00),
            'frequency' => App\Nodifi\Enum\Values\Frequency::monthly(),
        ]
    );

    $submitApp = SubmitApplication::fromApplication($application)->toArray();

    expect($submitApp['expenses_fixed'])->toBe(1288);
});

it('correctly sets the employment details for payg employment', function () {
    $application = $this->traveler->getApplication();
    $application->incomes()->delete();

    $application->primaryApplicant()->incomes()->save(
        Income::factory()->currentPaygEmployment()->create([
            'employer_name' => 'Payg Company Corp',
            'employment_contact_person' => 'Abbigail Casper',
            'job_title' => 'Developer',
            'employment_job_status' => 'Full-Time',
            'employment_contact_phone' => '0284371494',
            'net_monthly_amount' => '43000',
            'lender' => [
                'moneyPlace' => [
                    'covidWfh' => false,
                    'primaryPermanent' => true,
                    'primaryHours' => true,
                    'primaryIndustry' => Industry::accounting(),
                ],
            ],
            'start_date' => '2016-08-01',
        ])
    );

    $submitApp = SubmitApplication::fromApplication($application)->toArray();

    expect($submitApp['primary_employment_status'])->toBe('full time');
    expect($submitApp['covid_wfh'])->toBeFalse();
    expect($submitApp['primary_permanent'])->toBeTrue();
    expect($submitApp['primary_hours'])->toBeTrue();
    expect($submitApp['primary_industry'])->toBe('accounting');
    expect($submitApp['primary_occupation'])->toBe('Developer');
    expect($submitApp['primary_business_name'])->toBe('Payg Company Corp');
    expect($submitApp['primary_contact_name'])->toBe('Abbigail Casper');
    expect($submitApp['primary_contact_number'])->toBe('0284371494');
    expect($submitApp['primary_employed_years'])->toBe(6);
    expect($submitApp['primary_employed_months'])->toBe(11);
});

it('correctly sets the employment details for self employed', function () {
    $application = $this->traveler->getApplication();
    $application->incomes()->delete();

    $application->primaryApplicant()->incomes()->save(
        Income::factory()->currentSelfEmployed()->create([
            'business_name' => 'Self Employed Business',
            'income_period' => null,
            'job_title' => null,
            'nature_of_business' => 'Manager',
            'employment_job_status' => 'Self-Employed - Sole-Trader',
            'net_monthly_amount' => '43000',
            'lender' => [
                'moneyPlace' => [
                    'covidWfh' => false,
                    'primaryPermanent' => true,
                    'primaryHours' => true,
                    'primaryIndustry' => Industry::accounting(),
                ],
            ],
            'start_date' => '2016-08-01',
            'end_date' => null,
        ])
    );

    $submitApp = SubmitApplication::fromApplication($application)->toArray();

    expect($submitApp['primary_employment_status'])->toBe('self employed');
    expect($submitApp['covid_wfh'])->toBeFalse();
    expect($submitApp['primary_permanent'])->toBeTrue();
    expect($submitApp['primary_hours'])->toBeTrue();
    expect($submitApp['primary_industry'])->toBe('accounting');
    expect($submitApp['primary_occupation'])->toBe('Manager');
    expect($submitApp['primary_business_name'])->toBe('Self Employed Business');
    expect($submitApp['primary_employed_years'])->toBe(6);
    expect($submitApp['primary_employed_months'])->toBe(11);
});

it('omits credit cards and loans when application has no liabilities', function () {
    $application = $this->traveler->getApplication();
    $application->primaryApplicant()->liabilities()->delete();
    $application->primaryApplicant()->expenses->first(fn (Expense $e) => $e->isLivingExpenses())->livingExpenses()->delete();
    $application->primaryApplicant()->expenses()->delete();

    $application->primaryApplicant()->expenses()->save(
        Expense::factory()->livingExpenses()->create()
    );

    $submitApp = SubmitApplication::fromApplication($application)->toArray();

    expect($submitApp['credit_cards'])->toBeEmpty();
    expect($submitApp['loans'])->toBeEmpty();
});

it('sets earn frequency to monthly when self employed', function () {
    $application = $this->traveler->getApplication();
    $application->incomes()->delete();

    $application->primaryApplicant()->incomes()->save(
        Income::factory()->currentSelfEmployed()->create([
            'business_name' => 'Self Employed Business',
            'income_period' => null,
            'job_title' => null,
            'nature_of_business' => 'Manager',
            'employment_job_status' => 'Self-Employed - Sole-Trader',
            'net_monthly_amount' => '43000',
            'lender' => [
                'moneyPlace' => [
                    'covidWfh' => false,
                    'primaryPermanent' => true,
                    'primaryHours' => true,
                    'primaryIndustry' => Industry::accounting(),
                ],
            ],
            'start_date' => '2016-08-01',
            'end_date' => null,
        ])
    );

    $submitApp = SubmitApplication::fromApplication($application)->toArray();

    expect($submitApp['incomes'][0]['earn_frequency'])->toBe('monthly');
});

it('excludes policy purchase', function () {
    $application = $this->traveler->getApplication();
    $application->loan->update([
        'loan_type' => LoanType::assetFinance()->value,
    ]);
    $application->purchases()->delete();

    $application->purchases()->save(
        Purchase::factory()->insurance()->create()
    );

    $application->purchases()->save(
        Purchase::factory()->motorVehicle()->make()
    );

    expect(SubmitApplication::fromApplication($application->fresh()))
        ->assetYear->toBe('2019')
        ->assetRegistrationNumber->toBe('AA123Z')
        ->assetPrice->toDecimal()->toBe('88296.00')
        ->assetSellerName->not->toBeNull()
        ->assetSellerPhone->value->not->toBeEmpty();
});
