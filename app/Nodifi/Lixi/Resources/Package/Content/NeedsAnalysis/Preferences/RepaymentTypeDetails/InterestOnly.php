<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\RepaymentTypeDetails;

use App\Nodifi\Lixi\Enum\FrequencyShort;
use App\Nodifi\Lixi\Enum\Importance;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\RepaymentTypeDetails\InterestOnly\Reason;
use App\Nodifi\Lixi\Resources\Types\Duration;

class InterestOnly extends LixiDataTransferObject
{
    public ?Importance $importance;

    public ?Duration $interestOnlyDuration;

    public ?string $interestOnlyDurationReason;

    public ?Reason $reason;

    public ?FrequencyShort $repaymentFrequency;

    public ?YesNo $risksExplained;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'importance' => Importance::tryFrom(data_get($parameters, 'importance')),
            'repaymentFrequency' => FrequencyShort::tryFrom(data_get($parameters, 'repaymentFrequency')),
            'risksExplained' => YesNo::tryFrom(data_get($parameters, 'risksExplained')),
        ]));
    }
}
