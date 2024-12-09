<?php

declare(strict_types=1);

namespace App\Equifax\CompanyFileCurrent\Data\Responses;

use App\Equifax\Data\EquifaxResponseData;
use App\Equifax\Enums\YesNo;
use Illuminate\Support\Arr;

class ShareHoldingData extends EquifaxResponseData
{
    public function __construct(
        public string $type,
        public string $class,
        public string $numberHeld,
        public YesNo $beneficiallyOwned,
        public YesNo $fullyPaid,
        public OfficerData $member,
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
            member: OfficerData::fromArray(Arr::get($array, 'ns7:members.ns7:member', []))
        );
    }
}
