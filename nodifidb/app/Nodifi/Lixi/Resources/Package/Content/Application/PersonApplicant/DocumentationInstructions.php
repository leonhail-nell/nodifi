<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use App\Nodifi\Lixi\Enum\DocumentationInstructionsMethod;
use App\Nodifi\Lixi\Enum\SendDocumentsToPerson;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class DocumentationInstructions extends FlexibleDataTransferObject
{
    public ?DocumentationInstructionsMethod $method;

    public ?SendDocumentsToPerson $sendDocumentsTo;

    public ?string $x_NominatedAuthority;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'method' => DocumentationInstructionsMethod::tryFrom(data_get($parameters, 'method')),
            'sendDocumentsTo' => SendDocumentsToPerson::tryFrom(data_get($parameters, 'sendDocumentsTo')),
        ]));
    }
}
