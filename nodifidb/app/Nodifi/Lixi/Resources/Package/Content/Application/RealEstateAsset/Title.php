<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\TenureType;
use App\Nodifi\Lixi\Enum\TitleSystem;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Title extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $folio;

    public ?string $lot;

    public ?string $plan;

    public ?TenureType $tenureType;

    public ?TitleSystem $titleSystem;

    public ?string $volume;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'tenureType' => TenureType::tryFrom(data_get($parameters, 'tenureType')),
            'titleSystem' => TitleSystem::tryFrom(data_get($parameters, 'titleSystem')),
        ]));
    }
}
