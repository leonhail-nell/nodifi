<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Attachment;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\AttachmentType;
use App\Nodifi\Lixi\LixiDataTransferObject;

class Content extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $description;

    public ?AttachmentType $type;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'type' => AttachmentType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
