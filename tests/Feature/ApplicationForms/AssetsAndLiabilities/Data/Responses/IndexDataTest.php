<?php

declare(strict_types=1);

use App\ApplicationForms\AssetsAndLiabilities\Data\Responses\IndexApplicantData;
use App\ApplicationForms\AssetsAndLiabilities\Data\Responses\IndexData;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Business;
use App\Models\Application\Expense;
use App\Models\Application\Liability;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('maps an asset to an applicant', function () {
    $application = Application::factory()->withLoan()->create();

    AddApplicationPart::make($application)
        ->add($primary = Person::factory()->create())
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    FinancialObject::empty()
        ->addAsset(Asset::factory()->create([
            'kind_id' => (string) Kinds\Asset::motorVehicle(),
            'asset_value' => 123.45,
            'make' => 'Ford',
            'model' => 'Focus',
            'year_of_manufacture' => '2003',
        ]))
        ->attachParty($primary)
        ->attachApplication($application);

    expect(IndexData::fromApplication($application->refresh()))
        ->household->toBeNull()
        ->primary->vehicles->rows->toHaveCount(1)
        ->primary->vehicles->rows->{0}->details1->toBe('Motor Vehicle')
        ->primary->vehicles->rows->{0}->details2->toBe('2003 Ford Focus')
        ->primary->vehicles->rows->{0}->details3->toBe('Westpac')
        ->primary->vehicles->rows->{0}->owners->toHaveCount(1)
        ->primary->vehicles->rows->{0}->owners->{0}->id->toBe($primary->id)
        ->primary->vehicles->rows->{0}->owners->{0}->name->toBe($primary->display_name)
        ->primary->vehicles->rows->{0}->splits->toHaveCount(0)
        ->primary->vehicles->rows->{0}->assetValue->toDecimal()->toBe('123.45')
        ->primary->vehicles->rows->{0}->borrowed->toDecimal()->toBe('0.00')
        ->primary->vehicles->rows->{0}->owing->toDecimal()->toBe('0.00')
        ->primary->vehicles->rows->{0}->monthlyExpense->toDecimal()->toBe('0.00')
        ->primary->totals->assetValue->toDecimal()->toBe('123.45')
        ->primary->totals->borrowed->toDecimal()->toBe('0.00')
        ->primary->totals->owing->toDecimal()->toBe('0.00')
        ->primary->totals->monthlyExpense->toDecimal()->toBe('0.00')
        ->secondary->toBeNull();
});

it('maps a liability to an applicant', function () {
    $application = Application::factory()->withLoan()->create();

    AddApplicationPart::make($application)
        ->add($primary = Person::factory()->create())
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    FinancialObject::empty()
        ->addLiability(
            liability: Liability::factory()->create([
                'kind_id' => (string) Kinds\Liability::creditCard(),
                'amount_financed' => 123.45,
                'amount_owing' => 34.56,
                'credit_limit' => 123.45,
                'financial_institution' => null,
                'other_institution' => 'Bank of Haydn',
            ]),
            attachedExpense: Expense::factory()->create([
                'kind_id' => (string) Kinds\Expense::creditCard(),
                'payment_amount' => 12.34,
                'payment_frequency' => (string) Frequency::monthly(),
            ])
        )
        ->attachParty($primary)
        ->attachApplication($application);

    expect(IndexData::fromApplication($application->refresh()))
        ->household->toBeNull()
        ->primary->cardsAndCredit->rows->toHaveCount(1)
        ->primary->cardsAndCredit->rows->{0}->details1->toBe('Credit Card')
        ->primary->cardsAndCredit->rows->{0}->details2->toBe('')
        ->primary->cardsAndCredit->rows->{0}->details3->toBe('Bank of Haydn')
        ->primary->cardsAndCredit->rows->{0}->owners->toHaveCount(1)
        ->primary->cardsAndCredit->rows->{0}->owners->{0}->id->toBe($primary->id)
        ->primary->cardsAndCredit->rows->{0}->owners->{0}->name->toBe($primary->display_name)
        ->primary->cardsAndCredit->rows->{0}->splits->toBeEmpty()
        ->primary->cardsAndCredit->rows->{0}->assetValue->toDecimal()->toBe('0.00')
        ->primary->cardsAndCredit->rows->{0}->borrowed->toDecimal()->toBe('123.45')
        ->primary->cardsAndCredit->rows->{0}->owing->toDecimal()->toBe('34.56')
        ->primary->cardsAndCredit->rows->{0}->monthlyExpense->toDecimal()->toBe('12.34')
        ->primary->totals->assetValue->toDecimal()->toBe('0.00')
        ->primary->totals->borrowed->toDecimal()->toBe('123.45')
        ->primary->totals->owing->toDecimal()->toBe('34.56')
        ->primary->totals->monthlyExpense->toDecimal()->toBe('12.34')
        ->secondary->toBeNull();
});

