<?php

declare(strict_types=1);

namespace App\Equifax\Ppsr\Data;

use App\Equifax\Enums\SerialNumberType;
use App\Models\Application\EquifaxReport;
use Illuminate\Contracts\Support\Arrayable;

final readonly class SerialNumberBodyData implements Arrayable
{
    public function __construct(
        public string $serialNumber,
        public SerialNumberType $serialType,
        public string $reportId,
        public bool $validateVin,
    ) {}

    public static function fromEquifaxReport(EquifaxReport $equifaxReport): self
    {
        return new self(
            serialNumber: $equifaxReport->form_request['searchTerm'] ?? '',
            serialType: SerialNumberType::from($equifaxReport->form_request['numberType'] ?? ''),
            reportId: $equifaxReport->id,
            validateVin: (bool) ($equifaxReport->form_request['validateVIN']),
        );
    }

    public function toArray(): array
    {
        return [
            'v:serialNumberSearchRequest' => [
                'veda:validateVIN' => $this->validateVin ? 'true' : 'false',
                'veda:continueUponVINValidationFailureOrServiceNotAvailable' => 'true',
                'data:SearchBySerialNumberRequestType' => [
                    'data:CustomersRequestMessageId' => $this->reportId,
                    'data:CustomersUserDefinedFields' => [],
                    'data:SearchCriteria' => [
                        'data:IncludeArchived' => 'false',
                        'data:IncludeCurrent' => 'true',
                        'data:IncludeExpired' => 'false',
                        'data:IncludeRemoved' => 'false',
                        'data:SerialNumber' => $this->serialNumber,
                        'data:SerialNumberType' => $this->serialType->value,
                    ],
                ],
                'veda:searchCertificateRequired' => 'true',
            ],
        ];
    }
}
