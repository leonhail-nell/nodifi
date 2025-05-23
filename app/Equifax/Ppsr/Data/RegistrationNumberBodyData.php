<?php

declare(strict_types=1);

namespace App\Equifax\Ppsr\Data;

use App\Models\Application\EquifaxReport;
use Illuminate\Contracts\Support\Arrayable;

final readonly class RegistrationNumberBodyData implements Arrayable
{
    public function __construct(
        public string $registrationNumber,
        public string $reportId,
    ) {}

    public static function fromEquifaxReport(EquifaxReport $equifaxReport): self
    {
        return new self(
            registrationNumber: $equifaxReport->form_request['searchTerm'] ?? '',
            reportId: $equifaxReport->id,
        );
    }

    public function toArray(): array
    {
        return [
            'v:registrationNumberSearchRequest' => [
                'data:SearchByRegistrationNumberRequestType' => [
                    'data:CustomersRequestMessageId' => $this->reportId,
                    'data:CustomersUserDefinedFields' => [],
                    'data:SearchCriteria' => [
                        'data:RegistrationNumber' => $this->registrationNumber,
                    ],
                ],
                'veda:searchCertificateRequired' => 'true',
            ],
        ];
    }
}
