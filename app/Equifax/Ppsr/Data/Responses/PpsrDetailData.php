<?php

declare(strict_types=1);

namespace App\Equifax\Ppsr\Data\Responses;

use App\Equifax\Data\EquifaxResponseData;
use App\Models\Application\EquifaxReport;
use Illuminate\Support\Collection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class PpsrDetailData extends EquifaxResponseData
{
    public function __construct(
        /** @var \Illuminate\Support\Collection<\App\Equifax\Ppsr\Data\Responses\PpsrAttachmentData> */
        public Collection $ppsrAttachments,
    ) {}

    public static function fromEquifaxReport(EquifaxReport $equifax): self
    {
        return new self(
            ppsrAttachments: $equifax->ppsrDetails
                ->filter()
                ->map(PpsrAttachmentData::fromPpsrDetail(...))
                ->values(),
        );
    }
}
