<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\AdditionalApplicants;

use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Lenders\Integrations\Pepper\Enum\Consumer\ApplicantAssetType;
use App\Lenders\Integrations\Pepper\Enum\Owner;
use App\Models\Application\Asset;
use App\Nodifi\Money\Money;
use Illuminate\Support\Str;

final class ApplicantAsset extends DataTransferObject
{
    public string $applicantAssetId;

    public ?string $description;

    public ApplicantAssetType $type;

    public Money $value;

    public ?Owner $owner;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'applicantAssetId' => (string) $parameters['applicantAssetId'],
            'type' => ApplicantAssetType::from($parameters['type']),
            'value' => Money::make($parameters['value']),
        ]));
    }

    public static function fromAsset(Asset $asset): self
    {
        $type = ApplicantAssetType::fromNodifi($asset->asset_kind);

        return new self([
            'applicantAssetId' => Str::ulid()->toBase58(),
            'type' => $type,
            'value' => $asset->asset_value,
            'description' => $type?->isOther() ? $asset->asset_kind->label : null,
            'owner' => Owner::fromModel($asset),
        ]);
    }

    public function toArray(): array
    {
        return array_merge(array_of_strings(parent::toArray(), except: [
            'value',
        ]), [
            'value' => $this->value->toFloat(),
        ]);
    }
}
