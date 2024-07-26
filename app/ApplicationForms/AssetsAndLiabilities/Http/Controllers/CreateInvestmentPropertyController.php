<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Http\Controllers;

use App\ApplicationForms\AssetsAndLiabilities\Actions\SaveInvestmentProperty;
use App\ApplicationForms\AssetsAndLiabilities\Data\LiabilityWithData;
use App\ApplicationForms\AssetsAndLiabilities\Data\Responses\InvestmentPropertyFormData;
use App\ApplicationForms\AssetsAndLiabilities\Http\Requests\SaveInvestmentPropertyRequest;
use App\ApplicationForms\Data\Models\UpdateAddressData;
use App\ApplicationForms\Data\Models\UpdateAssetData;
use App\ApplicationForms\Data\Models\UpdateIncomeData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response as OpenApiResponse;
use App\OpenApi\Attributes\Tag;
use Illuminate\Http\Response;

class CreateInvestmentPropertyController
{
    #[Operation('Create Investment Property')]
    #[Tag(ApiGroup::ApplicationFormsAssetsAndLiabilities->value)]
    #[Request(SaveInvestmentPropertyRequest::class)]
    #[OpenApiResponse(InvestmentPropertyFormData::class, status: Response::HTTP_CREATED)]
    public function __invoke(
        SaveInvestmentPropertyRequest $request,
        Application $application,
        SaveInvestmentProperty $saveProperty,
    ) {
        return InvestmentPropertyFormData::fromAsset($saveProperty(
            application: $application,
            assetData: UpdateAssetData::fromSavePropertyRequest($request),
            incomeData: $request->filled('income')
                ? UpdateIncomeData::fromSaveInvestmentPropertyRequest($request)
                : null,
            addressData: UpdateAddressData::fromUpdateAddressRequest($request),
            liabilityData: LiabilityWithData::fromSavePropertyRequest($request),
            people: Person::find($request->input('assignedTo')),
        ));
    }
}
