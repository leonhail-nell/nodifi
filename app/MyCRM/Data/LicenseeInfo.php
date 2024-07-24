<?php

declare(strict_types=1);

namespace App\MyCRM\Data;

use Illuminate\Support\Collection;

class LicenseeInfo
{
    public function __construct(
        /** @var \Illuminate\Support\Collection<\App\MyCRM\Data\TopLenderList> $topLenderList */
        public Collection $topLenderList,
    ) {}

    public static function fromLicenseeInfo(array $licenseeInfo): self
    {
        return new self(
            topLenderList: collect($licenseeInfo['topLenderList'])
                ->map(fn ($lender) => TopLenderList::fromTopLenderList($lender))
        );
    }
}
