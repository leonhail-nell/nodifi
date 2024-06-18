<?php

declare(strict_types=1);

namespace App\Nodifi\Support\FinancialObjects;

use App\Models\Application\Asset;
use App\Models\Application\Expense;
use App\Nodifi\Concerns\Makeable;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\Frequency;

/**
 * @method static self make(\App\Models\Application\Asset $asset)
 */
final class AssetOwnership
{
    use Makeable;

    public function __construct(
        private Asset $asset,
    ) {
    }

    public function isOwnedOutright(): bool
    {
        return filled($this
            ->asset
            ->expenses
            ->first(fn ($expense) => $expense->kind_id === (string) Kinds\Expense::ownOutright())
        );
    }

    public function setOwnedOutright(bool $ownedOutright = true): self
    {
        return $ownedOutright ? $this->addOwnedOutright() : $this->removeOwnedOutright();
    }

    private function addOwnedOutright(): self
    {
        $this->removeOwnedOutright();

        $this->asset->expenses()->save(Expense::make([
            'kind_id' => (string) Kinds\Expense::ownOutright(),
            'payment_amount' => 0,
            'payment_frequency' => (string) Frequency::monthly(),
        ]));

        return $this;
    }

    private function removeOwnedOutright(): self
    {
        $this->asset->expenses()->sync([]);

        return $this;
    }
}
