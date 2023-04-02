<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails\AssetDetails;

use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails\AssetDetails\Property\MortgageDetails;
use App\Models\Application\Asset;
use App\Models\Application\Person;
use App\Nodifi\Money\Money;
use Spatie\DataTransferObject\DataTransferObject;

final class Property extends DataTransferObject
{
    public bool $isMortgaged;

    public ?MortgageDetails $mortgageDetails;

    public Money $value;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'value' => Money::make($parameters['value'] ?? null),
        ]));
    }

    public static function fromModel(Asset $asset): self
    {
        return new static([
            'isMortgaged' => $isMortgaged = $asset->liabilities->isNotEmpty(),
            'mortgageDetails' => $isMortgaged ? MortgageDetails::fromModel($asset->liabilities->first()) : null,
            'value' => $asset->asset_value,
        ]);
    }

    public static function fromPerson(Person $person): array
    {
        return $person->assets
            ->filter->isProperty()
            ->map(fn (Asset $asset) => Property::fromModel($asset))
            ->values()
            ->toArray();
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'value' => $this->value->toFloat(),
        ]);
    }
}
