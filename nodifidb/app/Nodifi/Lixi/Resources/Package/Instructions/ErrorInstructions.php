<?php

namespace App\Nodifi\Lixi\Resources\Package\Instructions;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\ErrorInstructionsType;
use App\Nodifi\Lixi\Enum\ErrorSource;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ErrorInstructions extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?ErrorSource $errorSource;

    public ?string $errorSourceVersion;

    public ?ErrorInstructionsType $errorInstructionsType;

    public ?string $XPath;

    /** @var \App\Nodifi\Lixi\Resources\Package\Instructions\ErrorInstructions\Annotation[]|null */
    public ?array $annotation;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'errorSource' => ErrorSource::tryFrom(data_get($parameters, 'errorSource')),
            'errorInstructionsType' => ErrorInstructionsType::tryFrom(data_get($parameters, 'errorInstructionsType')),
        ]));
    }
}
