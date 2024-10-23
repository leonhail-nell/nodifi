<?php

declare(strict_types=1);

use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails\AssetDetails;
use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails\CreditCard;
use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails\LivingExpensesMonthly;
use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails\NonTaxableIncome;
use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails\OtherIncome;
use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails\PersonalLoan;
use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails\Rent;
use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails\TaxableIncome;
use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\FinancialDetails;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Asset as AssetKind;
use App\Nodifi\Enum\Kinds\Income as IncomeKind;
use App\Nodifi\Enum\Kinds\Liability as LiabilityKind;
use Illuminate\Support\Arr;
use Tests\Unit\Lenders\Wisr\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-Wisr', 'Lenders-Wisr-Actions');

it('handles taxable income details', function () {
    expect(
        TaxableIncome::fromModel($this->traveler->getApplication()->getPrimaryPerson())->toArray()
    )->toMatchSnapshot();
});

it('excludes centrelink for taxable income', function () {
    $person = Application::factory()->create()->people()->save(
        Person::factory()->primaryPerson()->make()
    );
    $person->incomes()->save(
        Income::factory()->currentSelfEmployed()->make([
            'net_monthly_amount' => 654321.0,
        ])
    );
    $person->incomes()->save(
        Income::factory()->secondaryAgePension()->make([
            'net_monthly_amount' => 123456.0,
        ])
    );

    $taxableIncome = TaxableIncome::fromModel($person)->toArray();

    expect($taxableIncome['income'])->toHaveCount(1);
    expect(Arr::first($taxableIncome['income'])['incomeAmount'])->toEqual(654321.0);
    expect(Arr::first($taxableIncome['income'])['incomeDescription'])->toEqual('Self-Employed');
});

it('handles non taxable income details', function () {
    $person = $this->traveler->getApplication()->getPrimaryPerson();
    $person->incomes()->save(
        Income::factory()->secondaryAgePension()->make([
            'net_monthly_amount' => 123456.0,
            'benefit_amount' => 25000,
        ])
    );

    expect(
        NonTaxableIncome::fromModel($person)->toArray()
    )->toMatchSnapshot();
});

it('includes centrelink for non taxable income', function () {
    $person = Application::factory()->create()->people()->save(
        Person::factory()->primaryPerson()->make()
    );
    $person->incomes()->save(
        Income::factory()->currentSelfEmployed()->make([
            'net_monthly_amount' => 654321.0,
            'benefit_amount' => 21000,
        ])
    );
    $person->incomes()->save(
        Income::factory()->secondaryAgePension()->make([
            'net_monthly_amount' => 123456.0,
            'benefit_amount' => 22500,
        ])
    );

    $nonTaxableIncome = NonTaxableIncome::fromModel($person)->toArray();

    expect($nonTaxableIncome['income'])->toHaveCount(1);
    expect(Arr::first($nonTaxableIncome['income'])['incomeAmount'])->toEqual(22500.0);
    expect(Arr::first($nonTaxableIncome['income'])['incomeDescription'])->toEqual('Age Pension');
});

it('handles credit card details', function () {
    expect(
        CreditCard::fromModel(
            $this->traveler->getApplication()->getPrimaryPerson()->liabilities->first->isCreditCard(),
        )->toArray()
    )->toMatchSnapshot();
});

it('handles asset details', function () {
    expect(
        AssetDetails::fromModel($this->traveler->getApplication()->getPrimaryPerson())->toArray()
    )->toMatchSnapshot();
});

it('correctly computes sum value', function (callable $kind, int $value, string $assetGroup, string $assertion) {
    $person = Application::factory()->create()->people()->save(
        Person::factory()->primaryPerson()->make()
    );
    $asset = $person->assets()->save(
        Asset::factory()->make([
            'kind_id' => $kind(),
            'asset_value' => $value,
        ])
    );

    $assetDetails = AssetDetails::fromModel($person)->toArray();

    expect($asset->{$assertion}())->toBeTrue();
    expect($assetDetails[$assetGroup])->toEqual($value);
})->with('assetGroupProvider');

