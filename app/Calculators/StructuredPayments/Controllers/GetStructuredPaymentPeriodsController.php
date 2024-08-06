<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Controllers;

use App\Calculators\StructuredPayments\Data\Responses\Period;
use App\Calculators\StructuredPayments\Data\Term;
use App\Calculators\StructuredPayments\Enums\PaymentFrequency;
use App\Calculators\StructuredPayments\Requests\GetStructuredPaymentPeriodsRequest;
use App\Enums\ApiGroup;
use App\Http\Controllers\Controller;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use Carbon\CarbonInterface;

class GetStructuredPaymentPeriodsController extends Controller
{
    #[Operation('Get Structured Payment Periods')]
    #[Tag(ApiGroup::Tools->value)]
    #[Request(GetStructuredPaymentPeriodsRequest::class)]
    #[Response(Period::class, isCollection: true)]
    public function __invoke(
        GetStructuredPaymentPeriodsRequest $request,
    ) {
        return collect(Term::fromPeriods(
            startDate: $request->date('estimatedSettlementDate'),
            periods: $request->integer('term'),
            frequency: PaymentFrequency::Monthly,
            paymentTerm: PaymentTerm::from($request->string('paymentTerms')),
        )->periods())->map(fn (CarbonInterface $date, int $key) => Period::fromDate($date, $key + 1));
    }
}
