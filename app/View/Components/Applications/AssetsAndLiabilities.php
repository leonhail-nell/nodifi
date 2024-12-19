<?php

declare(strict_types=1);

namespace App\View\Components\Applications;

use App\Models\Application\Liability;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;

class AssetsAndLiabilities extends Component
{
    public function __construct(
        private Collection $assets,
        private Collection $liabilities,
        private bool $displayOwners = false,
    ) {}

    public function render(): View|Closure|string
    {
        $assets = $this
            ->assets
            ->map(FinancialObject::from(...));

        $liabilities = $this
            ->liabilities
            ->filter(fn (Liability $liability) => $liability->assets->isEmpty())
            ->map(FinancialObject::from(...));

        $assetsAndLiabilities = $assets->concat($liabilities);

        return view('components.applications.assets-and-liabilities', [
            'displayOwners' => $this->displayOwners,

            'assets' => $this->assets,
            'liabilities' => $this->liabilities
                ->filter(fn ($liability) => $liability->assets->isEmpty())
                ->values(),
            'totalAssetValue' => Money::make($assetsAndLiabilities->sum(fn (FinancialObject $fo) => $fo->asset?->asset_value ?: 0))->toDollars(),
            'totalBorrowed' => Money::make($assetsAndLiabilities->sum(fn (FinancialObject $fo) => $fo->liabilities->sum(fn (Liability $l) => $l->amount_borrowed->toFloat())))->toDollars(),
            'totalOwing' => Money::make($assetsAndLiabilities->sum(fn (FinancialObject $fo) => $fo->liabilities->sum->amount_owing ?: 0))->toDollars(),
            'totalMonthlyExpense' => Money::make(0)->add(...$assetsAndLiabilities->flatMap(fn (FinancialObject $fo) => $fo->expenses->pluck('monthly_amount')))->toDollars(),
        ]);
    }
}
