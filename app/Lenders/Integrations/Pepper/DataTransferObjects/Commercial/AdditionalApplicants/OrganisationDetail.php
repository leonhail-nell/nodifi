<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\AdditionalApplicants;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\AdditionalApplicants\OrganisationDetail\AuthorisedSignatoryDetail;
use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Lenders\Integrations\Pepper\Enum\Commercial\IndustryType;
use App\Models\Application\Business;

class OrganisationDetail extends DataTransferObject
{
    public ?string $abn;

    public ?string $acn;

    public ?IndustryType $industry;

    public string $mainBusinessActivity;

    public ?AuthorisedSignatoryDetail $authorisedSignatoryDetails;

    public static function fromBusiness(Business $business): static
    {
        return new static([
            'abn' => $business->abn_number,
            'acn' => $business->acn_number,
            'industry' => $business->lender->pepper->industry,
            'mainBusinessActivity' => $business->nature_of_business,
            'authorisedSignatoryDetails' => (filter_var($business->lender->pepper->isAuthorisedSignatory?->value, FILTER_VALIDATE_BOOLEAN))
                ? AuthorisedSignatoryDetail::fromBusiness($business)
                : null,
        ]);
    }

    public function toArray(): array
    {
        return array_of_strings(parent::toArray(), except: [
            'authorisedSignatoryDetails',
        ]);
    }
}
