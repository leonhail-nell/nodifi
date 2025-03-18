<?php

declare(strict_types=1);

namespace App\MyCRM\Data\Brokers;

use App\MyCRM\Data;

final class BrokerLicenseData extends Data
{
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
        public string $creditRepresentativeNumber,
        public bool $isBrokerCreditRepresentative,
        public string $orgCreditRepresentativeNumber,
        public bool $isOrgCreditRepresentative,
    ) {}

    public static function fromArray(array $parameters): static
    {
        return new self(
            creditLicenseNumber: $parameters['creditLicenseNumber'] ?? '',
            name: $parameters['name'] ?? '',
            companyNumber: $parameters['companyNumber'] ?? '',
            businessNumber: $parameters['businessNumber'] ?? '',
            email: $parameters['email'] ?? '',
            phone: $parameters['phone'] ?? '',
            address: $parameters['address'] ?? '',
            idrComplaintsOfficer: $parameters['idrComplaintsOfficer'] ?? '',
            idrAddress: $parameters['idrAddress'] ?? '',
            idrEmail: $parameters['idrEmail'] ?? '',
            idrPhone: $parameters['idrPhone'] ?? '',
            creditRepresentativeNumber: $parameters['creditRepresentativeNumber'] ?? '',
            isBrokerCreditRepresentative: $parameters['isBrokerCreditRepresentative'] ?? false,
            orgCreditRepresentativeNumber: $parameters['orgCreditRepresentativeNumber'] ?? '',
            isOrgCreditRepresentative: $parameters['isOrgCreditRepresentative'] ?? false,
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
