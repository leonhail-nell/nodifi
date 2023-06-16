<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\DataTransferObjects;

use App\Lenders\Integrations\Money3\Enum\State;
use App\Lenders\Integrations\Pepper\Enum\StreetType;
use App\Models\Application\Asset;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;

final class ResidentialAsset extends DataTransferObject
{
    public string $addressPostcode;

    public ?string $addressPropertyName;

    public State $addressState;

    public string $addressStreetName;

    public string $addressStreetNumber;

    public ?StreetType $addressStreetType;

    public string $addressSuburb;

    public ?string $addressUnit;

    public Money $estimatedAmount;

    /**
     * Array of applicantIds from the Applicant object
     */
    public array $owners;

    public ?string $proprietorName;

    public CarbonInterface $purchasedDate;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'addressState' => State::from($parameters['addressState']),
            'addressStreetType' => StreetType::from($parameters['addressStreetType']),
            'estimatedAmount' => Money::make($parameters['estimatedAmount']),
            'purchasedDate' => Date::parse($parameters['purchasedDate']),
        ]));
    }

    public static function fromModel(Asset $asset): self
    {
        return new self([
            'owners' => self::setOwner($asset->people),
            'proprietorName' => $asset->people->first()->name(),
            'estimatedAmount' => $asset->asset_value,
            'purchasedDate' => $asset->address->occupancies->first()->start_date,
            'addressStreetNumber' => $asset->address->street_number,
            'addressStreetName' => $asset->address->street_name,
            'addressStreetType' => StreetType::tryFrom($asset->address->street_type),
            'addressSuburb' => $asset->address->suburb,
            'addressState' => State::fromNodifi($asset->address->state),
            'addressPostcode' => $asset->address->postcode,
        ]);
    }

    public function toArray(): array
    {
        return array_merge(array_of_strings(parent::toArray(), except: [
            'estimatedAmount',
            'purchasedDate',
            'owners',
        ]), [
            'estimatedAmount' => $this->estimatedAmount->toFloat(),
            'purchasedDate' => $this->purchasedDate->format('Y-m-d'),
        ]);
    }
}
