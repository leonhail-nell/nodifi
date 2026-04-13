<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\BrokerBible\Lender as LenderResource;
use App\Models\Application\EventLog;
use App\Models\Knowledge\Lender;
use Illuminate\Http\Request;

class BrokerBibleController
{
    public function __invoke(Request $request, ?string $appendix = null, ?string $for = null)
    {
        EventLog::log('knowledge.view', [
            'appendices' => $appendix,
            'for' => $for,
        ]);

        return LenderResource::collection(
            Lender::active()
                ->filterFor($for)
                ->forAppendices($appendix)
                ->forLoanType($request->input('loan_type'))
                ->forApplicantType($request->input('applicant_type'))
                ->forClassification($request->input('classification'))
                ->forIndustry($request->input('industry'))
                ->orderBy('name')
                ->get()
        );
    }
}
