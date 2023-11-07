<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Plenti\DataTransferObjects\Fields;

use App\DataTransferObjects\Lender\Contracts\BuildsFromAttributes;
use App\Nodifi\Money\Money;
use Spatie\DataTransferObject\DataTransferObject;

class Income extends DataTransferObject implements BuildsFromAttributes
{
    public ?Money $partnerIncome;

    public static function fromAttribute(mixed $lender, array $parameters): self
    {
        return new static([
            'partnerIncome' => Money::make($lender['partnerIncome'] ?? null),
        ]);
    }

    public function toArray(): array
    {
        return [
            'partnerIncome' => $this->partnerIncome->toInteger(),
        ];
    }
}
