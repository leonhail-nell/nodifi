<?php

declare(strict_types=1);

namespace App\Equifax\Data;

use App\Data\Data;
use App\Equifax\Requests\EquifaxApplyFormRequest;
use App\Equifax\Requests\ScoreSeekerFormRequest;
use Stringable;

class Description extends Data implements Stringable
{
    public function __construct(
        public ?string $firstGivenName = null,
        public ?string $familyName = null,
        public ?string $fullCurrentAddress = null,
    ) {
    }

    public static function fromFormRequest(ScoreSeekerFormRequest|EquifaxApplyFormRequest $request)
    {
        return new static(
            firstGivenName: $request->input('firstGivenName'),
            familyName: $request->input('familyName'),
            fullCurrentAddress: $request->input('fullCurrentAddress'),
        );
    }

    public function __toString(): string
    {
        return sprintf('%s %s - %s', $this->firstGivenName, $this->familyName, $this->fullCurrentAddress);
    }
}
