<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\ApplicationForms\Data\Models\UpdateAddressData;
use App\ApplicationForms\Data\Models\UpdateSecurityData;
use App\Enablement\Actions\SaveSecurity;
use App\Enablement\Data\Responses\SecurityFormData;
use App\Enablement\Http\Requests\SaveSecurityRequest;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\OpenApi\Attributes;

class CreateSecurityController
{
    #[Attributes\Operation('Create Security')]
    #[Attributes\Tag(ApiGroup::Enablement->value)]
    #[Attributes\Response(SecurityFormData::class)]
    public function __invoke(
        SaveSecurityRequest $request,
        Application $application,
        SaveSecurity $saveSecurity,
    ): ?SecurityFormData {
        $purchase = $saveSecurity(
            application: $application,
            securityData: UpdateSecurityData::fromSaveSecurityRequest($request),
            addressData: UpdateAddressData::fromUpdateAddressRequest($request->merge($request->input('vendorDetails') ?? [])),
        );

        return SecurityFormData::fromPurchase($purchase);
    }
}
