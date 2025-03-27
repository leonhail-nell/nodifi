<?php

declare(strict_types=1);

namespace App\Data;

use App\Data\Applications\AddressData;
use App\Models\Application\Lender;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

/**
 * @method static \App\Data\LenderData|null tryFrom(\App\Models\Application\Lender|null $lender)
 */
#[TypeScript]
class LenderData extends Data
{
    public function __construct(
        public int $id,
        public string $name,
        public string $slug,
        public string $businessName,
        public ?AddressData $address,
    ) {}

    public static function fromLender(Lender $lender): self
    {
        return new self(
            $lender->id,
            $lender->name,
            $lender->slug,
            $lender->business_name ?: '',
            $lender->address ? AddressData::from($lender->address) : null,
        );
    }
}
