<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Http\Controllers;

use App\Enums\Applications\ProductType;
use App\Nodifi\Enum\ApplicantType;
use App\PartnerPortal\Referrals\Actions\CreateCoPilot;
use App\PartnerPortal\Referrals\Data\Responses\ReferralData;
use App\PartnerPortal\Referrals\Http\Requests\CreateCoPilotRequest;

final readonly class CreateCoPilotController
{
    public function __invoke(
        CreateCoPilotRequest $request,
        CreateCoPilot $createCoPilot,
    ) {
        return ReferralData::fromApplication(
            $createCoPilot->__invoke(
                ApplicantType::from($request->validated('applicantType')),
                ProductType::from($request->validated('productType')),
                $request->authenticatedUser(),
                $request->input('firstName'),
                $request->input('lastName'),
                $request->input('legalEntityName'),
            )
        );
    }
}
