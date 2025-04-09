<?php

declare(strict_types=1);

namespace App\View\Components\Applications;

use App\Models\Application\Application;
use App\Nodifi\Money\Money;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Securities extends Component
{
    public function __construct(
        private Application $application,
    ) {}

    public function render(): View|Closure|string
    {
        return view('components.applications.securities', [
            'assets' => $assets = $this->application->purchases->sortBy->created_at->values(),
            'hasAssets' => $assets->isNotEmpty(),
            'policies' => $policies = $this->application->policies->sortBy->created_at->values(),
            'hasPolicies' => $policies->isNotEmpty(),
            'showPolicies' => $this->application->loan?->isPolicyProductType() ?: false,
            'totalAssetsPurchasePrice' => $this->application->purchase_price->toDollars(),
            'totalAssetsLoanAmount' => Money::make($assets->sum->required_loan_amount)->toDollars(),
            'totalPoliciesPremium' => Money::make($policies->sum->purchase_price)->toDollars(),
        ]);
    }
}
