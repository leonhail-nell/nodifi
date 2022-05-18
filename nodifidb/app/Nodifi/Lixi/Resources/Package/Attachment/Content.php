<?php

namespace App\Nodifi\Lixi\Resources\Package\Attachment;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\AttachmentType;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Content extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $description;

    public ?AttachmentType $type;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'type' => AttachmentType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
