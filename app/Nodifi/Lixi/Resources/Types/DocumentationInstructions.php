<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\Enum\DocumentationInstructionsMethod;
use App\Nodifi\Lixi\Enum\SendDocumentsTo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class DocumentationInstructions extends LixiDataTransferObject
{
    public ?DocumentationInstructionsMethod $method;

    public ?SendDocumentsTo $sendDocumentsTo;

    public ?string $x_DeliverTo;

    public ?string $x_NominatedAuthority;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'method' => DocumentationInstructionsMethod::tryFrom(data_get($parameters, 'method')),
            'sendDocumentsTo' => SendDocumentsTo::tryFrom(data_get($parameters, 'sendDocumentsTo')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_DeliverTo',
            'x_NominatedAuthority',
        ];
    }
}
