<?php

declare(strict_types=1);

namespace App\Equifax\Data\EquifaxApply;

use App\Equifax\Enums\CommercialAccountTypeCode;
use App\Equifax\Enums\ConsentAndReport;
use App\Equifax\Enums\ConsumerAccountTypeCode;
use App\Equifax\Enums\DataLevel;
use App\Equifax\Enums\EquifaxApplyScorecardId;
use App\Equifax\Enums\FormRequest\PermissionType;
use App\Equifax\Enums\InterfaceScoreCard;
use App\Equifax\Enums\PermissionTypeCode;
use App\Models\Application\EquifaxReport;
use App\Nodifi\Money\Money;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Collection;

final readonly class EquifaxApplyFileData implements Arrayable
{
    public function __construct(
        public string $reportId,
        public string $ownerId,
        public string $bureauReference,
        public ConsumerAccountTypeCode|CommercialAccountTypeCode $accountTypeCode,
        public Money $loanAmount,
        public ConsentAndReport $consentAndReport,
        public PermissionType $permissionType,
        /** @var \Illuminate\Support\Collection<int, \App\Equifax\Enums\InterfaceScoreCard> */
        public Collection $scorecardIds,
    ) {}

    public static function fromEquifaxReport(EquifaxReport $equifaxReport): self
    {
        $permissionType = PermissionType::from($equifaxReport->form_request['permissionType']);

        return new self(
            reportId: $equifaxReport->id,
            ownerId: $equifaxReport->user?->id ?: '',
            bureauReference: $equifaxReport->form_request['fileNumber'] ?? '',
            loanAmount: filled($equifaxReport->form_request['enquiryAmount'])
                ? Money::make($equifaxReport->form_request['enquiryAmount'])
                : Money::make(0),
            consentAndReport: in_array(ConsentAndReport::ConsumerCommercial->value, $equifaxReport->form_request['consentAndReport'] ?? [])
                ? ConsentAndReport::ConsumerCommercial
                : ConsentAndReport::Default,
            permissionType: $permissionType,
            accountTypeCode: match (true) {
                filled($equifaxReport->application?->loan) => $equifaxReport->application->loan->isSecured()
                    ? ConsumerAccountTypeCode::AutoLoan
                    : ConsumerAccountTypeCode::PersonalLoanFixedTerm,
                $permissionType === PermissionType::Consumer => ConsumerAccountTypeCode::from($equifaxReport->form_request['accountTypeCode']),
                default => CommercialAccountTypeCode::from($equifaxReport->form_request['accountTypeCode']),
            },
            scorecardIds: collect($equifaxReport->form_request['scorecardId'])
                ->map(InterfaceScoreCard::from(...)),
        );
    }

    public function toArray(): array
    {
        return [
            'ved:request' => [
                'ved:enquiry-header' => [
                    'ved:client-reference' => $this->reportId,
                    'ved:operator-id' => $this->ownerId,
                    'ved:permission-type-code' => PermissionTypeCode::fromConsentAndPermissionType(
                        $this->consentAndReport,
                        $this->permissionType
                    )->value,
                    'ved:product-data-level-code' => DataLevel::Comprehensive->value,
                    'ved:requested-scores' => [
                        'ved:scorecard-id' => EquifaxApplyScorecardId::fromScorecardsPermissionTypeAndConsent(
                            $this->scorecardIds,
                            $this->permissionType,
                            $this->consentAndReport,
                        ),
                    ],
                ],
                'ved:enquiry-data' => [
                    'ved:bureau-reference' => $this->bureauReference,
                    'ved:enquiry' => [
                        'ved:account-type-code' => $this->accountTypeCode->value,
                        'ved:enquiry-amount' => [
                            '_attributes' => [
                                'currency-code' => 'AUD',
                            ],
                            '_value' => "{$this->loanAmount->toInteger()}",
                        ],
                    ],
                ],
            ],
        ];
    }
}
