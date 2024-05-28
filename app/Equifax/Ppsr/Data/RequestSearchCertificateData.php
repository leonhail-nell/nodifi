<?php

declare(strict_types=1);

namespace App\Equifax\Ppsr\Data;

use App\Data\Data;
use App\Equifax\Ppsr\Data\Mapper\DataCaseMapper;
use App\Models\Application\PpsrDetail;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapOutputName(DataCaseMapper::class)]
class RequestSearchCertificateData extends Data
{
    public function __construct(
        public string $customersRequestMessageId,
        public array $customersUserDefinedFields,
        public string $searchNumber,
    ) {
    }

    public static function fromPpsrDetailModel(PpsrDetail $ppsrDetail): self
    {
        return new self(
            customersRequestMessageId: $ppsrDetail->equifaxReport->id,
            customersUserDefinedFields: [],
            searchNumber: $ppsrDetail->search_number
        );
    }
}
