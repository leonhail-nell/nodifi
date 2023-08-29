<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Models\Application\Business;
use Carbon\CarbonInterface;

final class CompanyNumberType extends DataTransferObject
{
    public ?string $ABN;

    public ?string $ABRN;

    public ?string $ACN;

    public ?string $ABNACN;

    public ?CarbonInterface $dateABNRegistered;

    public static function fromBusiness(Business $business): self
    {
        return new self([
            'ABN' => $business->abn_number,
            'ACN' => $business->acn_number,
            'dateABNRegistered' => $business->date_registered_abn,
        ]);
    }

    public function toArray(): array
    {
        return array_filter(array_merge(parent::toArray(), [
            'DateABNRegistered' => $this->dateABNRegistered?->format('j/n/Y'),
        ]));
    }
}
