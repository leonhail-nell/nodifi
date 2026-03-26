<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Document\BrokerageAndOriginationInvoice;

use App\Actions\Documents\SuggestTarget;
use App\Enums\Documents\BrokerageAndOriginationInvoiceType;
use App\Enums\LenderSlug;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Document\BrokerageAndOriginationInvoice\SuggestedTargetRequest;
use App\Models\Application\Application;

class SuggestedTargetController extends Controller
{
    public function __invoke(SuggestedTargetRequest $request, SuggestTarget $suggestTarget)
    {
        $application = Application::where('guid', $request->applicationGuid)->firstOrFail();

        $this->authorize('view', $application);

        return collect($request->invoiceType)
            ->map(fn ($invoiceType) => $suggestTarget(
                BrokerageAndOriginationInvoiceType::from($invoiceType),
                LenderSlug::from($request->lenderSlug),
                $application
            )->value)
            ->pipe(fn ($targets) => [
                'target' => $targets->contains('Lender') ? 'Lender' : $targets->first(),
            ]);
    }
}
