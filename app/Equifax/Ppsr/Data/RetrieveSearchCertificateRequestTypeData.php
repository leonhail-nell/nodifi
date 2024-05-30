<?php

declare(strict_types=1);

namespace App\Equifax\Ppsr\Data;

use App\Data\Data;
use App\Equifax\Ppsr\Data\Mapper\DataCaseMapper;
use App\Models\Application\PpsrDetail;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapOutputName(DataCaseMapper::class)]
class RetrieveSearchCertificateRequestTypeData extends Data
{
    public function __construct(
        public string $customersRequestMessageId,
        public array $customersUserDefinedFields,
        public string $searchCertificateNumber,
    ) {
    }

    public static function fromPpsrDetailModel(PpsrDetail $ppsrModel): self
    {
        return new self(
            customersRequestMessageId: $ppsrModel->equifaxReport->id,
            customersUserDefinedFields: [],
            searchCertificateNumber: $ppsrModel->search_certificate_number
        );
    }
}
