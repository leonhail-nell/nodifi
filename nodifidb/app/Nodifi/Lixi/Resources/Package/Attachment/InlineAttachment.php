<?php

namespace App\Nodifi\Lixi\Resources\Package\Attachment;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class InlineAttachment extends FlexibleDataTransferObject
{
    public ?string $text;
}
