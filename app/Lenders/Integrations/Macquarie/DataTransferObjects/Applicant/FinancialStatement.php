<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects\Applicant;

use App\Http\Helpers\DataHelpers;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Applicant\FinancialStatement\FinancialAsset;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Applicant\FinancialStatement\FinancialExpense;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Applicant\FinancialStatement\FinancialIncome;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Applicant\FinancialStatement\FinancialLiability;
use App\Models\Application\Asset;
use App\Models\Application\Liability;
use App\Models\Application\Person;
use Illuminate\Support\Collection;
use Spatie\DataTransferObject\DataTransferObject;

final class FinancialStatement extends DataTransferObject
{
    /** @var \App\Lenders\Integrations\Macquarie\DataTransferObjects\Applicant\FinancialStatement\FinancialAsset[]|null */
    public ?array $financialAssets;

    /** @var \App\Lenders\Integrations\Macquarie\DataTransferObjects\Applicant\FinancialStatement\FinancialLiability[]|null */
    public ?array $financialLiabilities;

    public ?FinancialExpense $financialExpense;

    public ?FinancialIncome $financialIncome;

    public static function fromModel(Person $person): self
    {
        $assets = self::mapAssets($person);
        $liabilities = self::mapLiabilities($person, $assets);

        return new self([
            'financialExpense' => ($person->application->isConsumer() && $person->isPrimaryApplicant()) ? FinancialExpense::fromPerson($person) : null,
            'financialIncome' => (! $person->application->isCommercial()) ? FinancialIncome::fromPerson($person) : null,
            'financialAssets' => (! $person->isNonPrimaryApplicant()) ? $assets->values()->all() : null,
            'financialLiabilities' => (! $person->isNonPrimaryApplicant()) ? $liabilities->values()->all() : null,
        ]);
    }

    /**
     * @return \Illuminate\Support\Enumerable<TKey, \App\Lenders\Integrations\Macquarie\DataTransferObjects\Applicant\FinancialStatement\FinancialAsset>
     */
    private static function mapAssets(Person $person): Collection
    {
        return $person->assets->mapWithKeys(fn (Asset $asset, int $index) => [
            $asset->id => FinancialAsset::fromAsset($asset)->withSequence(++$index),
        ]);
    }

    /**
     * @return \Illuminate\Support\Enumerable<TKey, \App\Lenders\Integrations\Macquarie\DataTransferObjects\Applicant\FinancialStatement\FinancialLiability>
     */
    private static function mapLiabilities(Person $person, Collection $assets): Collection
    {
        return $person->liabilities
            ->map(fn (Liability $liability, int $index) => FinancialLiability::fromLiability($liability)
                ->withSequence(++$index)
                ->withAssetSequenceLink($assets[$liability->assets?->first()?->id]->sequence ?? null)
            );
    }

    public function toArray(): array
    {
        return DataHelpers::arrayKeysToCase(parent::toArray(), 'snake');
    }
}
