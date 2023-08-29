<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Models\Application\Asset;
use App\Models\Application\Business;
use App\Models\Application\Liability;
use App\Models\Application\Loan;
use App\Models\Application\Person;
use App\Models\Application\Purchase;
use App\Nodifi\ModelStore;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

final class OwnershipType extends DataTransferObject
{
    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\PercentOwnedType[]|null */
    public ?array $percentOwned;

    public static function fromAsset(Asset $asset): self
    {
        return self::fromOwnership(
            $asset->people->merge($asset->businesses)
        );
    }

    public static function fromLiability(Liability $liability): self
    {
        return self::fromOwnership(
            $liability->people->merge($liability->businesses)
        );
    }

    public static function fromPurchase(Purchase $purchase): self
    {
        return self::fromOwnership(collect([
            $purchase->application->loan,
        ]));
    }

    public static function fromOwnership(Collection $ownership): self
    {
        $percentageSplit = self::split($ownership->count());

        return new self([
            'percentOwned' => $ownership->map(fn (Person|Business|Loan $owner) => PercentOwnedType::make([
                'UniqueID' => Str::ulid()->toBase58(),
                'reference' => ModelStore::remember($owner),
                'percent' => $percentageSplit,
            ]))->values()->all(),
        ]);
    }

    protected static function split(int $count): float
    {
        if ($count === 0) {
            return (float) 100;
        }

        return (float) bcdiv('100', (string) $count, 1);
    }
}
