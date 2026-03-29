<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\ApplicationForms\Data\Models\UpdateAddressData;
use App\ApplicationForms\Data\Models\UpdateSecurityData;
use App\Enablement\Actions\SaveSecurity;
use App\Enablement\Data\Responses\SecurityFormData;
use App\Enablement\Http\Requests\SaveSecurityRequest;
use App\Models\Application\Application;
use App\Models\Application\Purchase;

class UpdateSecurityController
{
    public function __invoke(
        SaveSecurityRequest $request,
        Application $application,
        Purchase $purchase,
        SaveSecurity $saveSecurity,
    ): ?SecurityFormData {
        $updatedPurchase = $saveSecurity(
            application: $application,
            securityData: UpdateSecurityData::fromSaveSecurityRequest($request),
            addressData: UpdateAddressData::fromUpdateAddressRequest($request->merge($request->input('vendorDetails') ?? [])),
            purchase: $purchase,
            propertyAddressData: UpdateAddressData::fromPropertyAddressRequest($request),
        );

        return SecurityFormData::fromPurchase($updatedPurchase);
    }
}
