<?php

declare(strict_types=1);

namespace App\Equifax\Data\PreviousEnquiry;

use App\Data\Data;
use App\Models\Application\EquifaxReport;
use Spatie\LaravelData\Attributes\MapOutputName;

class RequestData extends Data
{
    public function __construct(
        #[MapOutputName('prev:enquiryId')]
        public ?string $enquiryId,
        #[MapOutputName('prev:contentType')]
        public string $contentType = 'application/pdf',
    ) {
    }

    public static function fromModel(EquifaxReport $equifax): self
    {
        return new self(
            enquiryId: $equifax->equifax_id,
        );
    }
}
