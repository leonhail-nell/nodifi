<?php

declare(strict_types=1);

namespace App\MyCRM\Data;

use Saloon\Contracts\DataObjects\WithResponse;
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
        public string $idrPhone,
        public bool $isBrokerCreditRepresentative,
        public bool $isOrgCreditRepresentative,
        public ?string $creditRepresentativeNumber = null,
        public ?string $orgCreditRepresentativeNumber = null,
    ) {}

    public static function fromResponse(array $creditLicense): self
    {
        return new static(
            creditLicenseNumber: $creditLicense['creditLicenseNumber'],
            name: $creditLicense['name'],
            companyNumber: $creditLicense['companyNumber'],
            businessNumber: $creditLicense['businessNumber'],
            email: $creditLicense['email'],
            phone: $creditLicense['phone'],
            address: $creditLicense['address'],
            idrComplaintsOfficer: $creditLicense['idrComplaintsOfficer'],
            idrAddress: $creditLicense['idrAddress'],
            idrEmail: $creditLicense['idrEmail'],
            idrPhone: $creditLicense['idrPhone'],
            isBrokerCreditRepresentative: $creditLicense['isBrokerCreditRepresentative'],
            isOrgCreditRepresentative: $creditLicense['isOrgCreditRepresentative'],
            creditRepresentativeNumber: $creditLicense['creditRepresentativeNumber'],
            orgCreditRepresentativeNumber: $creditLicense['orgCreditRepresentativeNumber'],
        );
    }

    public function formatDetails(): string
    {
        return $this->isBrokerCreditRepresentative === false
            ? $this->formatLicenseeDetails()
            : $this->formatCreditRepDetails();
    }

    public function formatCreditRepDetails(): string
    {
        return 'Credit Representative Number: '.($this->creditRepresentativeNumber ?: 'N/A');
    }

    public function formatLicenseeDetails(): string
    {
        return 'Australian Credit License Number: '.($this->creditLicenseNumber ?: 'N/A');
    }
}
