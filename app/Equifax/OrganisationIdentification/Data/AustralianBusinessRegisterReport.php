<?php

declare(strict_types=1);

namespace App\Equifax\OrganisationIdentification\Data;

use App\Enums\AuState;
use App\Equifax\OrganisationIdentification\Enums\BusinessRegisterStatus;
use Carbon\CarbonImmutable;

final readonly class AustralianBusinessRegisterReport
{
    public function __construct(
        public ?string $tradingName,
        public ?string $asicNumber,
        public ?string $asicNumberType,
        public ?string $abn,
        public ?BusinessRegisterStatus $abnStatus,
        public ?CarbonImmutable $abnStatusFromDate,
        public ?string $entityTypeInd,
        public ?string $entityTypeText,
        public ?string $individualName,
        public ?string $nonIndividualName,
        public ?AuState $businessAddressState,
        public ?string $businessAddressPostcode,
        public ?BusinessRegisterStatus $gstStatus,
        public ?CarbonImmutable $gstStatusFromDate,
    ) {}

    public static function fromArray(array $values): self
    {
        return new self(
            tradingName: data_get($values, 'TradingName'),
            asicNumber: data_get($values, 'ASICNumber'),
            asicNumberType: data_get($values, 'ASICNumberType'),
            abn: data_get($values, 'ABN'),
            abnStatus: BusinessRegisterStatus::tryFrom(data_get($values, 'ABNStatus', '')),
            abnStatusFromDate: filled($date = data_get($values, 'ABNStatusFromDate'))
                ? CarbonImmutable::createFromFormat('Y-m-d', $date)
                : null,
            entityTypeInd: data_get($values, 'EntityTypeInd'),
            entityTypeText: data_get($values, 'EntityTypeText'),
            individualName: data_get($values, 'IndividualName'),
            nonIndividualName: data_get($values, 'NonIndividualName'),
            businessAddressState: AuState::tryFromNull(data_get($values, 'BusinessAddressState')),
            businessAddressPostcode: data_get($values, 'BusinessAddressPostcode'),
            gstStatus: BusinessRegisterStatus::tryFrom(data_get($values, 'GSTStatus', '')),
            gstStatusFromDate: filled($date = data_get($values, 'GSTStatusFromDate'))
                ? CarbonImmutable::createFromFormat('Y-m-d', $date)
                : null
        );
    }
}
