<?php

declare(strict_types=1);

namespace App\MyCRM\Data;

use Saloon\Contracts\DataObjects\WithResponse;
use Saloon\Traits\Responses\HasResponse;

class TopLenders implements WithResponse
{
    use HasResponse;

    public function __construct(
        public BrokerInfo $brokerInfo,
        public LicenseeInfo $licenseeInfo,
    ) {}

    public static function fromTopLendersResponse(array $response): self
    {
        return new self(
            brokerInfo: BrokerInfo::fromBrokerInfo($response['brokerInfo']),
            licenseeInfo: LicenseeInfo::fromLicenseeInfo($response['licenseeInfo'])
        );
    }
}