it('handles living expenses monthly details', function () {
    expect(
        LivingExpensesMonthly::fromModel(
            $this->traveler->getApplication()->getPrimaryPerson()->expenses->first->isLivingExpenses(),
        )->toArray()
    )->toMatchSnapshot();
});

it('handles personal loans details', function () {
    expect(
        PersonalLoan::fromModel(
            $this->traveler->getApplication()->getPrimaryPerson()->liabilities->filter->isUnsecuredPersonalLoan()->first(),
        )->toArray()
    )->toMatchSnapshot();
});

it('normalises non monthly repayment amount for personal loans', function (string $frequency, float $amount, float $expected) {
    $liability = $this->traveler->getApplication()->getPrimaryPerson()->liabilities->filter->isUnsecuredPersonalLoan()->first();
    $liability->expenses->first()->update([
        'payment_amount' => $amount,
        'payment_frequency' => $frequency,
    ]);

    $personalLoan = PersonalLoan::fromModel($liability)->toArray();

    expect($personalLoan['repaymentAmount'])->toEqual($expected);
})->with('nonMonthlyFrequencyProvider');

it('handles rent details', function () {
    expect(
        Rent::fromModel(
            $this->traveler->getApplication()->getPrimaryPerson()->expenses->first->isRental(),
        )->toArray()
    )->toMatchSnapshot();
});

it('handles other income details', function () {
    expect(
        OtherIncome::fromModel(
            $this->traveler->getApplication()->getPrimaryPerson()->incomes->first->isSecondary(),
        )->toArray()
    )->toMatchSnapshot();
});

it('normalises non monthly repayment amount for other income', function () {
    $income = $this->traveler->getApplication()->getPrimaryPerson()->incomes->first->isSecondary();
    $income->update([
        'kind_id' => IncomeKind::agePension(),
        'net_monthly_amount' => 130.00,
        'benefit_amount' => 120.00,
    ]);

    $otherIncome = OtherIncome::fromModel($income)->toArray();

    expect($otherIncome['amount'])->toEqual(10.00);
});

it('handles non real estate and credit card liabilities as personal loan', function (string $kind, int $expected) {
    $person = $this->traveler->getApplication()->getPrimaryPerson();
    $person->liabilities()->delete();
    $person->liabilities()->save(
        Liability::factory()->make([
            'kind_id' => LiabilityKind::$kind(),
            'to_be_paid_out' => 'Yes',
        ])
    );

    $details = FinancialDetails::fromModel($person)->toArray();

    expect(count($details['personalLoans']))->toEqual($expected);
})->with('liabilityProvider');

it('defaults financial institution to  n a when empty', function () {
    $person = $this->traveler->getApplication()->getPrimaryPerson();
    $person->liabilities()->delete();
    $person->liabilities()->save(
        Liability::factory()->make([
            'kind_id' => LiabilityKind::HECSHELP(),
            'financial_institution' => null,
            'to_be_paid_out' => 'Yes',
        ])
    );

    $details = FinancialDetails::fromModel($person)->toArray();

    expect($details['personalLoans'][0]['financialInstitution'])->toBe('N/A');
});

it('returns benefit amount if gross annual income is null for other income', function (): void {
    $person = $this->traveler->getApplication()->getPrimaryPerson();
    $person->incomes()->delete();
    $person->incomes()->save(
        Income::factory()->secondaryAgePension()->make([
            'net_monthly_amount' => 0,
            'benefit_amount' => 500,
        ])
    );

    $this->assertSame(41.67, FinancialDetails::fromModel($person)->toArray()['otherIncome'][0]['amount']);
});

it('returns benefit amount if gross annual income is null for non taxable income', function (): void {
    $person = $this->traveler->getApplication()->getPrimaryPerson();
    $person->incomes()->delete();
    $person->incomes()->save(
        Income::factory()->centrelink()->make([
            'net_monthly_amount' => 0,
            'benefit_amount' => 500,
        ])
    );

    $this->assertSame(500.0, FinancialDetails::fromModel($person)->toArray()['nonTaxableIncome']['income'][0]['incomeAmount']);
});

