<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\RoleTree\Data\Responses\NodeData;
use App\ApplicationForms\RoleTree\Requests\UpdateSpvRequest as UpdateGuarantorRequest;
use App\Models\Application\Application;
use App\Models\Application\Part;
use Illuminate\Validation\ValidationException;

class UpdateGuarantorController
{
    public function __invoke(
        UpdateGuarantorRequest $request,
        Application $application,
        Part $part,
    ) {
        throw_unless(
            $part->isGuarantor(),
            ValidationException::withMessages([
                'node' => 'Node is not a guarantor.',
            ])
        );

        return NodeData::from(
            tap($part)->update([
                'metadata->purpose' => $request->purpose ?: '',
            ])
        );
    }
}
