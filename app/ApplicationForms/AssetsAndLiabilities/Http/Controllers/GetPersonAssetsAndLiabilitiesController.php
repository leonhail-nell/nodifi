<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Http\Controllers;

use App\ApplicationForms\AssetsAndLiabilities\Data\Responses\IndexApplicantData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetPersonAssetsAndLiabilitiesController
{
    #[Operation('Get Person Assets and Liabilities')]
    #[Tag(ApiGroup::ApplicationFormsAssetsAndLiabilities->value)]
    #[Response(IndexApplicantData::class)]
    public function __invoke(
        Application $application,
        Person $person,
    ) {
        return IndexApplicantData::fromPerson($person);
    }
}
