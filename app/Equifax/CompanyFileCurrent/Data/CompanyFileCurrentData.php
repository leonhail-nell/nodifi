<?php

declare(strict_types=1);

namespace App\Equifax\CompanyFileCurrent\Data;

use App\Models\Application\EquifaxReport;
use Illuminate\Contracts\Support\Arrayable;

final readonly class CompanyFileCurrentData implements Arrayable
{
    public function __construct(
        public string $acn,
    ) {}

    public static function fromEquifaxReport(EquifaxReport $report): self
    {
        return new self(
            acn: data_get($report->form_request, 'acn', ''),
        );
    }

    public function toArray(): array
    {
        return [
            'cfc:request' => [
                'cfc:organisation-number' => $this->acn,
            ],
        ];
    }
}
