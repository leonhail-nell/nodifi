<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\ApplicationForms\Data\Models\UpdateSecurityData;
use App\Enablement\Actions\SaveSecurity;
use App\Enablement\Data\Responses\PolicyData;
use App\Enablement\Http\Requests\SavePolicyRequest;
use App\Models\Application\Application;

class CreatePolicyController
{
    public function __invoke(
        SavePolicyRequest $request,
        Application $application,
        SaveSecurity $saveSecurity,
    ): PolicyData {
        $purchase = $saveSecurity(
            application: $application,
            securityData: UpdateSecurityData::fromSavePolicyRequest($request),
        );

        return PolicyData::fromPurchase($purchase);
    }
}
