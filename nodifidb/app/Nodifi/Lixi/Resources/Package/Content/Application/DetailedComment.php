<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Resources\Package\Content\Application\DetailedComment\Comment;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class DetailedComment extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?string $x_Author;

    public ?string $x_Context;

    public ?Comment $comment;

    public ?DateTimeImmutable $createdDate;

    public ?string $contextDescription;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'createdDate' => $this->parseDate(data_get($parameters, 'createdDate')),
        ]));
    }
}
