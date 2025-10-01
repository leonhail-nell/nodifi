<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Http\Controllers;

use App\Enablement\DirectIntegrations\Contracts\LenderSpecifics;
use App\Models\Application\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UpdateLenderSpecificDataController
{
    public function __invoke(
        Request $request,
        Application $application,
        LenderSpecifics $lenderSpecifics,
    ) {
        Validator::validate(
            data: $request->all(),
            rules: $lenderSpecifics->rules()
        );

        $lenderSpecifics->save(
            request: $request,
            application: $application,
        );

        return response()->noContent();
    }
}
