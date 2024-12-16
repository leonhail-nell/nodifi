<?php

declare(strict_types=1);

namespace App\Enablement\Data;

use Illuminate\Contracts\Support\Arrayable;

final class BrokerDetailsData implements Arrayable
{
    public function __construct(
        public readonly ?string $name,
        public readonly BrokerGroupData $brokerGroup,
        public readonly LicenseeData $licensee,
    ) {}

    public function toArray()
    {
        return [
            'name' => $this->name,
            'brokerGroup' => $this->brokerGroup->toArray(),
            'licensee' => $this->licensee->toArray(),
        ];
    }
}
