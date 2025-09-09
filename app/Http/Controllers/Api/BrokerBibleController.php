<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\BrokerBible\Lender as LenderResource;
use App\Models\Application\EventLog;
use App\Models\Knowledge\Lender;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class BrokerBibleController
{
    public function __invoke(Request $request)
    {
        abort_if(
            is_null($request->user()),
            Response::HTTP_FORBIDDEN,
            'You do not have permission to access this resource.'
        );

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
