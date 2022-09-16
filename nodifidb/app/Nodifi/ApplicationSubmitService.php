<?php

namespace App\Nodifi;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Application;
use App\Models\Application\Assister;
use App\Models\Application\LenderQuoteAlgorithm;
use App\Models\Flex\Flow;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\Nodifi\Lenders\Credentials\Credentials;
use App\Nodifi\Lenders\Credentials\Exceptions\CredentialsException;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator as ValidationValidator;

abstract class ApplicationSubmitService extends Service
{
    public ?Application $application;

    public ?Credentials $credentials;

    abstract protected function qualify();

    abstract protected function submit();

    protected function runService()
    {
        $this->setTarget();

        $this->validate();

        abort_unless(
            $this->application->accessible('update'),
            403,
            'Forbidden Access. You cannot submit this application. You do not own nor have access to this application.'
        );

        $this->qualify();

        $this->submit();
    }

    protected function validate()
    {
        Validator::make($this->data('data'), [
            'application' => [
                'required',
                Rule::exists(Application::class, 'guid'),
            ],
            'target' => [
                'required',
                'rule' => Rule::in(ApplicationTarget::toValues()),
            ],
            'assister' => [
                'required_if:target,'.ApplicationTarget::assister()->value,
                Rule::exists(Assister::class, 'slug'),
            ],
            'flow' => [
                'required_if:target,'.ApplicationTarget::assister()->value,
                Rule::exists(Flow::class, 'slug'),
            ],
            'lender' => [
                'required_if:target,'.ApplicationTarget::lender()->value,
                Rule::exists(LenderQuoteAlgorithm::class, 'slug'),
            ],
        ])->after(function (ValidationValidator $validator) {
            if ($validator->errors()->isEmpty()) {
                $this->setApplication();

                $this->validateLenderCredentials($validator);
            }
        })->validate();

        return $this;
    }

    private function setTarget()
    {
        return data_set($this->data, 'data.target', ucfirst(current(explode('-', $this->name))));
    }

    private function setApplication(): void
    {
        $this->application = Resources::getModel('applications')
             ->with([
                 'assisterSubmissions',
                 'leads',
                 'loan.selectedLenderQuoteAlgorithm.lenderSubmissionConnectorType',
                 'owner.ownedConnectors.type',
             ])
             ->guid($this->data('data.application'));
    }

    private function validateLenderCredentials(ValidationValidator $validator): void
    {
        try {
            $this->credentials = Credentials::forApplication($this->application);
        } catch (CredentialsException $e) {
            $validator->errors()->add('application', $e->getMessage());
        }
    }
}
