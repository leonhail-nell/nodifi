<?php

declare(strict_types=1);

namespace App\Equifax\CompanyFileCurrent\Data\Responses;

use App\Data\Data;
use App\Equifax\Concerns\FormatsArray;
use App\Equifax\Enums\YesNo;
use Illuminate\Support\Arr;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;

class ShareHoldingData extends Data
{
    use FormatsArray;

    public function __construct(
        public string $type,
        public string $class,
        public string $numberHeld,
        public YesNo $beneficiallyOwned,
        public YesNo $fullyPaid,
        #[DataCollectionOf(OfficerData::class)]
        public DataCollection $members,
    ) {}

    public static function fromArray(array $array): self
    {
        $share = Arr::get($array, 'ns7:share-holding');

        return new self(
            type: Arr::get($array, '_attributes.detail-type', ''),
            class: Arr::get($share, 'ns7:class-code', ''),
            numberHeld: Arr::get($share, 'ns7:number-held', ''),
            beneficiallyOwned: YesNo::from(Arr::get($share, 'ns7:beneficially-owned')),
            fullyPaid: YesNo::from(Arr::get($share, 'ns7:fully-paid')),
            members: OfficerData::collect(collect(self::toInnerArrayItem(Arr::get($array, 'ns7:members.ns7:member') ?: []))->map(
                fn ($member) => OfficerData::fromArray($member, $share)
            ), DataCollection::class),
        );
    }
}
