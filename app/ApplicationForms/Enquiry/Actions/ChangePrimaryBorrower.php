<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Actions;

use App\Enums\Applications\ApplicationFormType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\Nodifi\Support\PartTree\PartTree;
use RuntimeException;

final readonly class ChangePrimaryBorrower
{
    public function __invoke(
        Application $application,
        Business|Person $newPrimaryBorrower,
    ): Business|Person {
        throw_if(
            $newPrimaryBorrower instanceof Person && $application->application_form_type !== ApplicationFormType::Commercial,
            new RuntimeException('Individual primary borrowers are only supported on a commercial applications.')
        );

        throw_if(
            $newPrimaryBorrower instanceof Person && $newPrimaryBorrower->parentParts->filter->isSpecialPurposeVehicle()->isEmpty(),
            new RuntimeException('Individual borrowers must be a SPV to be assigned as primary borrower.')
        );

        $application
            ->primaryBusiness()
            ?->parentParts()
            ->where('kind_id', Kinds\Part::applicant())
            ->delete();

        $application
            ->primaryApplicant()
            ?->parentParts()
            ->where('kind_id', Kinds\Part::applicant())
            ->delete();

        $this
            ->removeEntityAsSpv($application, $newPrimaryBorrower)
            ->addEntityAsPrimaryBorrower($application, $newPrimaryBorrower);

        return $newPrimaryBorrower->refresh();
    }

    private function removeEntityAsSpv(Application $application, Business|Person $primaryBorrower): self
    {
        $partTree = PartTree::make($application);

        $primaryBorrower
            ->parentParts
            ->filter->isSpecialPurposeVehicle()
            ->each(fn ($part) => $partTree->remove($part));

        return $this;
    }

    private function addEntityAsPrimaryBorrower(Application $application, Business|Person $primaryBorrower): self
    {
        AddApplicationPart::make($application)
            ->add($primaryBorrower)
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        return $this;
    }
}
