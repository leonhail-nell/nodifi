<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LendingGuarantee\Guarantor;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\YesNo;
use DateTimeImmutable;
use Carbon\CarbonImmutable;

class Interview extends LixiDataTransferObject
{
    use ParsesDates;

    public ?CarbonImmutable $date;

    public ?string $details;

    public ?YesNo $isFaceToFace;

    public ?YesNo $isOnlyPersonPresent;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'date' => $this->parseDate(data_get($parameters, 'date')),
            'isFaceToFace' => YesNo::tryFrom(data_get($parameters, 'isFaceToFace')),
            'isOnlyPersonPresent' => YesNo::tryFrom(data_get($parameters, 'isOnlyPersonPresent')),
        ]));
    }
}
