<?php

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\Enum\DocumentationInstructionsMethod;
use App\Nodifi\Lixi\Enum\SendDocumentsTo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class DocumentationInstructions extends FlexibleDataTransferObject
{
    public ?string $x_DeliverTo;

    public ?string $x_NominatedAuthority;

    public ?DocumentationInstructionsMethod $method;

    public ?SendDocumentsTo $sendDocumentsTo;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'method' => DocumentationInstructionsMethod::tryFrom(data_get($parameters, 'method')),
            'sendDocumentsTo' => SendDocumentsTo::tryFrom(data_get($parameters, 'sendDocumentsTo')),
        ]));
    }
}
