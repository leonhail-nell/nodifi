<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Controllers\PrimaryBorrower;

use App\ApplicationForms\Enquiry\Data\Responses\CommercialEntityData;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Nodifi\Enum\Kinds\Part as PartKind;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class ChangePrimaryBorrowerController extends Controller
{
    #[Operation('Change Primary Borrower')]
    #[Tag('Application Steps')]
    #[Response(CommercialEntityData::class)]
    public function __invoke(Application $application, Business $business)
    {
        $this->authorize('update', $application);

        $application->primaryBusiness()->parentParts()->where('kind_id', PartKind::applicant())->delete();

        AddApplicationPart::make($application)
            ->add($business)
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        return CommercialEntityData::from($business);
    }
}
