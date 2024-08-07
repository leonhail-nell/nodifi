<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use App\Nodifi\Lixi\Enum\DocumentationInstructionsMethod;
use App\Nodifi\Lixi\Enum\SendDocumentsToPerson;
use App\Nodifi\Lixi\LixiDataTransferObject;

class DocumentationInstructions extends LixiDataTransferObject
{
    public ?DocumentationInstructionsMethod $method;

    public ?SendDocumentsToPerson $sendDocumentsTo;

    public ?string $x_NominatedAuthority;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'method' => DocumentationInstructionsMethod::tryFrom(data_get($parameters, 'method')),
            'sendDocumentsTo' => SendDocumentsToPerson::tryFrom(data_get($parameters, 'sendDocumentsTo')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_NominatedAuthority',
        ];
    }
}
