<?php

namespace App\Nodifi\Services;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Application;
use App\Nodifi\Lenders\Credentials\Credentials;
use App\Nodifi\Lenders\Credentials\Exceptions\CredentialsException;
use App\Nodifi\Service;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator as ValidationValidator;
use App\Nodifi\Enum\Values\ApplicationType;

class LenderFlowService extends Service
{
    protected $name = 'lender-flow';

    protected Application $application;

    protected $dispatchEvent = true;

    protected function runService()
    {
      
        $this->validate();
        
        abort_unless(
            $this->application->accessible('read'),
            403,
            'Forbidden Access. You cannot submit this application. You do not own nor have access to this application.'
        );


        if (! $this->hasLenderCredentials() ||  $this->isRestrictedApplicationType()) {
            return;
        }

        $this->responseData = [
            'flow' => $this->application->loan->selectedLenderQuoteAlgorithm->lenderSubmissionConnectorType->lender_submission_flow_slug,
        ];
    }

    private function validate()
    {
        Validator::make($this->data(), [
            'application' => [
                'required',
                Rule::exists('applications', 'guid'),
            ],
        ])->after(function (ValidationValidator $validator) {
            if ($validator->errors()->isEmpty()) {
                $this->setApplication();
            }
        })->validate();
    }

    private function hasLenderCredentials(): bool
    {
        try {
            Credentials::forApplication($this->application);

            return true;
        } catch (CredentialsException $e) {
            $this->responseStatus = Response::HTTP_UNPROCESSABLE_ENTITY;
            $this->responseData = [
                'message' => $e->getMessage(),
            ];

            return false;
        }
    }

    private function setApplication(): void
    {
        $this->application = Resources::getModel('applications')
            ->with([
                'loan.selectedLenderQuoteAlgorithm.lenderSubmissionConnectorType',
                'owner.ownedConnectors.type',
            ])
            ->firstWhere('guid', $this->data('application'));
    }

    private function isRestrictedApplicationType() : bool 
    {   

        $isAllowedApplicationType = in_array($this->application->calculation->application_type , [
            ApplicationType::consumerIndividual()->value,
            ApplicationType::consumerIndividualNonBorrowingSpouse()->value,  
        ]);

        if ($isAllowedApplicationType && in_array($this->application->loan->selected_lender_quote_algorithm_slug, ['nod-asset-plenti','api-personal-plenti'])) return false;


        $this->responseStatus = Response::HTTP_UNPROCESSABLE_ENTITY;
        $this->responseData = [
            'message' => "The selected lender quote algorithm is not associated with a connector type. Using application type '" . $this->application->calculation->application_type . "'.",

        ];
        
        return true;
    }
}
