<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\ApplicantNccp;

use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\LoanRepaymentMethod;
use App\Models\Application\Person;

final class HowTheApplicantProposeToRepayTheLoan extends DataTransferObject
{
    public ?LoanRepaymentMethod $response;

    public ?string $details;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'response' => LoanRepaymentMethod::tryFrom($parameters['response'] ?? null),
        ]));
    }

    public static function fromModel(Person $person): ?self
    {
        if (! $person->lender_pepper_is_planning_to_retire) {
            return null;
        }

        return new self([
            'response' => LoanRepaymentMethod::tryFrom($person->lender_pepper_response),
            'details' => $person->lender_pepper_details,
        ]);
    }

    public function toArray(): array
    {
        return array_of_strings(parent::toArray());
    }
}
