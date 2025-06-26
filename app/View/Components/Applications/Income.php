<?php

declare(strict_types=1);

namespace App\View\Components\Applications;

use App\Concerns\FormatsIntervals;
use App\Models\Application;
use App\Nodifi\Money\Money;
use App\Values\AustralianPhoneNumber;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Income extends Component
{
    use FormatsIntervals;

    public function __construct(
        private Application\Income $income,
    ) {}

    public function render(): View|Closure|string
    {
        return view('components.applications.income', [
            'income' => $this->income,
            'kind' => $this->income->income_kind,
            'isCurrent' => $this->income->isCurrent() || $this->income->isSecondary(),
            'isPrevious' => $this->income->isPrevious(),
            'isBusiness' => $this->income->businesses->isNotEmpty(),
            'title' => $this->income->kind?->name ?: 'Unknown Income',
            'startDate' => $this->income->start_date?->format('d/m/Y') ?: '-',
            'endDate' => $this->income->end_date?->format('d/m/Y') ?: '-',
            'duration' => $this->toYearsMonths($this->income->duration),
            'amount' => Money::make($this->income->income_amount)->toDollars(),
            'period' => $this->income->income_frequency,
            'netMonthlyAmount' => $this->income->monthly_amount->toDollars(),
            'address' => $this->income->address?->fullAddress() ?: '-',
            'contactPersonLandline' => AustralianPhoneNumber::make($this->income->employment_contact_phone ?: '')
                ->formatted() ?: '-',
            'contactPersonDirectMobile' => AustralianPhoneNumber::make($this->income->contact_person_direct_mobile ?: '')
                ->formatted() ?: '-',
            'grossAnnualIncome' => Money::make($this->income->gross_annual_income)->toDollars(),
            'overtimePay' => Money::make($this->income->overtime_pay_monthly_net)->toDollars(),
            'bonus' => Money::make($this->income->bonus_monthly_net)->toDollars(),
            'commission' => Money::make($this->income->commission_monthly_net)->toDollars(),
            'workAllowance' => Money::make($this->income->work_allowance_net_monthly)->toDollars(),
            'gstRegistered' => sprintf(
                '%s - %s',
                $this->income->self_employed_gst_registered ?: 'Unknown',
                $this->income->self_employed_date_registered_gst?->format('d/m/Y') ?: 'No Date',
            ),
        ]);
    }
}
