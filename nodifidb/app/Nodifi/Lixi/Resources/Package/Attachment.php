<?php

namespace App\Nodifi\Lixi\Resources\Package;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Attachment extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?YesNo $multipleDocumentsInAttachment;

    public ?string $URI;

    public ?string $filename;

    public ?string $inlineAttachment;

    public ?string $mediaType;

    /** @var \App\Nodifi\Lixi\Resources\Package\Attachment\Content[]|null */
    public ?array $content;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'multipleDocumentsInAttachment' => YesNo::tryFrom(data_get($parameters, 'multipleDocumentsInAttachment')),
        ]));
    }
}
