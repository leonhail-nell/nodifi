<?php

declare(strict_types=1);

namespace App\Equifax\CompanyFileCurrent\Data\Responses;

use App\Data\Data;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;

class RegistrySummaryData extends Data
{
    public function __construct(
        public string $abn,
        public ?Carbon $abnSuppliedDate,
        public string $legalName,
        public string $abnStatus,
        public ?Carbon $abnStatusFromDate,
        public string $entityTypeIndicator,
        public ?AddressData $businessAddress,
        public string $generalMessage,
    ) {}

    public static function fromArray(array $array): self
    {
        return new self(
            abn: Arr::get($array, 'ns6:ABN', ''),
            abnSuppliedDate: Carbon::make(Arr::get($array, 'ns6:ABN-supplied-date')),
            legalName: Arr::get($array, 'ns6:legal-name', ''),
            abnStatus: Arr::get($array, 'ns6:ABN-status', ''),
            abnStatusFromDate: Carbon::make(Arr::get($array, 'ns6:ABN-status-from-date')),
            entityTypeIndicator: Arr::get($array, 'ns6:entity-type-indicator', ''),
            businessAddress: AddressData::fromArray(Arr::get($array, 'ns6:business-address') ?: [], 'ns6'),
            generalMessage: Arr::get($array, 'ns6:general-messages.ns6:general-message.ns6:message-string') ?:
                Arr::get($array, 'ns6:general-messages.ns6:general-message.0.ns6:message-string', ''),
        );
    }
}
