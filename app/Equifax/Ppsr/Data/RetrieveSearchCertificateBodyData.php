<?php

declare(strict_types=1);

namespace App\Equifax\Ppsr\Data;

use App\Models\Application\PpsrDetail;
use Illuminate\Contracts\Support\Arrayable;

final readonly class RetrieveSearchCertificateBodyData implements Arrayable
{
    public function __construct(
        public string $searchCertificateNumber,
        public string $reportId,
    ) {}

    public static function fromPpsrDetailModel(PpsrDetail $ppsrDetail): self
    {
        return new self(
            searchCertificateNumber: $ppsrDetail->search_certificate_number ?: '',
            reportId: $ppsrDetail->equifaxReport?->id ?: '',
        );
    }

    public function toArray(): array
    {
        return [
            'v:retrieveSearchCertificateRequest' => [
                'data:RetrieveSearchCertificateRequestType' => [
                    'data:CustomersRequestMessageId' => $this->reportId,
                    'data:CustomersUserDefinedFields' => [],
                    'data:SearchCertificateNumber' => $this->searchCertificateNumber,
                ],
            ],
        ];
    }
}
