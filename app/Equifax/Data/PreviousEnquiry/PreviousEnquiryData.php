<?php

declare(strict_types=1);

namespace App\Equifax\Data\PreviousEnquiry;

use App\Models\Application\EquifaxReport;
use Illuminate\Contracts\Support\Arrayable;

final readonly class PreviousEnquiryData implements Arrayable
{
    public function __construct(
        public ?string $enquiryId,
    ) {}

    public static function fromEquifaxReport(EquifaxReport $equifax): self
    {
        return new self(
            enquiryId: $equifax->equifax_id,
        );
    }

    public function toArray(): array
    {
        return [
            'prev:request' => [
                'prev:enquiryId' => $this->enquiryId,
                'prev:contentType' => 'application/pdf',
            ],
        ];
    }
}
