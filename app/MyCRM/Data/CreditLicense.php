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

    public function formatCreditAuthDetails(): string
    {
        // They are an employee of a business with a Credit License
        if ($this->isBrokerCreditRepresentative === false) {
            return $this->creditLicenseNumber
                ? 'Australian Credit License Number: '.$this->creditLicenseNumber
                : 'Australian Credit License Number: N/A';
        }

        // They have their own Credit Rep Number
        return $this->creditRepresentativeNumber
            ? 'Credit Representative Number: '.$this->creditRepresentativeNumber
            : 'Credit Representative Number: N/A';
    }
}
