<?php

declare(strict_types=1);

namespace App\Equifax\Ppsr\Data;

use App\Data\Data;
use App\Equifax\Ppsr\Data\Mapper\ShortVedaCaseMapper;
use App\Models\Application\PpsrDetail;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapOutputName(ShortVedaCaseMapper::class)]
class ObtainSearchCertificateBodyData extends Data
{
    public function __construct(
        public SearchCertificateData $obtainSearchCertificateRequest,
    ) {
    }

    public static function fromPpsrDetailModel(PpsrDetail $ppsrDetail): self
    {
        return new self(
            obtainSearchCertificateRequest: SearchCertificateData::fromPpsrDetailModel($ppsrDetail)
        );
    }
}
