<?php

declare(strict_types=1);

namespace App\Equifax\Ppsr\Data;

use App\Equifax\Ppsr\Data\Mapper\ShortVedaCaseMapper;
use App\Models\Application\PpsrDetail;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapOutputName(ShortVedaCaseMapper::class)]
class RetrieveSearchCertificateBodyData extends BodyData
{
    public function __construct(
        public RetrieveSearchCertificateData $retrieveSearchCertificateRequest,
    ) {
    }

    public static function fromPpsrDetailModel(PpsrDetail $ppsrDetail): self
    {
        return new self(
            retrieveSearchCertificateRequest: RetrieveSearchCertificateData::fromPpsrDetailModel($ppsrDetail)
        );
    }
}
