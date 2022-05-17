<?php

namespace App\Nodifi\Lixi\Resources\Package;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Package\Attachment\InlineAttachment;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Attachment extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?InlineAttachment $inlineAttachment;

    public ?YesNo $multipleDocumentsInAttachment;

    public ?string $URI;

    public ?string $filename;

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
