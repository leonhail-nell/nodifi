<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Controllers;

use App\Calculators\StructuredPayments\Data\Responses\Period;
use App\Calculators\StructuredPayments\Data\Term;
use App\Calculators\StructuredPayments\Enums\PaymentFrequency;
use App\Calculators\StructuredPayments\Requests\GetStructuredPaymentPeriodsRequest;
use App\Http\Controllers\Controller;
use App\Nodifi\Enum\Values\PaymentTerm;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;

class GetStructuredPaymentPeriodsController extends Controller
{
    public function __invoke(
        GetStructuredPaymentPeriodsRequest $request,
    ) {
        return collect(Term::fromPeriods(
            settlementDate: $request->date('estimatedSettlementDate') ?: Date::today(),
            periods: $request->integer('term'),
            frequency: PaymentFrequency::Monthly,
            paymentTerm: PaymentTerm::from($request->string('paymentTerms')),
        )->periods())->map(fn (CarbonInterface $date, int $key) => Period::fromDate($date, $key + 1));
    }
}
