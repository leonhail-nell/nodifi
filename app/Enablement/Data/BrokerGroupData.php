<?php

declare(strict_types=1);

namespace App\Enablement\Data;

use Illuminate\Contracts\Support\Arrayable;

final class BrokerGroupData implements Arrayable
{
    public function __construct(
        public readonly ?string $name,
        public readonly ?string $fullAddress,
        public readonly ?string $creditAuthDetails,
        public readonly ?string $abn,
        public readonly ?string $creditType,
        public readonly ?string $legalEntityName,
    ) {}

    public function toArray()
    {
        return [
            'name' => $this->name,
            'fullAddress' => $this->fullAddress,
            'creditAuthDetails' => $this->creditAuthDetails,
            'abn' => $this->abn,
            'creditType' => $this->creditType,
            'legalEntityName' => $this->legalEntityName,
        ];
    }
}
