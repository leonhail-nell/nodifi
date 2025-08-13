<?php

declare(strict_types=1);

namespace App\Equifax\Data\Requests;

use App\Equifax\Enums\CommercialAccountTypeCode;
use App\Equifax\Enums\ConsentAndReport;
use App\Equifax\Enums\ConsumerAccountTypeCode;
use App\Equifax\Enums\FormRequest\PermissionType;
use App\Equifax\Enums\FormRequest\ReportMethod;
use App\Equifax\Enums\Gender;
use App\Equifax\Enums\InterfaceScoreCard;
use App\Equifax\Requests\ApplicationApplyRequest;
use App\Equifax\Requests\EquifaxApplyFormRequest;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\Gender as NodifiGender;
use App\Nodifi\Money\Money;
use Illuminate\Contracts\Support\Arrayable;

final readonly class ApplyFormInput implements Arrayable
{
    public function __construct(
        public ReportMethod $reportMethod,
        public ?string $fileNumber,
        public ?int $enquiryAmount,
        public ?string $firstName,
        public ?string $middleName,
        public ?string $lastName,
        public ?string $dateOfBirth,
        public ?string $driversLicenceNumber,
        public ?string $employerName,
        public ?Gender $gender,
        public ?AddressFormInput $currentAddress,
        public ?AddressFormInput $previousAddress,
        public PermissionType $permissionType,
        public ConsumerAccountTypeCode|CommercialAccountTypeCode|null $accountCode,
        /** @var array<int, \App\Equifax\Enums\InterfaceScoreCard> */
        public array $scorecards,
        public array $consentAndReport,
    ) {}

    public static function fromApplicationApplyRequestAndAddresses(
        Application $application,
        ApplicationApplyRequest $request,
        ?Address $currentAddress,
        ?Address $previousAddress,
    ): self {
        return new self(
            reportMethod: $request->enum('reportMethod', ReportMethod::class) ?: ReportMethod::PersonalDetails,
            fileNumber: $request->input('fileNumber'),
            enquiryAmount: Money::make($application->loan?->actual_required_loan_amount)->toInteger(),
            firstName: $request->input('firstName'),
            middleName: $request->input('middleName'),
            lastName: $request->input('lastName'),
            dateOfBirth: $request->input('dateOfBirth'),
            driversLicenceNumber: $request->string('driversLicenceNumber')->replaceMatches('/\s+/', '')->toString() ?: null,
            employerName: null,
            gender: Gender::fromNodifiGender(
                NodifiGender::whenFilled($request->input('gender'))
            ),
            currentAddress: filled($currentAddress) ? AddressFormInput::fromAddress($currentAddress) : null,
            previousAddress: filled($previousAddress) ? AddressFormInput::fromAddress($previousAddress, isPrevious: true) : null,
            permissionType: $permissionType = $request->enum('permissionType', PermissionType::class) ?: PermissionType::Consumer,
            scorecards: $permissionType === PermissionType::Commercial
                ? [
                    InterfaceScoreCard::Comprehensive->value,
                    InterfaceScoreCard::Negative->value,
                    InterfaceScoreCard::Veda->value,
                ]
                : $request->array('scorecardId'),
            accountCode: match (true) {
                $permissionType === PermissionType::Commercial => CommercialAccountTypeCode::LendingProposal,
                $permissionType === PermissionType::Consumer && ! $application->loan?->isSecured() => ConsumerAccountTypeCode::PersonalLoanFixedTerm,
                default => ConsumerAccountTypeCode::AutoLoan,
            },
            consentAndReport: array_filter([
                $request->boolean('creditFileConsent') ? ConsentAndReport::Default->value : null,
                $request->boolean('consumerCommercialConsent') ? ConsentAndReport::ConsumerCommercial->value : null,
            ]),
        );
    }

    public static function fromEquifaxApplyFormRequest(
        EquifaxApplyFormRequest $request,
    ): self {
        return new self(
            reportMethod: $request->enum('reportMethod', ReportMethod::class) ?: ReportMethod::PersonalDetails,
            fileNumber: $request->input('fileNumber'),
            enquiryAmount: $request->integer('enquiryAmount'),
            driversLicenceNumber: $request->string('driversLicenceNumber')->replaceMatches('/\s+/', '')->toString() ?: null,
            employerName: $request->input('employerName'),
            firstName: $request->input('firstGivenName'),
            middleName: $request->input('otherGivenName'),
            lastName: $request->input('familyName'),
            dateOfBirth: $request->input('dateOfBirth'),
            gender: $request->enum('gender', Gender::class),
            currentAddress: AddressFormInput::fromEquifaxApplyFormRequest($request),
            previousAddress: $request->filled('previousAddress')
                ? AddressFormInput::fromEquifaxApplyFormRequest($request, prefix: 'previousAddress.')
                : null,
            scorecards: $request->array('scorecardId'),
            permissionType: $permissionType = $request->enum('permissionType', PermissionType::class) ?: PermissionType::Consumer,
            accountCode: $permissionType === PermissionType::Consumer
                ? $request->enum('accountTypeCode', ConsumerAccountTypeCode::class)
                : $request->enum('accountTypeCode', CommercialAccountTypeCode::class),
            consentAndReport: $request->array('consentAndReport'),
        );
    }

    public function toArray(): array
    {
        return [
            'familyName' => $this->lastName,
            'firstGivenName' => $this->firstName,
            'otherGivenName' => $this->middleName,
            'currentAddress' => $this->currentAddress?->toArray(),
            'previousAddress' => $this->previousAddress?->toArray(),
            'driversLicenceNumber' => $this->driversLicenceNumber,
            'gender' => $this->gender?->value,
            'dateOfBirth' => $this->dateOfBirth,
            'employerName' => $this->employerName,
            'fileNumber' => $this->fileNumber,
            'enquiryAmount' => "{$this->enquiryAmount}",
            'permissionType' => $this->permissionType->value,
            'accountTypeCode' => $this->accountCode?->value,
            'consentAndReport' => $this->consentAndReport,
            'reportMethod' => $this->reportMethod->value,
            'scorecardId' => $this->scorecards,
        ];
    }
}
