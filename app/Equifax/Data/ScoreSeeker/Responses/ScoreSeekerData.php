<?php

declare(strict_types=1);

namespace App\Equifax\Data\ScoreSeeker\Responses;

use App\Data\FullAddress;
use App\Equifax\Data\AccountType;
use App\Equifax\Data\CommercialAccountType;
use App\Equifax\Data\ConsumerAccountType;
use App\Equifax\Data\EquifaxResponseData;
use App\Equifax\Enums\FormRequest\PermissionType;
use App\Equifax\Enums\FormRequest\ScoreSeekerReportType;
use App\Models\Application\EquifaxReport;
use App\Nodifi\Money\Money;
use DateTimeInterface;
use Illuminate\Support\Str;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ScoreSeekerData extends EquifaxResponseData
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
            reportType: ScoreSeekerReportType::from($equifax->form_request['reportType']),
            accountType: match (PermissionType::from($equifax->form_request['permissionType'])) {
                PermissionType::CommercialConsumer => CommercialAccountType::from($equifax->form_request['accountTypeCode'] ?? ''),
                PermissionType::ConsumerCommercial => ConsumerAccountType::from($equifax->form_request['accountTypeCode'] ?? ''),
            },
            enquiryAmount: Money::make($equifax->form_request['enquiryAmount'] ?? null),
            fileNumber: $equifax->form_request['fileNumber'] ?? '',
            user: $equifax->user->username,
            dateCreated: $equifax->created_at,
            scorecard: ScorecardData::from($equifax->response),
            fullName: Str::of(vsprintf('%s %s', [
                $equifax->form_request['firstGivenName'] ?? '',
                $equifax->form_request['familyName'] ?? '',
            ]))->squish()->toString(),
            currentAddress: (string) FullAddress::from($equifax->form_request['currentAddress'] ?? []),
        );
    }
}
