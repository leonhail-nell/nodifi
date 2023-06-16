<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\DataTransferObjects;

use App\Lenders\Integrations\Money3\Enum\AssetType;
use App\Models\Application\Asset as AssetModel;
use App\Nodifi\Money\Money;

final class Asset extends DataTransferObject
{
    public Money $amount;

    public AssetType $assetType;

    public ?bool $isCurrent;

    public ?string $note;

    /**
     * Array of applicantIds from the Applicant object
     */
    public array $owners;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'amount' => Money::make($parameters['amount']),
            'assetType' => AssetType::from($parameters['assetType']),
        ]));
    }

    public static function fromModel(AssetModel $asset): self
    {
        return new self([
            'owners' => self::setOwner($asset->people),
            'assetType' => AssetType::fromNodifi($asset->asset_kind),
            'amount' => $asset->asset_value,
            'isCurrent' => true,
        ]);
    }

    public function toArray(): array
    {
        return array_merge(array_of_strings(parent::toArray(), except: [
            'amount',
            'owner',
            'isCurrent',
        ]), [
            'amount' => $this->amount->toFloat(),
        ]);
    }
}
