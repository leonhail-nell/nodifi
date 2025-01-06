<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Application;

use App\Actions\Salesforce as Actions;
use App\Data\Applications\ApplicationData;
use App\Http\Requests\Api\CreateSalesforceApplicationRequest;
use App\Models\Application as Models;
use App\Nodifi\CalculationEngine;
use App\Nodifi\Enum\Values;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Str;
use RuntimeException;

class CreateSalesforceApplicationController
{
    use AuthorizesRequests;

    protected array $addresses;

    protected Models\Application $application;

    protected Values\ApplicationType $applicationType;

    public function __construct(
        protected CreateSalesforceApplicationRequest $request,
        private Actions\CreateConsumerIndividualApplication $createConsumerIndividualApplication,
        private Actions\CreateConsumerJointApplication $createConsumerJointApplication,
        private Actions\CreateConsumerIndividualNonBorrowingSpouseApplication $createConsumerIndividualNonBorrowingSpouseApplication,
        private Actions\CreateCommercialCompanyApplication $createCommercialCompanyApplication,
        private Actions\CreateCommercialPartnershipApplication $createCommercialPartnershipApplication,
        private Actions\CreateCommercialTrustIndividualTrusteeApplication $createCommercialTrustIndividualTrusteeApplication,
        private Actions\CreateCommercialTrustCompanyTrusteeApplication $createCommercialTrustCompanyTrusteeApplication,
        private Actions\CreateCommercialSoleTraderApplication $createCommercialSoleTraderApplication,
        private Actions\CreateCommercialLendingApplication $createCommercialLendingApplication,
        private Actions\CreateCommercialPaygChattelMortgageApplication $createCommercialPAYGChattelMortgageApplication,
    ) {
        $this->applicationType = Values\ApplicationType::from($this->request->input('applicationType'));
    }

    public function __invoke(): ApplicationData
    {
        $this->createApplication();

        $this->calculate();

        return ApplicationData::fromApplication($this->application->refresh());
    }

    private function calculate(): void
    {
        CalculationEngine::calculateValuesInApplication($this->application);
    }

    private function createApplication(): void
    {
        $action = sprintf(
            'create%sApplication',
            Str::of((string) $this->applicationType->value)->replaceMatches('/[^a-z]/i', '')->toString()
        );

        throw_unless(
            property_exists($this, $action),
            new RuntimeException(sprintf('Unhandled application type `%s`.', $this->applicationType->value))
        );

        $this->application = $this->{$action}->__invoke($this->request);
    }
}
