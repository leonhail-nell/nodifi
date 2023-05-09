<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\PrimaryApplicant\AbnContinuity;
use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Lenders\Integrations\Pepper\DataTransferObjects\PaymentDetails;
use App\Lenders\Integrations\Pepper\Enum\Commercial\ApplicantType;
use App\Lenders\Integrations\Pepper\Enum\IndustryType;
use App\Models\Application\Business;

class PrimaryApplicant extends DataTransferObject
{
    public ?AbnContinuity $abnContinuity;

    public ?string $mainBusinessActivity;

    public string $applicantId;

    public ApplicantType $applicantType;

    public ?string $abn;

    public ?string $acn;

    public ?IndustryType $industry;

    public bool $isAbnContinuityRequired = false;

    public ?Addresses $addresses;

    public ?PaymentDetails $paymentDetails;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'abn' => $parameters['abn'] ?? null,
            'acn' => $parameters['acn'] ?? null,
            'applicantId' => (string) $parameters['applicantId'],
            'applicantType' => ApplicantType::entity(),
        ]));
    }

    public static function fromBusiness(Business $business): static
    {
        return new static([
            'abnContinuity' => AbnContinuity::fromBusiness($business),
            'mainBusinessActivity' => $business->nature_of_business,
            'applicantId' => $business->external_identifier,
            'abn' => $business->abn_number,
            'acn' => $business->acn_number,
            'industry' => $business->lender->pepper->industry,
            'addresses' => Addresses::fromBusiness($business),
            'paymentDetails' => PaymentDetails::fromLoan($business->application->loan),
        ]);
    }

    public function toArray(): array
    {
        return array_of_strings(parent::toArray(), except: [
            'abnContinuity',
            'addresses',
            'isAbnContinuityRequired',
        ]);
    }
}