it('maps an asset with a single liability to an applicant', function () {
    $application = Application::factory()->withLoan()->create();

    AddApplicationPart::make($application)
        ->add($primary = Person::factory()->create())
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    FinancialObject::empty()
        ->addAsset(Asset::factory()->create([
            'kind_id' => (string) Kinds\Asset::motorBike(),
            'asset_value' => 123.45,
            'asset_description' => 'This is a very cool purchase.',
            'make' => null,
            'model' => null,
            'year_of_manufacture' => null,
            'financial_institution' => null,
        ]))
        ->addLiability(
            liability: Liability::factory()->create([
                'kind_id' => (string) Kinds\Liability::otherAssetLoan(),
                'amount_financed' => 1234.45,
                'amount_owing' => 345.56,
                'financial_institution' => null,
                'other_institution' => 'Bank of Haydn',
            ]),
            attachedExpense: Expense::factory()->create([
                'kind_id' => (string) Kinds\Expense::otherAssetLoan(),
                'payment_amount' => 123.34,
                'payment_frequency' => (string) Frequency::monthly(),
            ])
        )
        ->attachParty($primary)
        ->attachApplication($application);

    expect(IndexData::fromApplication($application))
        ->household->toBeNull()
        ->primary->vehicles->rows->toHaveCount(1)
        ->primary->vehicles->rows->{0}->details1->toBe('Motor Bike')
        ->primary->vehicles->rows->{0}->details2->toBe('Unknown Year Unknown Make Unknown Model')
        ->primary->vehicles->rows->{0}->details3->toBe('Bank of Haydn')
        ->primary->vehicles->rows->{0}->owners->toHaveCount(1)
        ->primary->vehicles->rows->{0}->owners->{0}->id->toBe($primary->id)
        ->primary->vehicles->rows->{0}->owners->{0}->name->toBe($primary->display_name)
        ->primary->vehicles->rows->{0}->splits->toHaveCount(0)
        ->primary->vehicles->rows->{0}->assetValue->toDecimal()->toBe('123.45')
        ->primary->vehicles->rows->{0}->borrowed->toDecimal()->toBe('1234.45')
        ->primary->vehicles->rows->{0}->owing->toDecimal()->toBe('345.56')
        ->primary->vehicles->rows->{0}->monthlyExpense->toDecimal()->toBe('123.34')
        ->primary->totals->assetValue->toDecimal()->toBe('123.45')
        ->primary->totals->borrowed->toDecimal()->toBe('1234.45')
        ->primary->totals->owing->toDecimal()->toBe('345.56')
        ->primary->totals->monthlyExpense->toDecimal()->toBe('123.34')
        ->secondary->toBeNull();
});

