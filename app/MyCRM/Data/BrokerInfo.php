<?php

declare(strict_types=1);

namespace App\MyCRM\Data;

use Illuminate\Support\Collection;

class BrokerInfo
{
    public function __construct(
        /** @var \Illuminate\Support\Collection<\App\MyCRM\Data\TopLenderList> $topLenderList */
        public Collection $topLenderList,
        public int $lastYearLenderCount,
        public ?string $brokerFullName,
    ) {}

    public static function fromBrokerInfo(array $brokerInfo): self
    {
        return new self(
            topLenderList: collect($brokerInfo['topLenderList'])
                ->map(fn ($lender) => TopLenderList::fromTopLenderList($lender)),
            lastYearLenderCount: $brokerInfo['lastYearLenderCount'],
            brokerFullName: $brokerInfo['brokerFullName']
        );
    }
}
