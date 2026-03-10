<?php

declare(strict_types=1);

namespace App\Equifax\CompanyFileCurrent\Data\Responses;

use App\Data\Data;
use App\Equifax\Concerns\FormatsArray;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;

class ChargeData extends Data
{
    use FormatsArray;

    public function __construct(
        public string $number,
        public string $chargeStatus,
        public ?Carbon $registeredDate,
        public string $chargeType,
        public string $chargeTypeDescription,
        public ?Carbon $createdDate,
        public ?Carbon $expiryDate,
        public string $preAsicChargeNumber,
        #[DataCollectionOf(ChargeeData::class)]
        public DataCollection $chargees,
        #[DataCollectionOf(DocumentData::class)]
        public DataCollection $documents,
    ) {}

    public static function fromArray(array $array): self
    {
        return new self(
            number: Arr::get($array, 'ns7:asic-charge-number', ''),
            chargeStatus: Arr::get($array, 'ns7:charge-status._attributes.description', ''),
            registeredDate: Carbon::make(Arr::get($array, 'ns7:registered-date.ns7:date')),
            chargeType: Arr::get($array, 'ns7:charge-type._value', ''),
            chargeTypeDescription: Arr::get($array, 'ns7:charge-type._attributes.description', ''),
            createdDate: Carbon::make(Arr::get($array, 'ns7:created-date.ns7:date')),
            expiryDate: Carbon::make(Arr::get($array, 'ns7:expiry-date.ns7:date')),
            preAsicChargeNumber: Arr::get($array, 'ns7:pre-asic-charge-number', ''),
            chargees: ChargeeData::collect(collect(self::toInnerArrayItem(Arr::get($array, 'ns7:chargees.ns7:chargee') ?: []))->map(
                fn ($chargee) => ChargeeData::fromArray($chargee)
            ), DataCollection::class),
            documents: DocumentData::collect(collect(self::toInnerArrayItem(Arr::get($array, 'ns7:charge-documents.ns7:charge-document') ?: []))->map(
                fn ($document) => DocumentData::fromArray($document)
            ), DataCollection::class),
        );
    }
}
