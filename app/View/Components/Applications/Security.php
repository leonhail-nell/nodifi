<?php

declare(strict_types=1);

namespace App\View\Components\Applications;

use App\Enums\YesNo;
use App\Models\Application\Purchase;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Security extends Component
{
    public function __construct(
        private Purchase $purchase,
        private string $identifier = '',
    ) {}

    public function render(): View|Closure|string
    {
        return view('components.applications.security', [
            'purchase' => $this->purchase,
            'title' => trim($this->identifier.' '.$this->purchase->formatted_description),

            'vendorFound' => YesNo::tryFromNull($this->purchase->vendor_known)?->toBoolean() ?? false,
            'dealershipName' => $this->purchase->vendor_business ?? '-',
            'contactName' => $this->purchase->vendor_name ?? '-',
            'number' => $this->purchase->vendor_phone ?? '-',
            'email' => $this->purchase->vendor_email ?? '-',
            'address' => $this->purchase->address?->fullAddress() ?: '-',

            'vin' => $this->purchase->vin ?? '-',
            'hin' => $this->purchase->hin ?? '-',
            'serialNumber' => $this->purchase->serial_number ?? '-',
            'engineNumber' => $this->purchase->engine_number ?? '-',
            'registrationNumber' => $this->purchase->registration_number ?? '-',
            'registrationState' => $this->purchase->registration_state ?? '-',
            'buildDate' => $this->purchase->build_date?->format('m/Y') ?? '-',
            'complianceDate' => $this->purchase->compliance_date?->format('m/Y') ?? '-',
            'colour' => $this->purchase->colour ?? '-',
            'bodyType' => $this->purchase->body_type ?? '-',
            'transmission' => $this->purchase->transmission ?? '-',
            'odometer' => number_format($this->purchase->odometer ?? 0),
            'hours' => number_format($this->purchase->hours ?? 0),
            'fuelType' => $this->purchase->fuel_type ?? '-',
            'nvic' => $this->purchase->nvic ?? '-',
        ]);
    }
}
