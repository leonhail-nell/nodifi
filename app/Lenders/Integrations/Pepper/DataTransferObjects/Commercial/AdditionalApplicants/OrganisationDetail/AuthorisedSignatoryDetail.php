<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\AdditionalApplicants\OrganisationDetail;

use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Lenders\Integrations\Pepper\Enum\Commercial\Title;
use App\Models\Application\Business;

class AuthorisedSignatoryDetail extends DataTransferObject
{
    public string $firstName;

    public string $lastName;

    public Title $title;

    public ?string $mobile;

    public ?string $email;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'title' => Title::from($parameters['title']),
        ]));
    }

    public static function fromBusiness(Business $business): static
    {
        return new static([
            'firstName' => $business->lender->pepper->firstName,
            'lastName' => $business->lender->pepper->lastName,
            'title' => $business->lender->pepper->title->value,
            'email' => $business->lender->pepper->email,
            'mobile' => $business->lender->pepper->mobile,
        ]);
    }
}
