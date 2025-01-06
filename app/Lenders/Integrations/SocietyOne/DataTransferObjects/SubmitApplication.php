<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\SocietyOne\DataTransferObjects;

use App\Http\Helpers\LeadRelatedDataHelpers;
use App\Lenders\Integrations\SocietyOne\Enum\Lookups\DebtType;
use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use App\Models\Application\Person;

class SubmitApplication extends SubmitApplicationRequest
{
    /** @var \App\Lenders\Integrations\SocietyOne\DataTransferObjects\AdditionalIncome[] */
    public array $additionalIncome;

    /** @var \App\Lenders\Integrations\SocietyOne\DataTransferObjects\Debt[] */
    public array $debts;

    public Expenses $expenses;

    public PrimaryIncome $primaryIncome;

    public Quote $quote;

    public static function fromModel(Application $application, string $applicationQuoteId): self
    {
        $primaryPerson = $application->getPrimaryPerson();

        return new static([
            'quote' => Quote::fromModel($application->loan, $applicationQuoteId),
            'primaryIncome' => PrimaryIncome::fromModel($application),
            'expenses' => Expenses::fromModel($application->expenses, $application),
            'additionalIncome' => static::mapAdditionalIncome($primaryPerson),
            'debts' => static::mapDebts($primaryPerson),
        ]);
    }

    private static function mapAdditionalIncome(?Person $primaryPerson): array
    {
        if (! $primaryPerson) {
            return [];
        }

        return $primaryPerson
            ->incomes
            ->filter->isSecondary()
            ->map(fn (Income $income) => AdditionalIncome::fromModel($primaryPerson, $income))
            ->values()
            ->toArray();
    }

    private static function mapDebts(?Person $primaryPerson): array
    {
        if (! $primaryPerson) {
            return [];
        }

        return $primaryPerson
            ->liabilities
            ->filter(fn (Liability $liability) => ! blank(DebtType::fromNodifi(
                LeadRelatedDataHelpers::getMostParentKindName('Liability', data_get($liability, 'kind.id')))
            ))
            ->reject->isToBePaidOut()
            ->map(fn (Liability $liability) => Debt::fromModel($liability))
            ->values()
            ->toArray();
    }
}
