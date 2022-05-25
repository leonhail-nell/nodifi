<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use DateTimeImmutable;
use Carbon\CarbonImmutable;

class DetailedComment extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?string $comment;

    public ?string $contextDescription;

    public ?CarbonImmutable $createdDate;

    public ?string $x_Author;

    public ?string $x_Context;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'createdDate' => $this->parseDate(data_get($parameters, 'createdDate')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_Author',
            'x_Context',
        ];
    }
}
