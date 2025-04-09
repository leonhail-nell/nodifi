<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\ApplicationForms\Data\Models\UpdateSecurityData;
use App\Enablement\Actions\SaveSecurity;
use App\Enablement\Data\Responses\PolicyData;
use App\Enablement\Http\Requests\SavePolicyRequest;
use App\Models\Application\Application;
use App\Models\Application\Purchase;

class UpdatePolicyController
{
    public function __invoke(
        SavePolicyRequest $request,
        Application $application,
        Purchase $policy,
        SaveSecurity $saveSecurity,
    ): PolicyData {
        $updatedPolicy = $saveSecurity(
            application: $application,
            securityData: UpdateSecurityData::fromSavePolicyRequest($request),
            purchase: $policy,
        );

        return PolicyData::fromPurchase($updatedPolicy);
    }
}
