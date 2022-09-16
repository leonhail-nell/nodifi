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

        if (! $this->hasLenderCredentials()) {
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
            $this->setApplication();

            if (! optional($this->application->target)->isLender() ?? false) {
                $validator->errors()->add(
                    'application',
                    vsprintf('Application target %sis not supported by this service.', [
                        $this->application->target ? "`{$this->application->target}` " : null,
                    ])
                );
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
}
