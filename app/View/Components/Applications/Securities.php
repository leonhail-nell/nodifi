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
            'purchases' => $this->application->purchases->sortBy->created_at,
            'hasPurchases' => $this->application->purchases->isNotEmpty(),
            'totalPurchasePrice' => $this->application->purchase_price->toDollars(),
            'totalLoanAmount' => Money::make($this->application->loan?->actual_required_loan_amount)->toDollars(),
        ]);
    }
}
