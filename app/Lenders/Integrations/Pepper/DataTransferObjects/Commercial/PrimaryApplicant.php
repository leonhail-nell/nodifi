<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\PrimaryApplicant\AbnContinuity;
use App\Lenders\Integrations\Pepper\Enum\Commercial\ApplicantType;
use App\Lenders\Integrations\Pepper\Enum\IndustryType;
use App\Models\Application\Business;
use Spatie\DataTransferObject\DataTransferObject;

class PrimaryApplicant extends DataTransferObject
{
    public ?AbnContinuity $abnContinuity;

    public ?string $mainBusinessActivity;

    public string $applicantId;

    public ApplicantType $applicantType;

    public string $abn;

    public string $acn;

    public ?IndustryType $industry;

    public ?Addresses $addresses;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'applicantId' => (string) $parameters['applicantId'],
            'applicantType' => ApplicantType::entity(),
        ]));
    }

    public static function fromBusiness(Business $business): static
    {
        return new static([
            'abnContinuity' => AbnContinuity::fromBusiness($business),
            'mainBusinessActivity' => $business->lender->pepper->mainBusinessActivity,
            'applicantId' => $business->id,
            'abn' => $business->abn_number,
            'acn' => $business->acn_number,
            'industry' => $business->lender->pepper->industry,
            'addresses' => Addresses::fromBusiness($business),
        ]);
    }
}
