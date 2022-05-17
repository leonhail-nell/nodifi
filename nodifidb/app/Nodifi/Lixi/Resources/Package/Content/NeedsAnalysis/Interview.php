<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\YesNo;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Interview extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?string $x_Location;

    public ?DateTimeImmutable $date;

    public ?YesNo $allApplicantsPresent;

    public ?YesNo $allApplicantsUnderstandEnglish;

    public ?YesNo $interpreterRecommended;

    public ?YesNo $isFaceToFace;

    public ?YesNo $visualOrHearingImpairment;

    public ?string $details;

    public ?string $interpreterLanguage;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Interview\Attendee[]|null */
    public ?array $attendee;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'allApplicantsPresent' => YesNo::tryFrom(data_get($parameters, 'allApplicantsPresent')),
            'allApplicantsUnderstandEnglish' => YesNo::tryFrom(data_get($parameters, 'allApplicantsUnderstandEnglish')),
            'date' => $this->parseDate(data_get($parameters, 'date')),
            'interpreterRecommended' => YesNo::tryFrom(data_get($parameters, 'interpreterRecommended')),
            'isFaceToFace' => YesNo::tryFrom(data_get($parameters, 'isFaceToFace')),
            'visualOrHearingImpairment' => YesNo::tryFrom(data_get($parameters, 'visualOrHearingImpairment')),
        ]));
    }
}
