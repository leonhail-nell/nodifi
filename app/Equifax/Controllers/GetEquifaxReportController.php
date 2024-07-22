<?php

declare(strict_types=1);

namespace App\Equifax\Controllers;

use App\Enums\ApiGroup;
use App\Equifax\Data\EquifaxReportData;
use App\Equifax\Requests\ShowEquifaxReportRequest;
use App\Models\Application\EquifaxReport;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use Illuminate\Http\Response as HttpResponse;

class GetEquifaxReportController
{
    #[Operation('Get Equifax Report')]
    #[Tag(ApiGroup::Equifax->value)]
    #[Response(EquifaxReportData::class, status: HttpResponse::HTTP_CREATED)]
    public function __invoke(
        ShowEquifaxReportRequest $request,
        EquifaxReport $equifax,
    ) {
        return EquifaxReportData::fromModel($equifax);
    }
}
