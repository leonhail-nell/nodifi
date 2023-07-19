<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects\Fields;

use App\DataTransferObjects\Lender\Contracts\BuildsFromAttributes;
use App\Lenders\Integrations\Macquarie\Enum\AssetSubtype;
use App\Lenders\Integrations\Macquarie\Enum\BodyType;
use App\Lenders\Integrations\Macquarie\Enum\LvrBand;
use Spatie\DataTransferObject\DataTransferObject;

class Purchase extends DataTransferObject implements BuildsFromAttributes
{
    public ?AssetSubtype $assetSubtype;

    public ?BodyType $bodyType;

    public ?LvrBand $lvrBand;

    public static function fromAttribute(mixed $lender, array $parameters): self
    {
        return new static([
            'assetSubtype' => AssetSubtype::tryFrom($lender['assetSubtype'] ?? null),
            'bodyType' => BodyType::tryFrom($lender['bodyType'] ?? null),
            'lvrBand' => LvrBand::tryFrom($lender['lvrBand'] ?? null),
        ]);
    }

    /**
     * This method should return only the lender-specific fields, and
     * not fields that are resolved from other fields on the model.
     */
    public function toArray(): array
    {
        return [
            'asset_subtype' => (string) $this->assetSubtype,
            'body_type' => (string) $this->bodyType,
            'lvr_band' => (string) $this->lvrBand,
        ];
    }
}
