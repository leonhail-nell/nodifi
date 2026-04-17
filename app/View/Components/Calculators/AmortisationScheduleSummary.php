<?php

declare(strict_types=1);

namespace App\View\Components\Calculators;

use App\Calculators\StructuredPayments\AmortisationCalculator;
use App\Enums\Applications\ProductType;
use App\Models\Application\Application;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Kinds\Purchase as PurchaseKind;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;

class AmortisationScheduleSummary extends Component
{
    public function __construct(
        private Application $application,
        private AmortisationCalculator $calculator,
    ) {}

    public function render(): View|Closure|string
    {
        $loan = $this->application->loan;
        $input = $this->calculator->input;

        return view('components.calculators.amortisation-schedule-summary', [
            'reference' => filled($externalReference = $this->application->source_external_reference)
                ? preg_replace('/[^0-9]+/', '', Str::of($externalReference)->after(' ')->toString())
                : '-',
            'product' => $input->type->toLabel(),
            'amountFinanced' => $input->financedAmountExBrokerage->toDollars(),
            'showBalloon' => ! in_array($input->type, [
                ProductType::InsurancePremiumFunding,
                ProductType::InvestmentCommercialProperty,
            ]),
            'balloon' => $input->balloonAmount->toDollars(),
            'clientName' => $this->application->name ?? '-',
            'clientAddress' => $this->getApplicationAddress(),
            'lenderName' => $loan?->actualLender?->business_name ?: 'No Lender Provided',
            'lenderAddress' => $loan?->actualLender?->address?->fullAddress() ?: '',
            'securities' => $this->getSecurities(),
        ]);
    }

    private function getApplicationAddress(): string
    {
        $primaryApplicant = $this->application->primaryApplicant() ?: $this->application->primaryBusiness();

        return $primaryApplicant?->current_address?->fullAddress() ?: '';
    }

    /**
     * @return array<string>
     */
    private function getSecurities(): array
    {
        return $this->application
            ->purchases
            ->map(fn (Purchase $purchase) => $this->getFormattedPurchaseDescription($purchase))
            ->all() ?: [];
    }

    private function getFormattedPurchaseDescription(Purchase $purchase): string
    {
        $identifier = match (true) {
            filled($purchase->vin) => 'VIN '.$purchase->vin,
            filled($purchase->hin) => 'HIN '.$purchase->hin,
            filled($purchase->serial_number) => 'Serial '.$purchase->serial_number,
            filled($purchase->engine_number) => 'Engine Number '.$purchase->engine_number,
            default => null,
        };

        $reportDescription = Str::of(collect([
            $purchase->condition,
            $purchase->year_of_manufacture,
            $purchase->make,
            $purchase->model,
        ])->implode(' '))
            ->trim()
            ->squish()
            ->toString();

        return match (true) {
            filled($identifier) && filled($reportDescription) => $reportDescription.' ('.$identifier.')',
            filled($reportDescription) => $reportDescription,
            default => PurchaseKind::tryFromNull($purchase->kind_id)?->label ?: '',
        };
    }
}
