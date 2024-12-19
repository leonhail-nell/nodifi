<?php

declare(strict_types=1);

namespace App\View\Components\Applications;

use App\Models\Application\Business;
use App\Values\Abn;
use App\Values\Acn;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\HtmlString;
use Illuminate\View\Component;

class BusinessDetails extends Component
{
    public function __construct(
        private Business $business,
        private bool $showIncome,
        private bool $showAssetsAndLiabilities,
    ) {}

    public function render(): View|Closure|string
    {
        return view('components.applications.business-details', [
            'business' => $this->business,
            'showIncome' => $this->showIncome,
            'showAssetsAndLiabilities' => $this->showAssetsAndLiabilities,
            'assets' => $this->business->assets,
            'liabilities' => $this->business->liabilities,

            'title' => $this->business->display_name ?? '-',
            'abn' => filled($this->business->abn_number)
                ? Abn::make($this->business->abn_number)->formatted
                : '-',
            'acn' => filled($this->business->acn_number)
                ? Acn::make($this->business->acn_number)->formatted
                : '-',
            'industry' => $this->business->anzsic_code?->toDescription() ?: '-',
            'address' => $this->business->current_address?->fullAddress() ?: '-',
            'abnRegistrationDate' => $this->business->date_registered_abn?->format('d/m/Y') ?: '-',
            'gstRegistrationDate' => $this->business->date_registered_gst?->format('d/m/Y') ?: '-',
            'website' => $this->business->website ?: '-',
            'notes' => new HtmlString(nl2br($this->business->notes ?? '-')),
        ]);
    }
}
