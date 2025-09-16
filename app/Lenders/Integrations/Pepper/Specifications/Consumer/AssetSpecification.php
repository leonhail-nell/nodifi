<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Specifications\Consumer;

use App\Models\Application\Asset;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\Specifications\Data\SpecificationMessage;
use App\Nodifi\Support\Specifications\ValidatorSpecification;
use App\Rules\AcceptedEnum;

class AssetSpecification extends ValidatorSpecification
{
    public function __construct(
        private Asset $asset,
    ) {}

    public function rules(): array
    {
        return [
            'Type' => [
                'required',
                new AcceptedEnum(Kinds\Asset::class),
            ],
            'Value' => [
                'required',
                'numeric',
                'min:0',
                'max:100000000',
            ],
            'Owner' => [
                'min:1',
            ],
        ];
    }

    public function data(): array
    {
        return [
            'Type' => $this->asset->kind_id,
            'Value' => $this->asset->asset_value,
            'Owner' => $this->asset->people->count(),
        ];
    }

    public function transform(
        SpecificationMessage $message,
        string $field,
        string $errorName,
        string $errorMessage,
    ): SpecificationMessage {
        return $message->model($this->asset);
    }
}
