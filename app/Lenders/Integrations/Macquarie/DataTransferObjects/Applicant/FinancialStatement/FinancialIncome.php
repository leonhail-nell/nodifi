<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects\Applicant\FinancialStatement;

use App\Http\Helpers\DataHelpers;
use App\Lenders\Integrations\Macquarie\Enum\NetIncomeVerification;
use App\Models\Application\Income as NodifiIncome;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Income as IncomeKind;
use App\Nodifi\Money\Money;
use Spatie\DataTransferObject\DataTransferObject;

final class FinancialIncome extends DataTransferObject
{
    public NetIncomeVerification $netIncomeVerification;

    public Money $monthlyNetIncome;

    public Money $governmentBenefits;

    public Money $superannuation;

    public Money $investmentProperty;

    public Money $investmentIncome;

    public Money $otherIncome;

    public ?Money $spouseGrossIncome;

    public ?Money $spouseNetIncome;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'netIncomeVerification' => NetIncomeVerification::from($parameters['netIncomeVerification']),
            'monthlyNetIncome' => Money::make($parameters['monthlyNetIncome']),
            'governmentBenefits' => Money::make($parameters['governmentBenefits']),
            'superannuation' => Money::make($parameters['superannuation']),
            'investmentProperty' => Money::make($parameters['investmentProperty']),
            'investmentIncome' => Money::make($parameters['investmentIncome']),
            'otherIncome' => Money::make($parameters['otherIncome']),
            'spouseGrossIncome' => Money::make($parameters['spouseGrossIncome']),
            'spouseNetIncome' => Money::make($parameters['spouseNetIncome']),
        ]));
    }

    public static function fromPerson(Person $person): self
    {
        $income = $person->incomes->filter->isCurrent()->first();

        return new self([
            'netIncomeVerification' => NetIncomeVerification::incomeVerification($income->income_kind->label),
            'monthlyNetIncome' => $income->net_monthly_amount,
            'governmentBenefits' => $income->isCentrelink() ? $income->net_monthly_amount : null,
            'superannuation' => IncomeKind::tryFrom($income->income_kind)?->equals(IncomeKind::superannuation()) ? $income->net_monthly_amount : null,
            'investmentProperty' => IncomeKind::tryFrom($income->income_kind)?->equals(IncomeKind::rentalIncome()) ? $income->net_monthly_amount : null,
            'investmentIncome' => IncomeKind::tryFrom($income->income_kind)?->equals(IncomeKind::investmentIncome()) ? $income->net_monthly_amount : null,
            'otherIncome' => self::getOtherIncome($person),
            'spouseGrossIncome' => $person->application->isNonBorrowingSpouse() ? $income->net_monthly_amount * 12 : null,
            'spouseNetIncome' => $person->application->isNonBorrowingSpouse() ? $income->net_monthly_amount * 12 : null,
        ]);
    }

    public function toArray(): array
    {
        return DataHelpers::arrayKeysToCase(array_merge(array_of_strings(parent::toArray(), except: [
            'monthlyNetIncome',
            'governmentBenefits',
            'superannuation',
            'investmentProperty',
            'investmentIncome',
            'otherIncome',
            'spouseGrossIncome',
            'spouseNetIncome',
        ]), [
            'monthlyNetIncome' => $this->monthlyNetIncome->toDecimal(),
            'governmentBenefits' => $this->governmentBenefits->toDecimal(),
            'superannuation' => $this->superannuation->toDecimal(),
            'investmentProperty' => $this->investmentProperty->toDecimal(),
            'investmentIncome' => $this->investmentIncome->toDecimal(),
            'otherIncome' => $this->otherIncome->toDecimal(),
            'spouseGrossIncome' => $this->spouseGrossIncome->toDecimal(),
            'spouseNetIncome' => $this->spouseNetIncome->toDecimal(),
        ]), 'snake');
    }

    private static function getOtherIncome(Person $person): float
    {
        return $person->incomes->reject->isPrevious()->sum(
            fn (NodifiIncome $income) => ! in_array(IncomeKind::tryFrom($income->income_kind), [
                IncomeKind::superannuation(),
                IncomeKind::rentalIncome(),
                IncomeKind::investmentIncome(),
            ]) ? $income->net_monthly_amount : 0
        );
    }
}
