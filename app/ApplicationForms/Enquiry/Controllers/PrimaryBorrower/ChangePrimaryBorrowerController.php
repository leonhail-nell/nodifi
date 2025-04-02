<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Controllers\PrimaryBorrower;

use App\ApplicationForms\Data\Responses\BusinessData;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Nodifi\Enum\Kinds\Part as PartKind;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\Nodifi\Support\PartTree\PartTree;

class ChangePrimaryBorrowerController extends Controller
{
    public function __invoke(Application $application, Business $business)
    {
        $application
            ->primaryBusiness()
            ?->parentParts()
            ->where('kind_id', PartKind::applicant())
            ->delete();

        $this
            ->removeBusinessAsSpv($application, $business)
            ->addBusinessAsPrimaryBorrower($application, $business);

        return BusinessData::from($business);
    }

    private function removeBusinessAsSpv(Application $application, Business $business): self
    {
        $partTree = PartTree::make($application);

        $business
            ->parentParts
            ->filter->isSpecialPurposeVehicle()
            ->each(fn ($part) => $partTree->remove($part));

        return $this;
    }

    private function addBusinessAsPrimaryBorrower(Application $application, Business $business): self
    {
        AddApplicationPart::make($application)
            ->add($business)
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        return $this;
    }
}
