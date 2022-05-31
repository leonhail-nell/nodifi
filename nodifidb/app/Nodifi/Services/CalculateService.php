<?php

namespace App\Nodifi\Services;

use App\Events\Calculation\Calculate;
use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Application;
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

        if ($hasErrors = $this->validateData()) {
            return;
        }

        $data = $this->data('data');

        // In instances where the CalculateService is called internally and to avoid
        // extraneous database queries, allow passing of the Application instance.
        $application = $data['application-id'] instanceof Application
            ? $data['application-id']
            : Resources::getClass('applications')::find($data['application-id']);

        // if (!in_array($application, $allowedResources)) return;

        try {
            CalculationEngine::calculateValuesInApplication($application);

            $this->responseData = [
                'message'        => 'Application calculation finished.',
                'data' => [
                    'application-id' => $application->id,
                    'calculation-id' => $application->calculation()->first()->id,
                ],
            ];

            event(new Calculate($application->calculation()->first(), $application));
        } catch (Exception $e) {
            $this->responseStatus = 500;
            $this->responseData = [
                'message'        => 'CalculationEngine error.',
                'data' => [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTrace(),
                ],
            ];
        }
    }

    private function validateData()
    {
        $data = $this->data();

        if (is_null($data['data'] ?? null)) {
            $this->responseStatus = 400;
            $this->responseData = [
                'message' => 'Request body must contain data attribute.',
            ];
        } elseif (is_null($data['data']['application-id'] ?? null)) {
            $this->responseStatus = 400;
            $this->responseData = [
                'message' => 'Request body must contain data.application-id attribute.',
            ];
        } else {
            $id = $data['data']['application-id'];
            $application = Resources::getClass('applications')::find($id);

            if (is_null($application)) {
                $this->responseStatus = 400;
                $this->responseData = [
                    'message' => 'Application does not exist.',
                    'data' => [
                        'id' => $id,
                    ],
                ];
            }
        }

        return $this->responseStatus != 200;
    }
}