it('maps an asset with many liabilities to an applicant', function () {
    $application = Application::factory()->withLoan()->create();

    AddApplicationPart::make($application)
        ->add($primary = Person::factory()->create())
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    FinancialObject::empty()
        ->addAsset(Asset::factory()->create([
            'kind_id' => (string) Kinds\Asset::investmentProperty(),
            'asset_value' => 444444.44,
            'asset_description' => 'This is a very cool purchase.',
            'financial_institution' => null,
        ]))
        ->addLiability(
            liability: Liability::factory()->create([
                'kind_id' => (string) Kinds\Liability::mortgageInvestment(),
                'amount_financed' => 111111.11,
                'amount_owing' => 100000.00,
                'financial_institution' => null,
                'other_institution' => 'Bank of Haydn',
                'to_be_paid_out' => YesNo::No->value,
            ]),
            attachedExpense: Expense::factory()->create([
                'kind_id' => (string) Kinds\Expense::mortgageInvestment(),
                'payment_amount' => 1111.11,
                'payment_frequency' => (string) Frequency::monthly(),
            ])
        )
        ->addLiability(
            liability: Liability::factory()->create([
                'kind_id' => (string) Kinds\Liability::mortgageInvestment(),
                'amount_financed' => 222222.22,
                'amount_owing' => 200000.00,
                'financial_institution' => (string) FinancialInstitution::CBA(),
                'to_be_paid_out' => YesNo::Yes->value,
            ]),
            attachedExpense: Expense::factory()->create([
                'kind_id' => (string) Kinds\Expense::mortgageInvestment(),
                'payment_amount' => 2222.22,
                'payment_frequency' => (string) Frequency::monthly(),
            ])
        )
        ->attachParty($primary)
        ->attachApplication($application);

    expect(IndexData::fromApplication($application))
        ->household->toBeNull()
        ->primary->property->rows->toHaveCount(1)
        ->primary->property->rows->{0}->details1->toBe('Investment Property')
        ->primary->property->rows->{0}->details2->toBe('')
        ->primary->property->rows->{0}->details3->toBe('Bank of Haydn, CBA')
        ->primary->property->rows->{0}->owners->toHaveCount(1)
        ->primary->property->rows->{0}->owners->{0}->id->toBe($primary->id)
        ->primary->property->rows->{0}->owners->{0}->name->toBe($primary->display_name)
        ->primary->property->rows->{0}->splits->toHaveCount(2)
        ->primary->property->rows->{0}->splits->{0}->borrowed->toDecimal()->toBe('111111.11')
        ->primary->property->rows->{0}->splits->{0}->owing->toDecimal()->toBe('100000.00')
        ->primary->property->rows->{0}->splits->{0}->monthlyExpense->toDecimal()->toBe('1111.11')
        ->primary->property->rows->{0}->splits->{0}->toBePaidOut->toBeFalse()
        ->primary->property->rows->{0}->splits->{1}->borrowed->toDecimal()->toBe('222222.22')
        ->primary->property->rows->{0}->splits->{1}->owing->toDecimal()->toBe('200000.00')
        ->primary->property->rows->{0}->splits->{1}->monthlyExpense->toDecimal()->toBe('2222.22')
        ->primary->property->rows->{0}->splits->{1}->toBePaidOut->toBeTrue()
        ->primary->property->rows->{0}->assetValue->toDecimal()->toBe('444444.44')
        ->primary->property->rows->{0}->borrowed->toDecimal()->toBe('333333.33')
        ->primary->property->rows->{0}->owing->toDecimal()->toBe('300000.00')
        ->primary->property->rows->{0}->monthlyExpense->toDecimal()->toBe('3333.33')
        ->primary->property->rows->{0}->toBePaidOut->toBeTrue()
        ->primary->totals->assetValue->toDecimal()->toBe('444444.44')
        ->primary->totals->borrowed->toDecimal()->toBe('333333.33')
        ->primary->totals->owing->toDecimal()->toBe('300000.00')
        ->primary->totals->monthlyExpense->toDecimal()->toBe('3333.33');
});

