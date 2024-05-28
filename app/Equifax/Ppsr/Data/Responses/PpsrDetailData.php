<?php

declare(strict_types=1);

namespace App\Equifax\Ppsr\Data\Responses;

use App\Equifax\Data\EquifaxResponseData;
use App\Models\Application\EquifaxReport;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class PpsrDetailData extends EquifaxResponseData
{
    public function __construct(
        #[DataCollectionOf(PpsrAttachmentData::class)]
        public DataCollection $ppsrAttachments,
    ) {
    }

    public static function fromModel(EquifaxReport $equifax): self
    {
        return new static(
            ppsrAttachments: PpsrAttachmentData::fromArray($equifax)
        );
    }
}
