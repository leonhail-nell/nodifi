<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\Enums\ApiGroup;
use App\ApplicationForms\RoleTree\Data\Responses\NodeData;
use App\ApplicationForms\RoleTree\Requests\UpdateSpvRequest;
use App\Models\Application\Application;
use App\Models\Application\Part;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use Illuminate\Validation\ValidationException;

class UpdateSpvController
{
    #[Operation('Update SPV')]
    #[Tag(ApiGroup::RoleTree->value)]
    #[Response(NodeData::class)]
    public function __invoke(
        UpdateSpvRequest $request,
        Application $application,
        Part $part,
    ) {
        throw_unless(
            $part->isSpecialPurposeVehicle(),
            ValidationException::withMessages([
                'node' => 'Node is not a special purpose vehicle.',
            ])
        );

        return NodeData::from(
            tap($part)->update([
                'metadata->purpose' => $request->purpose ?: '',
            ])
        );
    }
}
