<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Resources\Package\Content\Application\DetailedComment\Comment;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class DetailedComment extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?string $contextDescription;

    public ?DateTimeImmutable $createdAt;

    public ?Comment $comment;
}
