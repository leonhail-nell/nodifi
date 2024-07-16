<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Http\Controllers;

use App\ApplicationForms\AssetsAndLiabilities\Data\Responses\AssetFormData;
use App\ApplicationForms\AssetsAndLiabilities\Http\Requests\SaveAssetRequest;
use App\ApplicationForms\Data\Models\UpdateAssetData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response as OpenApiResponse;
use App\OpenApi\Attributes\Tag;
use Illuminate\Http\Response;

class CreateAssetController
{
    #[Operation('Create Asset')]
    #[Tag(ApiGroup::AssetsAndLiabilities->value)]
    #[OpenApiResponse(AssetFormData::class, status: Response::HTTP_CREATED)]
    #[Request(SaveAssetRequest::class)]
    public function __invoke(
        SaveAssetRequest $request,
        Application $application,
    ) {
        $asset = $application->assets()->create();

        $asset->update(
            UpdateAssetData::fromSaveAssetRequest($request)->toArray()
        );

        FinancialObject::from($asset)
            ->attachParties(array_map(fn ($id) => Person::find($id), $request->input('assignedTo', [])));

        return AssetFormData::fromAsset($asset->refresh());
    }
}
