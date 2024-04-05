<?php

declare(strict_types=1);

namespace App\Equifax\Data\ScoreSeeker\Responses;

use App\Data\Data;
use App\Equifax\Data\AccountType;
use App\Equifax\Data\CommercialAccountType;
use App\Equifax\Data\ConsumerAccountType;
use App\Equifax\Enums\FormRequest\PermissionType;
use App\Equifax\Enums\FormRequest\ScoreSeekerReportType;
use App\Models\Application\EquifaxReport;
use App\Nodifi\Money\Money;
use DateTimeInterface;
use Illuminate\Support\Str;

class ScoreSeekerData extends Data
{
    public function __construct(
        public ScoreSeekerReportType $reportType,
        public AccountType $accountType,
        public Money $enquiryAmount,
        public ?string $fileNumber,
        public string $user,
        public DateTimeInterface $dateCreated,
        public ScorecardData $scorecard,
        public string $fullName,
        public string $currentAddress,
    ) {
    }

    public static function fromModel(EquifaxReport $equifax): self
    {
        return new static(
            reportType: $equifax->score_seeker_report_type,
            accountType: match ($equifax->permission_type) {
                PermissionType::CommercialConsumer => CommercialAccountType::from($equifax->account_type ?? ''),
                PermissionType::ConsumerCommercial => ConsumerAccountType::from($equifax->account_type ?? ''),
            },
            enquiryAmount: Money::make($equifax->enquiry_amount),
            fileNumber: (string) $equifax->file_number,
            user: $equifax->user->username,
            dateCreated: $equifax->created_at,
            scorecard: ScorecardData::from($equifax->response),
            fullName: Str::of("{$equifax->first_name} {$equifax->last_name}")->squish()->toString(),
            currentAddress: (string) $equifax->current_address,
        );
    }
}
