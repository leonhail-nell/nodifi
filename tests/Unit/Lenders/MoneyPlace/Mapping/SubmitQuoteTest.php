<?php

declare(strict_types=1);

use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\SubmitQuote;
use App\Lenders\Integrations\MoneyPlace\Enum\AssetPurchaseType;
use App\Lenders\Integrations\MoneyPlace\Enum\Channel;
use App\Lenders\Integrations\MoneyPlace\Enum\Product;
use App\Lenders\Integrations\MoneyPlace\Enum\Purpose;
use App\Models\Application\Asset;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Kinds\Liability as LiabilityKind;
use App\Nodifi\Enum\Kinds\Purchase as PurchaseKind;
use App\Nodifi\Enum\Values\Condition;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use App\Nodifi\Enum\Values\SaleType;
use Illuminate\Support\Arr;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Unit\Lenders\MoneyPlace\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-MoneyPlace', 'Lenders-MoneyPlace-Actions');

it('correctly sets submit quote payload', function () {
    expect(
        Arr::except(
            SubmitQuote::fromApplication($this->traveler->getApplication())->toArray(),
            ['email']
        )
    )->toMatchSnapshot();
});

it('defaults the channel to broker', function () {
    $submitQuote = SubmitQuote::fromApplication($this->traveler->getApplication());

    EnumAssertions::assertSameEnum(Channel::broker(), $submitQuote->channel);
});

it('correctly sets product', function (string $loanType, string $product) {
    $application = $this->traveler->getApplication();
    $application->loan->update([
        'loan_type' => $loanType,
    ]);

    $submitQuote = SubmitQuote::fromApplication($application);

    EnumAssertions::assertSameEnum(Product::$product(), $submitQuote->product);
})->with('productProvider');

it('maps the purpose to purchase kind when secured and vehicle condition is new', function () {
    $application = $this->traveler->getApplication();
    $application->loan->update([
        'loan_type' => (string) LoanType::assetFinance(),
        'personal_loan_reason' => null,
    ]);
    $application->purchases->first()->update([
        'kind_id' => (string) PurchaseKind::motorVehicle(),
        'condition' => (string) Condition::new(),
    ]);
    $submitQuote = SubmitQuote::fromApplication($application);

    EnumAssertions::assertSameEnum(Purpose::newCar(), $submitQuote->purpose);
});

it('maps the purpose to personal loan reason when unsecured', function () {
    $application = $this->traveler->getApplication();
    $application->purchases()->delete();
    $application->loan->update([
        'loan_type' => (string) LoanType::unsecured(),
        'personal_loan_reason' => (string) PersonalLoanReason::homeImprovements(),
    ]);
    $submitQuote = SubmitQuote::fromApplication($application);

    EnumAssertions::assertSameEnum(Purpose::homeImprovement(), $submitQuote->purpose);
});

it('correctly computes the sum of assets and liabilities', function () {
    $application = $this->traveler->getApplication();
    $application->primaryApplicant()->assets()->delete();
    $application->primaryApplicant()->liabilities()->delete();
    $application->primaryApplicant()->assets()->save(
        Asset::factory()->personalAccount()->create([
            'asset_value' => 54321,
        ])
    );
    $application->primaryApplicant()->liabilities()->save(
        Liability::factory()->creditCard()->create([
            'amount_owing' => 10000,
        ])
    );
    $application->primaryApplicant()->liabilities()->save(
        Liability::factory()->create([
            'kind_id' => (string) LiabilityKind::unsecuredPersonalLoan(),
            'amount_owing' => 25430,
        ])
    );

    $submitQuote = SubmitQuote::fromApplication($application)->toArray();

    expect($submitQuote['savings'])->toBe(54321);
    expect($submitQuote['credit_card_balance'])->toBe(10000);
    expect($submitQuote['personal_loan_balance'])->toBe(25430);
});

it('sets the asset details to null when unsecured', function () {
    $application = $this->traveler->getApplication();
    $application->purchases()->delete();
    $application->loan->update([
        'loan_type' => (string) LoanType::unsecured(),
        'personal_loan_reason' => (string) PersonalLoanReason::homeImprovements(),
    ]);
    $submitQuote = SubmitQuote::fromApplication($application);

    expect($submitQuote->assetPurchaseType)->toBeNull();
    expect($submitQuote->assetYear)->toBeNull();
});

