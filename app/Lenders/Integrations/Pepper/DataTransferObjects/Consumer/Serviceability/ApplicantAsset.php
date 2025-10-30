<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Serviceability;

use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Lenders\Integrations\Pepper\Enum\Consumer\ApplicantAssetType;
use App\Lenders\Integrations\Pepper\Enum\Owner;
use App\Models\Application\Asset;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;

final class ApplicantAsset extends DataTransferObject
{
    public string $applicantAssetId;

    public string $description;

    public ApplicantAssetType $type;

    public float $value;

    public Owner $owner;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'applicantAssetId' => (string) $parameters['applicantAssetId'],
            'type' => ApplicantAssetType::from($parameters['type']),
            'value' => (float) $parameters['value'],
        ]));
    }

    public static function fromAsset(Asset $asset): self
    {
        $type = ApplicantAssetType::fromNodifi($asset->asset_kind);

        return new self([
            'applicantAssetId' => $asset->external_identifier,
            'type' => $type,
            'value' => BigDecimal::of($asset->asset_value ?: 0)
                ->toScale(2, RoundingMode::HALF_UP)
                ->toFloat(),
            'description' => $type?->isOther()
                ? $asset->asset_kind?->label
                : '',
            'owner' => Owner::fromModel($asset),
        ]);
    }

    public function toArray(): array
    {
        return array_of_strings(parent::toArray(), except: [
            'value',
        ]);
    }
}
