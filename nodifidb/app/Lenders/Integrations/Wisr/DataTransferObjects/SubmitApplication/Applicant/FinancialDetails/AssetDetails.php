<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails;

use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails\AssetDetails\Property;
use App\Models\Application\Person;
use App\Nodifi\Money\Money;
use Spatie\DataTransferObject\DataTransferObject;

final class AssetDetails extends DataTransferObject
{
    public Money $homeContents;

    public Money $otherAssets;

    /** @var \App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails\AssetDetails\Property[] */
    public array $properties;

    public Money $savings;

    public Money $shares;

    public Money $superannuation;

    public Money $vehicles;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'homeContents' => Money::make($parameters['homeContents'] ?? null),
            'otherAssets' => Money::make($parameters['otherAssets'] ?? null),
            'savings' => Money::make($parameters['savings'] ?? null),
            'shares' => Money::make($parameters['shares'] ?? null),
            'superannuation' => Money::make($parameters['superannuation'] ?? null),
            'vehicles' => Money::make($parameters['vehicles'] ?? null),
        ]));
    }

    public static function fromModel(Person $person): self
    {
        return new static([
            'homeContents' => $person->assets->filter->isHomeContents()->sum('asset_value'),
            'otherAssets' => $person->assets->filter->isOther()->sum('asset_value'),
            'properties' => Property::fromPerson($person),
            'savings' => $person->assets->filter->isSavings()->sum('asset_value'),
            'shares' => $person->assets->filter->isShares()->sum('asset_value'),
            'superannuation' => $person->assets->filter->isSuperannuation()->sum('asset_value'),
            'vehicles' => $person->assets->filter->isVehicle()->sum('asset_value'),
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'homeContents' => $this->homeContents->toFloat(),
            'otherAssets' => $this->superannuation->toFloat(),
            'savings' => $this->savings->toFloat(),
            'shares' => $this->shares->toFloat(),
            'superannuation' => $this->superannuation->toFloat(),
            'vehicles' => $this->superannuation->toFloat(),
        ]);
    }
}
