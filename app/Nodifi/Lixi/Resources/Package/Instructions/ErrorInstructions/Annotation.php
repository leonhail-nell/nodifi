<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Instructions\ErrorInstructions;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\AnnotationType;
use App\Nodifi\Lixi\Enum\ErrorInstructionsType;
use App\Nodifi\Lixi\Enum\ErrorSource;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Annotation extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?string $details;

    public ?AnnotationType $type;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'errorSource' => ErrorSource::tryFrom(data_get($parameters, 'errorSource')),
            'type' => ErrorInstructionsType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
