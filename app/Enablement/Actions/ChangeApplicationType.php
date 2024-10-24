<?php

declare(strict_types=1);

namespace App\Enablement\Actions;

use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\ApplicantType;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Support\RestructureApplication\RestructureApplication;
use Illuminate\Auth\Access\AuthorizationException;

final readonly class ChangeApplicationType
{
    public function __invoke(
        Application $application,
        ApplicantType $toType,
        LoanType $loanType,
        bool $isForBusinessUse,
        ?Person $primaryPerson,
        ?Person $secondaryPerson,
        ?Part $secondaryPersonRole,
    ): Application {
        throw_if(
            $loanType->isNovatedLease() || $loanType->isPropertyFinance() || $loanType->isUnknown(),
            new AuthorizationException(sprintf('Cannot change application type as loan type `%s` is unsupported.', $loanType->value)),
        );

        if ($toType->isPerson()) {
            $restructure = RestructureApplication::make($application)
                ->individual()
                ->secured($loanType->isAssetFinance())
                ->commercial($isForBusinessUse)
                ->withPrimaryApplicant($primaryPerson ?: Person::create());

            if ($secondaryPersonRole?->isNonBorrowingSpouse()) {
                $restructure->withNonBorrowingSpouse($secondaryPerson ?: Person::create());
            }

            if ($secondaryPersonRole?->isApplicant()) {
                $restructure->withSecondApplicant($secondaryPerson ?: Person::create());
            }

            return $restructure->save();
        }

        if ($toType->isBusiness()) {
            return $restructure = RestructureApplication::make($application)
                ->business()
                ->secured($loanType->isAssetFinance())
                ->save();
        }

        return $application;
    }
}
