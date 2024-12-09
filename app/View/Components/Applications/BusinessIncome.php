<?php

declare(strict_types=1);

namespace App\View\Components\Applications;

use App\Models\Application\Business;
use App\Nodifi\Money\Money;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class BusinessIncome extends Component
{
    public function __construct(
        private Business $business,
    ) {}

    public function render(): View|Closure|string
    {
        $income = $this->business->businessIncome();

        return view('components.applications.business-income', [
            'incomeVerification' => $income?->income_verification_method ?: '-',
            'reportingPeriod' => $income?->reporting_period ?: '-',
            'revenue' => Money::make($income?->income_amount)->toDollars(),
            'depreciation' => Money::make($income?->depreciation)->toDollars(),
            'profitBeforeTaxAnnual' => Money::make($income?->profit_before_tax_annual)->toDollars(),
        ]);
    }
}
