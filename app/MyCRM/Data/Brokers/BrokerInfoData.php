<?php

declare(strict_types=1);

namespace App\MyCRM\Data\Brokers;

use App\MyCRM\Data;

final class BrokerInfoData extends Data
{
    /**
     * @param  \App\MyCRM\Data\Brokers\LenderListData[]  $topLenderList
     */
    public function __construct(
        public array $topLenderList,
        public int $lastYearLenderCount,
        public string $brokerFullName,
    ) {}

    public static function fromArray(array $parameters): static
    {
        return new self(
            topLenderList: array_map(LenderListData::fromArray(...), $parameters['topLenderList'] ?? []),
            lastYearLenderCount: (int) ($parameters['lastYearLenderCount'] ?? 0),
            brokerFullName: $parameters['brokerFullName'] ?? '',
        );
    }
}
