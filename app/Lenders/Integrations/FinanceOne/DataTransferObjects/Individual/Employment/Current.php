<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\Current\Benefit;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\Current\SelfEmployment;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\Current\StandardEmployment;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\Current\Unemployment;
use App\Models\Application\Income;
use App\Models\Application\Person;
use Spatie\DataTransferObject\DataTransferObject;

final class Current extends DataTransferObject
{
    /** @var \App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\Current\StandardEmployment[] */
    public array $standard;

    /** @var \App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\Current\SelfEmployment[] */
    public array $self;

    /** @var \App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\Current\Unemployment[] */
    public array $unemployed;

    /** @var \App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\Current\Benefit[] */
    public array $benefits;

    public static function fromPerson(Person $person): self
    {
        return new self([
            'standard' => self::mapStandard($person),
            'self' => self::mapSelf($person),
            'unemployed' => self::mapUnemployed($person),
            'benefits' => self::mapBenefits($person),
        ]);
    }

    private static function mapStandard(Person $person): array
    {
        return $person->incomes
            ->reject->isPrevious()
            ->filter->isPAYGEmployment()
            ->map(fn (Income $income) => StandardEmployment::fromIncome($income))
            ->values()
            ->toArray();
    }

    private static function mapSelf(Person $person): array
    {
        return $person->incomes
            ->reject->isPrevious()
            ->filter->isSelfEmployed()
            ->map(fn (Income $income) => SelfEmployment::fromIncome($income))
            ->values()
            ->toArray();
    }

    private static function mapUnemployed(Person $person): array
    {
        return $person->incomes
            ->reject(fn (Income $income) => $income->isPrevious() || $income->isCentrelink() || $income->isEmployed())
            ->map(fn (Income $income) => Unemployment::fromIncome($income))
            ->values()
            ->toArray();
    }

    private static function mapBenefits(Person $person): array
    {
        return $person->incomes
            ->reject->isPrevious()
            ->filter->isCentreLink()
            ->map(fn (Income $income) => Benefit::fromIncome($income))
            ->values()
            ->toArray();
    }
}
