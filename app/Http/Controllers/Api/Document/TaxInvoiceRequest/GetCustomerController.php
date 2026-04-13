<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Document\TaxInvoiceRequest;

use App\Data\Document\CustomerData;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Nodifi\Enum\ApplicantType;
use Illuminate\Http\Request;

class GetCustomerController extends Controller
{
    public function __invoke(Request $request)
    {
        $application = Application::where('guid', $request->input('applicationGuid'))->firstOrFail();

        $this->authorize('view', $application);

        return match ($application->primaryApplicantType()) {
            ApplicantType::person()->value => CustomerData::fromPerson($application->primaryApplicant()),
            ApplicantType::business()->value => CustomerData::fromBusiness($application->primaryBusiness()),
            default => null
        };
    }
}
