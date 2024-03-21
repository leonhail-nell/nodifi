<?php

declare(strict_types=1);

namespace App\Equifax\Data\ScoreSeeker\Responses;

use App\Data\Data;
use App\Equifax\Enums\CommercialAccountTypeCode;
use App\Equifax\Enums\ConsumerAccountTypeCode;
use App\Equifax\Enums\FormRequest\ScoreSeekerReportType;
use App\Nodifi\Money\Money;
use DateTimeInterface;

class ScoreSeekerData extends Data
{
    public function __construct(
        public ScoreSeekerReportType $reportType,
        public CommercialAccountTypeCode|ConsumerAccountTypeCode|null $accountType,
        public Money $enquiryAmount,
        public ?string $fileNumber,
        public string $user,
        public DateTimeInterface $dateCreated,
        public ScorecardData $scorecard,
    ) {
    }
}
