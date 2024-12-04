<?php

declare(strict_types=1);

namespace App\MyCRM\Data;

use Saloon\Contracts\DataObjects\WithResponse;
use Saloon\Traits\Responses\HasResponse;

class CreditLicense implements WithResponse
{
    use HasResponse;

    public function __construct(
        public ?string $creditLicenseNumber,
        public ?string $name,
        public ?string $companyNumber,
        public ?string $businessNumber,
        public ?string $email,
        public ?string $phone,
        public ?string $address,
        public ?string $idrComplaintsOfficer,
        public ?string $idrAddress,
        public ?string $idrEmail,
        public ?string $idrPhone,
        public bool $isBrokerCreditRepresentative,
        public bool $isOrgCreditRepresentative,
        public ?string $creditRepresentativeNumber,
        public ?string $orgCreditRepresentativeNumber,
    ) {}

    public static function fromResponse(array $creditLicense): self
    {
        return new static(
            creditLicenseNumber: $creditLicense['creditLicenseNumber'] ?? null,
            name: $creditLicense['name'] ?? null,
            companyNumber: $creditLicense['companyNumber'] ?? null,
            businessNumber: $creditLicense['businessNumber'] ?? null,
            email: $creditLicense['email'] ?? null,
            phone: $creditLicense['phone'] ?? null,
            address: $creditLicense['address'] ?? null,
            idrComplaintsOfficer: $creditLicense['idrComplaintsOfficer'] ?? null,
            idrAddress: $creditLicense['idrAddress'] ?? null,
            idrEmail: $creditLicense['idrEmail'] ?? null,
            idrPhone: $creditLicense['idrPhone'] ?? null,
            isBrokerCreditRepresentative: $creditLicense['isBrokerCreditRepresentative'] ?? false,
            isOrgCreditRepresentative: $creditLicense['isOrgCreditRepresentative'] ?? false,
            creditRepresentativeNumber: $creditLicense['creditRepresentativeNumber'] ?? null,
            orgCreditRepresentativeNumber: $creditLicense['orgCreditRepresentativeNumber'] ?? null,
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
