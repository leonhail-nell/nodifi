<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Nodifi\Service;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class NodifiServicesController extends Controller
{
    private const SERVICES_PATH = 'App\Nodifi\Services\\';

    // * Add your class services here
    private const ROUTE_SERVICES = [
        'GreetingService',
        'MappingService',
        'AppConvertService',
        'EquifaxService',
        'InviteApplicantService',
        'SalesforceLeadToLeadService',
        'SalesforceLeadToCaseService',
        'AppCloneService',
        'MakeFileService',
        'CalculateService',
        'SalesforceAccountProvisionService',
        'LenderSubmitService',
        'RegisterUserService',
        'AdoptApplicationService',
        'InitDataService',
        'LixiTransactionService',
        'AssisterSubmitService',
        'ApplicationSummaryService',
        'ApplicationSnapshotService',
        'LenderFlowService',
        'OtherSubmitService',
        'InitPageService',
        'UploadFileService',
        'RetrieveFileService',
        'DeleteFileService',
    ];

    public function run(Request $request, $serviceName): JsonResponse
    {
        Service::$routeName = $serviceName;

        foreach (self::ROUTE_SERVICES as $serviceClass) {
            $serviceClass = self::SERVICES_PATH.$serviceClass;

            if (! class_exists($serviceClass)) {
                throw new Exception("{$serviceClass} does not exist.");
            }

            $data = $request->all();
            $service = new $serviceClass($data, false);

            try {
                if ($service->run()) {
                    return response()->json($service->responseData, $service->responseStatus);
                }
            } catch (ValidationException $e) {
                return response()->json(['errors' => $e->errors()], 422);
            }
        }

        abort(404, "Service {$serviceName} not found. It may not yet be implemented for the route service.");
    }
}