it('correctly sets the asset details when secured', function () {
    $application = $this->traveler->getApplication();
    $application->loan->update([
        'sale_type' => (string) SaleType::dealer(),
        'loan_type' => (string) LoanType::assetFinance(),
        'personal_loan_reason' => null,
    ]);
    $application->purchases->first()->update([
        'kind_id' => (string) PurchaseKind::motorVehicle(),
        'year_of_manufacture' => 2021,
    ]);
    $submitQuote = SubmitQuote::fromApplication($application);

    EnumAssertions::assertSameEnum(AssetPurchaseType::dealer(), $submitQuote->assetPurchaseType);
    expect($submitQuote->assetYear)->toBe(2021);
});

it('correctly sets asset year between 2000 2021', function (int $year, int $expected) {
    $application = $this->traveler->getApplication();
    $application->loan->update([
        'loan_type' => (string) LoanType::assetFinance(),
        'personal_loan_reason' => null,
    ]);
    $application->purchases->first()->update([
        'year_of_manufacture' => $year,
    ]);
    $submitQuote = SubmitQuote::fromApplication($application);

    expect($submitQuote->assetYear)->toBe($expected);
})->with('assetYearProvider');

it('correctly computes the net annual income', function () {
    $application = $this->traveler->getApplication();
    $application->primaryApplicant()->incomes()->delete();

    $application->primaryApplicant()->incomes()->save(
        Income::factory()->currentPaygEmployment()->create([
            'net_monthly_amount' => 12345.0,
        ])
    )->application()->associate($application)->save();

    $submitQuote = SubmitQuote::fromApplication($application)->toArray();

    expect($submitQuote['net_annual_income'])->toBe(148140);
});

it('correctly sets the employment details for payg employment', function () {
    $application = $this->traveler->getApplication();
    $application->incomes()->delete();

    $application->primaryApplicant()->incomes()->save(
        Income::factory()->currentPaygEmployment()->create([
            'employment_job_status' => 'Full-Time',
            'net_monthly_amount' => '43000',
            'start_date' => '2016-08-01',
        ])
    );

    $submitApp = SubmitQuote::fromApplication($application)->toArray();

    expect($submitApp['employment'])->toBe('full time');
    expect($submitApp['net_annual_income'])->toBe(516000);
    expect($submitApp['employment_months'])->toBe(83);
});

it('correctly sets the employment details for self employed', function () {
    $application = $this->traveler->getApplication();
    $application->incomes()->delete();

    $application->primaryApplicant()->incomes()->save(
        Income::factory()->currentSelfEmployed()->create([
            'business_name' => 'Self Employed Business',
            'employment_job_status' => 'Self-Employed - Sole-Trader',
            'net_monthly_amount' => '43000',
            'start_date' => '2016-08-01',
            'end_date' => null,
        ])
    );

    $submitApp = SubmitQuote::fromApplication($application)->toArray();

    expect($submitApp['employment'])->toBe('self employed');
    expect($submitApp['net_annual_income'])->toBe(516000);
    expect($submitApp['employment_months'])->toBe(83);
});

it('excludes policy purchase', function () {
    $application = $this->traveler->getApplication();
    $application->loan->update([
        'loan_type' => LoanType::assetFinance()->value,
        'sale_type' => SaleType::dealer()->value,
    ]);
    $application->purchases()->delete();

    $application->purchases()->save(
        Purchase::factory()->insurance()->create()
    );

    $application->purchases()->save(
        Purchase::factory()->motorVehicle()->make()
    );

    expect(SubmitQuote::fromApplication($application->fresh()))
        ->assetPurchaseType->toBe(AssetPurchaseType::dealer())
        ->purpose->toBe(Purpose::usedCar())
        ->assetYear->toBe(2019);
});

dataset('productProvider', function () {
    return [
        'Secured' => ['Asset Finance', 'secured'],
        'Unsecured' => ['Unsecured', 'unsecured'],
    ];
});

dataset('assetYearProvider', function () {
    return [
        '1996' => [1996, 2000],
        '2000' => [2000, 2000],
        '2015' => [2015, 2015],
        '2023' => [2023, 2021],
    ];
});
