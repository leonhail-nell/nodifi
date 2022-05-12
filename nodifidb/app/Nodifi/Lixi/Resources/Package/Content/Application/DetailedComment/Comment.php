<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\DetailedComment;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Comment extends FlexibleDataTransferObject
{
    public ?string $text;
}
