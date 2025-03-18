<?php

declare(strict_types=1);

namespace App\MyCRM\Data\Brokers;

use App\MyCRM\Data;

final class TopLenderData extends Data
{
    public function __construct(
        public BrokerInfoData $brokerInfo,
        public LicenseeInfoData $licenseeInfo,
    ) {}

    public static function fromArray(array $parameters): static
    {
        return new self(
            brokerInfo: BrokerInfoData::fromArray($parameters['brokerInfo'] ?? []),
            licenseeInfo: LicenseeInfoData::fromArray($parameters['licenseeInfo'] ?? []),
        );
    }
}
