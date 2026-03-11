<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\BrokerBible\Lender as LenderResource;
use App\Models\Application\EventLog;
use App\Models\Knowledge\Lender;
use Illuminate\Http\Request;

class BrokerBibleController
{
    public function __invoke(Request $request)
    {
        EventLog::log('knowledge.view', [
            'appendices' => $request->appendix,
            'for' => $request->for,
        ]);

        return LenderResource::collection(
            Lender::active()
                ->filterFor($request->for)
                ->forAppendices($request->appendix)
                ->forLoanType($request->loan_type)
                ->forApplicantType($request->applicant_type)
                ->forClassification($request->classification)
                ->forIndustry($request->industry)
                ->orderBy('name')
                ->get()
        );
    }
}
