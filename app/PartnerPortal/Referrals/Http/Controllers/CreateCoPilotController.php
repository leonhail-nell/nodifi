<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Http\Controllers;

use App\Enums\Applications\ProductType;
use App\Nodifi\Enum\ApplicantType;
use App\PartnerPortal\Referrals\Actions\CreateCoPilot;
use App\PartnerPortal\Referrals\Data\Responses\ReferralData;
use App\PartnerPortal\Referrals\Http\Requests\CreateCoPilotRequest;
use RuntimeException;

final readonly class CreateCoPilotController
{
    public function __invoke(
        CreateCoPilotRequest $request,
        CreateCoPilot $createCoPilot,
    ) {
        throw_unless(
            filled($currentUser = $request->user()),
            new RuntimeException('User not found')
        );

        return ReferralData::fromApplication(
            $createCoPilot->__invoke(
                ApplicantType::from($request->validated('applicationType')),
                ProductType::from($request->validated('productType')),
                $currentUser,
            )
        );
    }
}
