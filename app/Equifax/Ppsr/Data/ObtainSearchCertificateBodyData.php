<?php

declare(strict_types=1);

namespace App\Equifax\Ppsr\Data;

use App\Models\Application\PpsrDetail;
use Illuminate\Contracts\Support\Arrayable;

final readonly class ObtainSearchCertificateBodyData implements Arrayable
{
    public function __construct(
        public string $searchNumber,
        public string $reportId,
    ) {}

    public static function fromPpsrDetailModel(PpsrDetail $ppsrDetail): self
    {
        return new self(
            searchNumber: $ppsrDetail->search_number ?: '',
            reportId: $ppsrDetail->equifaxReport?->id ?: '',
        );
    }

    public function toArray(): array
    {
        return [
            'v:obtainSearchCertificateRequest' => [
                'data:RequestSearchCertificateRequestType' => [
                    'data:CustomersRequestMessageId' => $this->reportId,
                    'data:CustomersUserDefinedFields' => [],
                    'data:SearchNumber' => $this->searchNumber,
                ],
            ],
        ];
    }
}
