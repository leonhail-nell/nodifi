<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\ApplicantNccp;

use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\LoanRepaymentMethod;
use App\Models\Application\Person;

final class HowTheApplicantProposeToRepayTheLoan extends DataTransferObject
{
    public ?string $response;

    public ?string $details;

    public static function fromModel(Person $person): ?self
    {
        if (
            (! $person->lender_pepper_is_planning_to_retire)
            || blank($response = LoanRepaymentMethod::tryFromNull($person->lender_pepper_response))
        ) {
            return null;
        }

        return new self([
            'response' => $response->value,
            'details' => $response->isOther() ? $person->lender_pepper_details : null,
        ]);
    }
}
