<?php

namespace App\Nodifi\Lixi\Resources\Package;

use App\Nodifi\Lixi\Resources\Package\Attachment\InlineAttachment;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Attachment extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public string $mediaType;

    /** @var \App\Nodifi\Lixi\Resources\Package\Attachment\Content[]|null */
    public ?array $content;

    public ?InlineAttachment $inlineAttachment;
}
