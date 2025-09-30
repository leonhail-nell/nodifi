<?php

declare(strict_types=1);

namespace App\MyCRM\Subscription\Data;

final readonly class Business
{
    public function __construct(
        public string $partnerRt,
        public string $inboundPartnerId,
        public ?string $abn,
        public string $partnerName,
        public string $legalBusinessName,
        public ?string $registeredName,
        public string $brandingColor,
        public ?string $logoUrl = null,
        public bool $bidFlow = false,
        public bool $rateLock = true,
        public int $discountLock = 0,
        public bool $loanMarket = false,
        public ?int $enterpriseId = null,
        public ?string $phone = null,
        public ?string $email = null,
        public ?string $servicePlanCode = null,
        public ?string $servicePlanName = null,
        public bool $active = false,
    ) {}

    public static function fromArray(array $business): Business
    {
        return new self(
            partnerRt: $business['partnerRt'],
            inboundPartnerId: $business['inboundPartnerId'],
            abn: $business['abn'],
            partnerName: $business['partnerName'],
            legalBusinessName: $business['legalBusinessName'],
            registeredName: $business['registeredName'],
            brandingColor: $business['brandingColor'],
            logoUrl: $business['logoUrl'],
            bidFlow: $business['bidFlow'],
            rateLock: $business['rateLock'],
            discountLock: $business['discountLock'],
            loanMarket: $business['loanMarket'],
            enterpriseId: $business['enterpriseId'],
            phone: $business['phone'] ?? null,
            email: $business['email'] ?? null,
            servicePlanCode: $business['servicePlanCode'] ?? null,
            servicePlanName: $business['servicePlanName'] ?? null,
            active: $business['active']
        );
    }
}
