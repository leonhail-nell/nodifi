<?php

declare(strict_types=1);

namespace App\Equifax\Ppsr\Data;

use App\Data\Data;
use App\Equifax\Ppsr\Data\Mapper\DataCaseMapper;
use App\Models\Application\PpsrDetail;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapOutputName(DataCaseMapper::class)]
class SearchCertificateData extends Data
{
    public function __construct(
        public RequestSearchCertificateData $requestSearchCertificateRequestType,
    ) {
    }

    public static function fromPpsrDetailModel(PpsrDetail $ppsrDetail): self
    {
        return new self(
            requestSearchCertificateRequestType: RequestSearchCertificateData::fromPpsrDetailModel($ppsrDetail),
        );
    }
}
