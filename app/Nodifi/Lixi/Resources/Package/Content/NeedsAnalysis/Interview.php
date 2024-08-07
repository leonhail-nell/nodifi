<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\InterviewMethod;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Carbon\CarbonInterface;

class Interview extends LixiDataTransferObject
{
    use ParsesDates;

    public ?YesNo $allApplicantsPresent;

    public ?YesNo $allApplicantsUnderstandEnglish;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Interview\Attendee[]|null */
    public ?array $attendee;

    public ?CarbonInterface $date;

    public ?string $details;

    public ?string $interpreterLanguage;

    public ?YesNo $interpreterRecommended;

    public ?InterviewMethod $interviewMethod;

    public ?YesNo $isFaceToFace;

    public ?YesNo $visualOrHearingImpairment;

    public ?string $x_Location;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'allApplicantsPresent' => YesNo::tryFrom(data_get($parameters, 'allApplicantsPresent')),
            'allApplicantsUnderstandEnglish' => YesNo::tryFrom(data_get($parameters, 'allApplicantsUnderstandEnglish')),
            'date' => $this->parseDate(data_get($parameters, 'date')),
            'interpreterRecommended' => YesNo::tryFrom(data_get($parameters, 'interpreterRecommended')),
            'interviewMethod' => InterviewMethod::tryFrom(data_get($parameters, 'interviewMethod')),
            'isFaceToFace' => YesNo::tryFrom(data_get($parameters, 'isFaceToFace')),
            'visualOrHearingImpairment' => YesNo::tryFrom(data_get($parameters, 'visualOrHearingImpairment')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_Location',
        ];
    }
}
