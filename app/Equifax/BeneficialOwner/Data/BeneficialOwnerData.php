<?php

declare(strict_types=1);

namespace App\Equifax\BeneficialOwner\Data;

use App\Models\Application\EquifaxReport;
use Illuminate\Contracts\Support\Arrayable;

final readonly class BeneficialOwnerData implements Arrayable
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
            'com:request' => [
                'com:organisation-number' => $this->acn,
            ],
        ];
    }
}
