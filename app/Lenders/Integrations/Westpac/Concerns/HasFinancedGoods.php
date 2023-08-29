<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Concerns;

use App\Models\Application\Purchase;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

trait HasFinancedGoods
{
    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Models\Application\Purchase>  $purchases
     */
    public static function fromPurchases(Collection $purchases): static
    {
        $class = Str::of(static::class)->classBasename();

        $child = $class
            ->before('Type')
            ->singular()
            ->append('Type')
            ->prepend(Str::of(static::class)->beforeLast('\\')->append('\\'))
            ->toString();

        $key = match (true) {
            method_exists(static::class, 'purchaseKey') => static::purchaseKey(),
            default => $class->camel()->before('Type')->singular()->toString(),
        };

        return new static([
            $key => $purchases->map(
                fn (Purchase $purchase) => $child::fromPurchase($purchase)
            )->values()->all(),
        ]);
    }
}
