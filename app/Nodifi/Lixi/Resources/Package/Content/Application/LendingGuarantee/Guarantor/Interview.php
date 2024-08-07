<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LendingGuarantee\Guarantor;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\InterviewMethod;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Carbon\CarbonInterface;

class Interview extends LixiDataTransferObject
{
    use ParsesDates;

    public ?CarbonInterface $date;

    public ?string $details;

    public ?InterviewMethod $interviewMethod;

    public ?YesNo $isFaceToFace;

    public ?YesNo $isOnlyPersonPresent;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'date' => $this->parseDate(data_get($parameters, 'date')),
            'interviewMethod' => InterviewMethod::tryFrom(data_get($parameters, 'interviewMethod')),
            'isFaceToFace' => YesNo::tryFrom(data_get($parameters, 'isFaceToFace')),
            'isOnlyPersonPresent' => YesNo::tryFrom(data_get($parameters, 'isOnlyPersonPresent')),
        ]));
    }
}
