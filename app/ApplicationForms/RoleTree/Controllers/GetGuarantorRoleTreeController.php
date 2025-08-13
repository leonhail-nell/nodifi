<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\RoleTree\Data\Responses\RoleTreeData;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use Illuminate\Validation\ValidationException;

class GetGuarantorRoleTreeController extends Controller
{
    public function __invoke(Application $application)
    {
        throw_if(
            $application->isNotCommercialIndividual(),
            ValidationException::withMessages([
                'application-type' => 'Application type is invalid.',
            ])
        );

        return RoleTreeData::fromApplicationForCommercialIndividual($application);
    }
}
