<?php

declare(strict_types=1);

namespace App\Actions\Applications\Templates;

use App\Enums\Applications\ProductType;
use App\Enums\YesNo;
use App\Events\Application\Created;
use App\Models\Application as Models;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Kinds as Kinds;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Services\CalculateService;

abstract class BaseCreateApplication
{
    protected function createEmptyApplication(
        string $groupId,
        string $ownerUserId,
        ?ApplicationType $type = null,
    ): Models\Application {
        return Models\Application::forceCreate([
            'group_id' => $groupId,
            'owner_user_id' => $ownerUserId,
            'type' => $type?->value,
        ]);
    }

    protected function completeApplicationCreation(Models\Application $application, bool $triggerCreated = true): Models\Application
    {
        $this->runCalculation($application);

        if ($triggerCreated) {
            event(new Created($application->refresh()));
        }

        return $application;
    }

    protected function runCalculation(Models\Application $application): void
    {
        CalculateService::$routeName = 'calculate';
        (new CalculateService([
            'data' => [
                'application-id' => $application->id,
            ],
        ], false))->run();
    }

    protected function attachLoan(
        Models\Application $application,
        Kinds\Loan $kind,
        bool $forBusinessPurposes,
        LoanType $loanType,
    ): ?Loan {
        return $application->loan()->save(Loan::make()->forceFill([
            'kind_id' => (string) $kind,
            'finance_for_business_purposes' => YesNo::fromBooleanValue($forBusinessPurposes),
            'loan_type' => (string) $loanType,
        ])) ?: null;
    }

    protected function attachLoanWithProductType(
        Models\Application $application,
        Kinds\Loan $kind,
        ProductType $productType,
    ): ?Loan {
        return $application->loan()->save(Loan::make()->forceFill([
            'kind_id' => (string) $kind,
            'finance_for_business_purposes' => YesNo::fromBooleanValue($productType->isForBusinessPurposes()),
            'product_type' => $productType,
            'loan_type' => $productType->toLoanType()->value,
        ])) ?: null;
    }

    protected function attachPerson(
        Models\Application $application,
        Kinds\Person $person,
    ): ?Models\Person {
        return tap(Models\Person::make([
            'kind_id' => (string) $person,
        ])->application()->associate($application))->save() ?: null;
    }

    protected function attachBusiness(
        Models\Application $application,
        Kinds\Business $kind,
    ): ?Models\Business {
        return tap(Models\Business::make([
            'kind_id' => (string) $kind,
        ])->application()->associate($application))->save() ?: null;
    }
}
