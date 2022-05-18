<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Title;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\ReasonForDifferentName;
use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RegisteredProprietor extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?YesNo $changeNameFormRequired;

    public ?string $name;

    public ?ReasonForDifferentName $reasonForDifferentName;

    public ?string $x_RegisteredProprietor;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'changeNameFormRequired' => YesNo::tryFrom(data_get($parameters, 'changeNameFormRequired')),
            'reasonForDifferentName' => ReasonForDifferentName::tryFrom(data_get($parameters, 'reasonForDifferentName')),
        ]));
    }
}
