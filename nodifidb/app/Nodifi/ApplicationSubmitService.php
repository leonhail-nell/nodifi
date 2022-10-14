<?php

namespace App\Nodifi;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Application;
use App\Nodifi\Lenders\Credentials\Credentials;

abstract class ApplicationSubmitService extends Service
{
    public ?Application $application;

    public ?Credentials $credentials;

    abstract protected function qualify();

    abstract protected function submit();

    protected function runService()
    {
        $this->validate();

        $this->setApplication();

        abort_unless(
            $this->application->accessible('update'),
            403,
            'Forbidden Access. You cannot submit this application. You do not own nor have access to this application.'
        );

        $this->qualify();

        $this->submit();
    }

    abstract protected function validate(): self;

    private function setApplication(): void
    {
        $this->application = Resources::getModel('applications')
             ->with([
                 'assisterSubmissions',
                 'leads',
                 'loan' => fn ($query) => $query->with([
                     'selectedLenderQuoteAlgorithm.lenderSubmissionConnectorType',
                     'selectedLenderQuoteAlgorithm.lender',
                     'actualLenderQuoteAlgorithm.lenderSubmissionConnectorType',
                     'actualLenderQuoteAlgorithm.lender',
                 ]),
                 'owner.ownedConnectors.type',
             ])
             ->guid($this->data('data.application'));
    }
}
