<?php

declare(strict_types=1);

namespace App\Equifax\Data\PreviousEnquiry;

use App\Data\Data;
use App\Models\Application\EquifaxReport;
use Spatie\LaravelData\Attributes\MapOutputName;

class PreviousEnquiryData extends Data
{
    public function __construct(
        #[MapOutputName('prev:request')]
        public RequestData $request,
    ) {
    }

    public static function fromModel(EquifaxReport $equifax): self
    {
        return new self(
            request: RequestData::from($equifax),
        );
    }
}
