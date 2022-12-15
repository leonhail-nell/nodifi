<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\SocietyOne;

use App\Http\Helpers\LeadRelatedDataHelpers;
use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Lookups\SocietyOne\DebtType;
use App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\SocietyOneSubmitApplicationRequest;

class SubmitApplication extends SocietyOneSubmitApplicationRequest
{
    /** @var \App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\SocietyOne\AdditionalIncome[] */
    public array $additionalIncome;

    /** @var \App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\SocietyOne\Debt[] */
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
            'expenses' => Expenses::fromModel($application->expenses),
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
            ->map(fn (Liability $liability) => Debt::fromModel($liability))
            ->values()
            ->toArray();
    }
}
