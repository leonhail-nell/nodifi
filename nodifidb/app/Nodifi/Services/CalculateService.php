<?php

namespace App\Nodifi\Services;

use App\Http\Helpers\JsonApi\Resources;
use App\Nodifi\CalculationEngine;
use App\Nodifi\Service;
use Exception;

class CalculateService extends Service
{
    protected $name = 'calculate';

    protected function runService()
    {
        // * removed. only allows applications resource
        // $allowedResources = CalculationEngine::getCalculableResources();

        if ($hasErrors = $this->validateData()) return;

        $data = $this->data()['data'];

        $application = Resources::getClass('applications')::find($data['application_id']);

        // if (!in_array($application, $allowedResources)) return;

        try {

            CalculationEngine::calculateValuesInApplication($application);

            $this->responseData = [
                'message'        => 'Application calculation finished.',
                'data' => [
                    'application_id' => $application->id,
                    'calculation_id' => $application->calculation()->first()->id,
                ]
            ];

        } catch (Exception $e) {

            $this->responseStatus = 500;
            $this->responseData = [
                'message'        => 'CalculationEngine error.',
                'data' => [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTrace(),
                ]
            ];
        }
    }

    private function validateData() {

        $data = $this->data();

        if ( is_null($data['data'] ?? null) ) {

            $this->responseStatus = 400;
            $this->responseData = [
                'message' => 'Request body must contain data attribute.'
            ];
        }
        else if ( is_null($data['data']['application_id'] ?? null) ) {

            $this->responseStatus = 400;
            $this->responseData = [
                'message' => 'Request body must contain data.application_id attribute.'
            ];
        }
        else {

            $id = $data['data']['application_id'];
            $application = Resources::getClass('applications')::find($id);

            if ( is_null($application) ) {
                $this->responseStatus = 400;
                $this->responseData = [
                    'message' => "Application does not exist.",
                    'data' => [
                        'id' => $id
                    ]
                ];
            }
        }

        return $this->responseStatus != 200;
    }
}