it('maps a liability with no expense', function () {
    $application = Application::factory()->withLoan()->create();

    AddApplicationPart::make($application)
        ->add($primary = Person::factory()->create())
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    FinancialObject::empty()
        ->addLiability(
            liability: Liability::factory()->create([
                'kind_id' => (string) Kinds\Liability::creditCard(),
                'amount_financed' => 123.45,
                'amount_owing' => 34.56,
                'financial_institution' => null,
                'other_institution' => 'Bank of Haydn',
            ]),
        )
        ->attachParty($primary)
        ->attachApplication($application);

    expect(IndexData::fromApplication($application->refresh()))
        ->primary->cardsAndCredit->rows->{0}->monthlyExpense->toDecimal()->toBe('0.00')
        ->primary->totals->monthlyExpense->toDecimal()->toBe('0.00');
});

it('maps an asset to multiple people', function () {
    $application = Application::factory()->withLoan()->create();

    AddApplicationPart::make($application)
        ->add($primary = Person::factory()->create())
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    AddApplicationPart::make($application)
        ->add($secondary = Person::factory()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    $object = FinancialObject::empty()
        ->addAsset(Asset::factory()->create([
            'kind_id' => (string) Kinds\Asset::investmentProperty(),
            'asset_value' => 444444.44,
            'asset_description' => 'This is a very cool purchase.',
            'financial_institution' => null,
        ]))
        ->addLiability(
            liability: Liability::factory()->create([
                'kind_id' => (string) Kinds\Liability::mortgageInvestment(),
                'amount_financed' => 111111.11,
                'amount_owing' => 100000.00,
                'financial_institution' => null,
                'other_institution' => 'Bank of Haydn',
                'to_be_paid_out' => YesNo::No->value,
            ]),
            attachedExpense: Expense::factory()->create([
                'kind_id' => (string) Kinds\Expense::mortgageInvestment(),
                'payment_amount' => 1111.11,
                'payment_frequency' => (string) Frequency::monthly(),
            ])
        )
        ->addLiability(
            liability: Liability::factory()->create([
                'kind_id' => (string) Kinds\Liability::mortgageInvestment(),
                'amount_financed' => 222222.22,
                'amount_owing' => 200000.00,
                'financial_institution' => (string) FinancialInstitution::CBA(),
                'to_be_paid_out' => YesNo::Yes->value,
            ]),
            attachedExpense: Expense::factory()->create([
                'kind_id' => (string) Kinds\Expense::mortgageInvestment(),
                'payment_amount' => 2222.22,
                'payment_frequency' => (string) Frequency::monthly(),
            ])
        )
        ->attachParties([$primary, $secondary])
        ->attachApplication($application);

    expect(IndexData::fromApplication($application->refresh()))
        ->household->property->rows->toHaveCount(1)
        ->household->property->rows->{0}->details1->toBe('Investment Property')
        ->household->property->rows->{0}->details2->toBe('')
        ->household->property->rows->{0}->details3->toBe('Bank of Haydn, CBA')
        ->household->property->rows->{0}->owners->toHaveCount(2)
        ->household->property->rows->{0}->owners->{0}->id->toBe($primary->id)
        ->household->property->rows->{0}->owners->{0}->name->toBe($primary->display_name)
        ->household->property->rows->{0}->owners->{1}->id->toBe($secondary->id)
        ->household->property->rows->{0}->owners->{1}->name->toBe($secondary->display_name)
        ->household->property->rows->{0}->splits->toHaveCount(2)
        ->household->property->rows->{0}->splits->{0}->borrowed->toDecimal()->toBe('111111.11')
        ->household->property->rows->{0}->splits->{0}->owing->toDecimal()->toBe('100000.00')
        ->household->property->rows->{0}->splits->{0}->monthlyExpense->toDecimal()->toBe('1111.11')
        ->household->property->rows->{0}->splits->{0}->toBePaidOut->toBeFalse()
        ->household->property->rows->{0}->splits->{1}->borrowed->toDecimal()->toBe('222222.22')
        ->household->property->rows->{0}->splits->{1}->owing->toDecimal()->toBe('200000.00')
        ->household->property->rows->{0}->splits->{1}->monthlyExpense->toDecimal()->toBe('2222.22')
        ->household->property->rows->{0}->splits->{1}->toBePaidOut->toBeTrue()
        ->household->property->rows->{0}->assetValue->toDecimal()->toBe('444444.44')
        ->household->property->rows->{0}->borrowed->toDecimal()->toBe('333333.33')
        ->household->property->rows->{0}->owing->toDecimal()->toBe('300000.00')
        ->household->property->rows->{0}->monthlyExpense->toDecimal()->toBe('3333.33')
        ->household->property->rows->{0}->toBePaidOut->toBeTrue()
        ->household->totals->assetValue->toDecimal()->toBe('444444.44')
        ->household->totals->borrowed->toDecimal()->toBe('333333.33')
        ->household->totals->owing->toDecimal()->toBe('300000.00')
        ->household->totals->monthlyExpense->toDecimal()->toBe('3333.33')
        ->primary->property->rows->toHaveCount(1)
        ->primary->property->rows->{0}->details1->toBe('Investment Property')
        ->primary->property->rows->{0}->details2->toBe('')
        ->primary->property->rows->{0}->details3->toBe('Bank of Haydn, CBA')
        ->primary->property->rows->{0}->owners->toHaveCount(2)
        ->primary->property->rows->{0}->owners->{0}->id->toBe($primary->id)
        ->primary->property->rows->{0}->owners->{0}->name->toBe($primary->display_name)
        ->primary->property->rows->{0}->owners->{1}->id->toBe($secondary->id)
        ->primary->property->rows->{0}->owners->{1}->name->toBe($secondary->display_name)
        ->primary->property->rows->{0}->splits->toHaveCount(2)
        ->primary->property->rows->{0}->splits->{0}->borrowed->toDecimal()->toBe('111111.11')
        ->primary->property->rows->{0}->splits->{0}->owing->toDecimal()->toBe('100000.00')
        ->primary->property->rows->{0}->splits->{0}->monthlyExpense->toDecimal()->toBe('1111.11')
        ->primary->property->rows->{0}->splits->{0}->toBePaidOut->toBeFalse()
        ->primary->property->rows->{0}->splits->{1}->borrowed->toDecimal()->toBe('222222.22')
        ->primary->property->rows->{0}->splits->{1}->owing->toDecimal()->toBe('200000.00')
        ->primary->property->rows->{0}->splits->{1}->monthlyExpense->toDecimal()->toBe('2222.22')
        ->primary->property->rows->{0}->splits->{1}->toBePaidOut->toBeTrue()
        ->primary->property->rows->{0}->assetValue->toDecimal()->toBe('444444.44')
        ->primary->property->rows->{0}->borrowed->toDecimal()->toBe('333333.33')
        ->primary->property->rows->{0}->owing->toDecimal()->toBe('300000.00')
        ->primary->property->rows->{0}->monthlyExpense->toDecimal()->toBe('3333.33')
        ->primary->property->rows->{0}->toBePaidOut->toBeTrue()
        ->primary->totals->assetValue->toDecimal()->toBe('444444.44')
        ->primary->totals->borrowed->toDecimal()->toBe('333333.33')
        ->primary->totals->owing->toDecimal()->toBe('300000.00')
        ->primary->totals->monthlyExpense->toDecimal()->toBe('3333.33')
        ->secondary->property->rows->toHaveCount(1)
        ->secondary->property->rows->{0}->details1->toBe('Investment Property')
        ->secondary->property->rows->{0}->details2->toBe('')
        ->secondary->property->rows->{0}->details3->toBe('Bank of Haydn, CBA')
        ->secondary->property->rows->{0}->owners->toHaveCount(2)
        ->secondary->property->rows->{0}->owners->{0}->id->toBe($primary->id)
        ->secondary->property->rows->{0}->owners->{0}->name->toBe($primary->display_name)
        ->secondary->property->rows->{0}->owners->{1}->id->toBe($secondary->id)
        ->secondary->property->rows->{0}->owners->{1}->name->toBe($secondary->display_name)
        ->secondary->property->rows->{0}->splits->toHaveCount(2)
        ->secondary->property->rows->{0}->splits->{0}->borrowed->toDecimal()->toBe('111111.11')
        ->secondary->property->rows->{0}->splits->{0}->owing->toDecimal()->toBe('100000.00')
        ->secondary->property->rows->{0}->splits->{0}->monthlyExpense->toDecimal()->toBe('1111.11')
        ->secondary->property->rows->{0}->splits->{0}->toBePaidOut->toBeFalse()
        ->secondary->property->rows->{0}->splits->{1}->borrowed->toDecimal()->toBe('222222.22')
        ->secondary->property->rows->{0}->splits->{1}->owing->toDecimal()->toBe('200000.00')
        ->secondary->property->rows->{0}->splits->{1}->monthlyExpense->toDecimal()->toBe('2222.22')
        ->secondary->property->rows->{0}->splits->{1}->toBePaidOut->toBeTrue()
        ->secondary->property->rows->{0}->assetValue->toDecimal()->toBe('444444.44')
        ->secondary->property->rows->{0}->borrowed->toDecimal()->toBe('333333.33')
        ->secondary->property->rows->{0}->owing->toDecimal()->toBe('300000.00')
        ->secondary->property->rows->{0}->monthlyExpense->toDecimal()->toBe('3333.33')
        ->secondary->property->rows->{0}->toBePaidOut->toBeTrue()
        ->secondary->totals->assetValue->toDecimal()->toBe('444444.44')
        ->secondary->totals->borrowed->toDecimal()->toBe('333333.33')
        ->secondary->totals->owing->toDecimal()->toBe('300000.00')
        ->secondary->totals->monthlyExpense->toDecimal()->toBe('3333.33');
});

it('maps all categories of asset or liability and calculates totals for all categories', function () {
    $application = Application::factory()->withLoan()->create();

    AddApplicationPart::make($application)
        ->add($primary = Person::factory()->create())
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    FinancialObject::empty()
        ->addAsset(Asset::factory()->create([
            'kind_id' => (string) Kinds\Asset::motorVehicle(),
            'asset_value' => 1.00,
        ]))
        ->attachParty($primary)
        ->attachApplication($application);

    FinancialObject::empty()
        ->addAsset(Asset::factory()->create([
            'kind_id' => (string) Kinds\Asset::ownerOccupied(),
            'asset_value' => 1.00,
        ]))
        ->attachParty($primary)
        ->attachApplication($application);

    FinancialObject::empty()
        ->addAsset(Asset::factory()->create([
            'kind_id' => (string) Kinds\Asset::termDeposit(),
            'asset_value' => 1.00,
        ]))
        ->attachParty($primary)
        ->attachApplication($application);

    FinancialObject::empty()
        ->addAsset(Asset::factory()->create([
            'kind_id' => (string) Kinds\Asset::equipment(),
            'asset_value' => 1.00,
        ]))
        ->attachParty($primary)
        ->attachApplication($application);

    FinancialObject::empty()
        ->addAsset(Asset::factory()->create([
            'kind_id' => (string) Kinds\Asset::yellowGoods(),
            'asset_value' => 1.00,
        ]))
        ->attachParty($primary)
        ->attachApplication($application);

    FinancialObject::empty()
        ->addAsset(Asset::factory()->create([
            'kind_id' => (string) Kinds\Asset::homeContents(),
            'asset_value' => 1.00,
        ]))
        ->attachParty($primary)
        ->attachApplication($application);

    FinancialObject::empty()
        ->addLiability(Liability::factory()->create([
            'kind_id' => (string) Kinds\Liability::fuelCard(),
        ]))
        ->attachParty($primary)
        ->attachApplication($application);

    FinancialObject::empty()
        ->addLiability(Liability::factory()->create([
            'kind_id' => (string) Kinds\Liability::loanAsGuarantor(),
        ]))
        ->attachParty($primary)
        ->attachApplication($application);

    FinancialObject::empty()
        ->addLiability(Liability::factory()->create([
            'kind_id' => (string) Kinds\Liability::HECSHELP(),
        ]))
        ->attachParty($primary)
        ->attachApplication($application);

    expect(IndexData::fromApplication($application->refresh()))
        ->household->toBeNull()
        ->primary->totals->assetValue->toDecimal()->toBe('6.00')
        ->primary->vehicles->rows->toHaveCount(1)
        ->primary->property->rows->toHaveCount(1)
        ->primary->cashInBank->rows->toHaveCount(1)
        ->primary->otherInvestments->rows->toHaveCount(2)
        ->primary->homeContents->rows->toHaveCount(1)
        ->primary->cardsAndCredit->rows->toHaveCount(1)
        ->primary->otherLoans->rows->toHaveCount(1)
        ->primary->otherLiabilities->rows->toHaveCount(1)
        ->secondary->toBeNull();
});

it('will show an unmapped liability flag if a vehicle liability has no asset', function () {
    $application = Application::factory()->withLoan()->create();

    AddApplicationPart::make($application)
        ->add($primary = Person::factory()->create())
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    FinancialObject::empty()
        ->addLiability(
            liability: Liability::factory()->create([
                'kind_id' => Kinds\Liability::carLoan(),
            ]),
        )
        ->attachParty($primary)
        ->attachApplication($application);

    FinancialObject::empty()
        ->addLiability(
            liability: Liability::factory()->create([
                'kind_id' => Kinds\Liability::novatedLease(),
            ]),
        )
        ->attachParty($primary)
        ->attachApplication($application);

    FinancialObject::empty()
        ->addLiability(
            liability: Liability::factory()->create([
                'kind_id' => Kinds\Liability::otherAssetLoan(),
            ]),
        )
        ->attachParty($primary)
        ->attachApplication($application);

    expect(IndexData::fromApplication($application->refresh()))
        ->primary->vehicles->rows->{0}->kind->toBe(Kinds\Liability::carLoan()->value)
        ->primary->vehicles->rows->{0}->isUnmappedLiability->toBeTrue()
        ->primary->vehicles->hasUnmappedLiability->toBeTrue()

        ->primary->vehicles->rows->{1}->kind->toBe(Kinds\Liability::novatedLease()->value)
        ->primary->vehicles->rows->{1}->isUnmappedLiability->toBeTrue()
        ->primary->vehicles->hasUnmappedLiability->toBeTrue()

        ->primary->vehicles->rows->{2}->kind->toBe(Kinds\Liability::otherAssetLoan()->value)
        ->primary->vehicles->rows->{2}->isUnmappedLiability->toBeTrue()
        ->primary->vehicles->hasUnmappedLiability->toBeTrue();
});

it('returns does not return any unmapped liabilities if not for a vehicle or if already has an asset', function () {
    $application = Application::factory()->withLoan()->create();

    AddApplicationPart::make($application)
        ->add($primary = Person::factory()->create())
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    FinancialObject::empty()
        ->addLiability(
            liability: Liability::factory()->create([
                'kind_id' => Kinds\Liability::creditCard(),
            ]),
        )
        ->attachParty($primary)
        ->attachApplication($application);

    FinancialObject::empty()
        ->addAsset(Asset::factory()->create([
            'kind_id' => Kinds\Asset::motorVehicle(),
            'asset_value' => 1.00,
        ])
        )
        ->addLiability(
            liability: Liability::factory()->create([
                'kind_id' => Kinds\Liability::carLoan(),
            ]),
        )
        ->attachParty($primary)
        ->attachApplication($application);

    expect(IndexData::fromApplication($application->refresh()))
        ->primary->cardsAndCredit->rows->{0}->kind->toBe(Kinds\Liability::creditCard()->value)
        ->primary->cardsAndCredit->rows->{0}->isUnmappedLiability->toBeFalse()
        ->primary->cardsAndCredit->hasUnmappedLiability->toBeFalse()

        ->primary->vehicles->rows->{0}->kind->toBe(Kinds\Asset::motorVehicle()->value)
        ->primary->vehicles->rows->{0}->isUnmappedLiability->toBeFalse()
        ->primary->vehicles->hasUnmappedLiability->toBeFalse();
});

it('will not show in vehicles if already exists in other investments', function () {
    $application = Application::factory()->withLoan()->create();

    AddApplicationPart::make($application)
        ->add($primary = Person::factory()->create())
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    FinancialObject::empty()
        ->addAsset(Asset::factory()->create([
            'kind_id' => (string) Kinds\Asset::yellowGoods(),
            'asset_value' => 1.00,
        ]))
        ->addLiability(
            liability: Liability::factory()->create([
                'kind_id' => (string) Kinds\Liability::otherAssetLoan(),
                'amount_financed' => 1234.45,
                'amount_owing' => 345.56,
                'financial_institution' => null,
                'other_institution' => 'Bank of Haydn',
            ]),
            attachedExpense: Expense::factory()->create([
                'kind_id' => (string) Kinds\Expense::otherAssetLoan(),
                'payment_amount' => 123.34,
                'payment_frequency' => (string) Frequency::monthly(),
            ])
        )
        ->attachParty($primary)
        ->attachApplication($application);

    expect(IndexData::fromApplication($application->refresh()))
        ->primary->vehicles->rows->toBeEmpty()
        ->primary->otherInvestments->rows->toHaveCount(1)
        ->primary->otherInvestments->rows->{0}->kind->toBe(Kinds\Asset::yellowGoods()->value);
});

it('will not return duplicate vehicles if contains of unmapped liabilities', function () {
    $application = Application::factory()->withLoan()->create();

    AddApplicationPart::make($application)
        ->add($primary = Business::factory()->create())
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    FinancialObject::empty()
        ->addAsset(Asset::factory()->create([
            'kind_id' => (string) Kinds\Asset::yellowGoods(),
            'asset_value' => 1.00,
        ]))
        ->addLiability(
            liability: Liability::factory()->create([
                'kind_id' => (string) Kinds\Liability::otherAssetLoan(),
                'amount_financed' => 1234.45,
                'amount_owing' => 345.56,
                'financial_institution' => null,
                'other_institution' => 'Bank of Haydn',
            ]),
            attachedExpense: Expense::factory()->create([
                'kind_id' => (string) Kinds\Expense::otherAssetLoan(),
                'payment_amount' => 123.34,
                'payment_frequency' => (string) Frequency::monthly(),
            ])
        )
        ->attachParty($primary)
        ->attachApplication($application);

    FinancialObject::empty()
        ->addLiability(
            liability: Liability::factory()->create([
                'kind_id' => (string) Kinds\Liability::otherAssetLoan(),
                'amount_financed' => 1234.45,
                'amount_owing' => 345.56,
                'financial_institution' => null,
                'other_institution' => 'Bank of Haydn',
            ]),
            attachedExpense: Expense::factory()->create([
                'kind_id' => (string) Kinds\Expense::otherAssetLoan(),
                'payment_amount' => 123.34,
                'payment_frequency' => (string) Frequency::monthly(),
            ])
        )
        ->attachParty($primary)
        ->attachApplication($application);

    expect(IndexApplicantData::fromBusiness($primary))
        ->vehicles->rows->toHaveCount(1)
        ->vehicles->rows->{0}->kind->toBe(Kinds\Liability::otherAssetLoan()->value)
        ->otherInvestments->rows->toHaveCount(1)
        ->otherInvestments->rows->{0}->kind->toBe(Kinds\Asset::yellowGoods()->value);
});
