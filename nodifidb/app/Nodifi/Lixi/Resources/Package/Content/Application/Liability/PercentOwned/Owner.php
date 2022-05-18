<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\PercentOwned;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\ApplicantType;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Owner extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?ApplicantType $ownerType;

    /** @var float|int|null */
    public $percent;

    public ?string $x_Party;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'ownerType' => ApplicantType::tryFrom(data_get($parameters, 'ownerType')),
        ]));
    }
}
