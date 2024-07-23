<?php

declare(strict_types=1);

namespace App\MyCRM\Data;

use Saloon\Contracts\DataObjects\WithResponse;
use Saloon\Http\Response;
use Saloon\Traits\Responses\HasResponse;

class CreditLicense implements WithResponse
{
    use HasResponse;

    public function __construct(
        public string $creditLicenseNumber,
        public string $name,
        public string $companyNumber,
        public string $businessNumber,
        public string $email,
        public string $phone,
        public string $address,
        public string $idrComplaintsOfficer,
        public string $idrAddress,
        public string $idrEmail,
        public ?string $creditRepresentativeNumber,
        public bool $isBrokerCreditRepresentative,
    ) {}

    public static function fromResponse(Response $response): self
    {
        $data = $response->json();

        return new static(
            creditLicenseNumber: $data['creditLicenseNumber'],
            name: $data['name'],
            companyNumber: $data['companyNumber'],
            businessNumber: $data['businessNumber'],
            email: $data['email'],
            phone: $data['phone'],
            address: $data['address'],
            idrComplaintsOfficer: $data['idrComplaintsOfficer'],
            idrAddress: $data['idrAddress'],
            idrEmail: $data['idrEmail'],
            creditRepresentativeNumber: $data['creditRepresentativeNumber'],
            isBrokerCreditRepresentative: $data['isBrokerCreditRepresentative']
        );
    }
}