it('handles to be paid out personal loans details', function () {
    $person = $this->traveler->getApplication()->getPrimaryPerson();
    $person->liabilities()->delete();
    $person->liabilities()->saveMany([
        Liability::factory()->unsecuredPersonalLoan()->make([
            'to_be_paid_out' => 'Yes',
        ]),
        Liability::factory()->unsecuredPersonalLoan()->make([
            'to_be_paid_out' => 'No',
        ]),
        Liability::factory()->unsecuredPersonalLoan()->make([
            'to_be_paid_out' => 'Yes',
        ]),
    ]);

    $details = FinancialDetails::fromModel($person)->toArray();

    expect(count($details['personalLoans']))->toBe(2);
});

it('exclude partner total annual income when primary person is not married', function () {
    ($person = $this->traveler->getApplication()->getPrimaryPerson())->update([
        'marital_status' => 'Single',
    ]);

    $details = FinancialDetails::fromModel($person->refresh())->toArray();

    expect(isset($details['partnerTotalAnnualIncome']))->toBeFalse();
});

it('maps partner total annual income when primary person is married', function () {
    ($person = $this->traveler->getApplication()->getPrimaryPerson())->update([
        'marital_status' => 'Married',
    ]);

    $this->traveler->getApplication()->secondaryPerson()->incomes->first()->update([
        'net_monthly_amount' => 10000,
        'overtime_pay_monthly_net' => 0,
        'bonus_monthly_net' => 0,
        'commission_monthly_net' => 0,
        'work_allowance_net_monthly' => 0,
    ]);

    $details = FinancialDetails::fromModel($person->refresh())->toArray();

    expect(isset($details['partnerTotalAnnualIncome']))->toBeTrue();
    expect($details['partnerTotalAnnualIncome'])->toBe(120000);
});

dataset('nonMonthlyFrequencyProvider', function () {
    return [
        'Daily' => ['Daily', 1.00, 30.42],
        'Weekly' => ['Weekly', 7.00, 30.33],
        'Fortnightly' => ['Fortnightly', 14.00, 30.33],
        'Monthly' => ['Monthly', 30.00, 30.00],
        'Quarterly' => ['Quarterly', 90.00, 30.00],
        'Half-Yearly' => ['Half-Yearly', 182.00, 30.33],
        'Annual' => ['Annual', 365.00, 30.42],
    ];
});

dataset('assetGroupProvider', function () {
    return [
        'Home contents' => [fn () => AssetKind::homeContents(), 1234, 'homeContents', 'isHomeContents'],
        'Personal account' => [fn () => AssetKind::personalAccount(), 4567, 'savings', 'isSavings'],
        'Shares' => [fn () => AssetKind::shares(), 7891, 'shares', 'isShares'],
        'Industrial plant' => [fn () => AssetKind::industrialPlantLathesEtc(), 6547, 'otherAssets', 'isOther'],
        'Superannuation' => [fn () => AssetKind::superannuation(), 9875, 'superannuation', 'isSuperannuation'],
        'Motor Vehicle' => [fn () => AssetKind::motorVehicle(), 4321, 'vehicles', 'isVehicle'],
    ];
});

dataset('liabilityProvider', function () {
    return [
        'Interest-Free (non-card)' => ['interestFreeNonCard', 1],
        'Loan as Guarantor' => ['loanAsGuarantor', 1],
        'Other Loan' => ['otherLoan', 1],
        'Pay-Day Loan' => ['payDayLoan', 1],
        'Unsecured Personal Loan' => ['unsecuredPersonalLoan', 1],
        'Car Loan' => ['carLoan', 1],
        'Other Asset Loan' => ['otherAssetLoan', 1],
        'Novated Lease' => ['novatedLease', 1],
        'HECS-HELP' => ['HECSHELP', 1],
        'Other Liability' => ['otherLiability', 1],
        'Outstanding Taxation' => ['outstandingTaxation', 1],
        'Mortgage - Investment' => ['mortgageInvestment', 0],
        'Credit Card' => ['creditCard', 0],
    ];
});
