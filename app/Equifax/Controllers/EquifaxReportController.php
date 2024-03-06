<?php

declare(strict_types=1);

namespace App\Equifax\Controllers;

use App\Equifax\Data\EquifaxReport;
use App\Equifax\Requests\StoreEquifaxReportRequest;
use App\Models\Application as Models;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Facades\Auth;

class EquifaxReportController
{
    #[Operation('List Equifax Report')]
    #[Tag('Equifax Report')]
    #[Response(EquifaxReport::class, isCollection: true)]
    public function index()
    {
        return EquifaxReport::collection(
            Models\EquifaxReport::where([
                'user_id' => Auth::user()->id,
                'group_id' => Auth::user()->equifaxEnabledGroup(),
            ])->get());
    }

    #[Operation('Create Equifax Report')]
    #[Tag('Equifax Report')]
    #[Request(StoreEquifaxReportRequest::class)]
    #[Response(EquifaxReport::class, status: HttpResponse::HTTP_CREATED)]
    public function store(StoreEquifaxReportRequest $request)
    {
        return EquifaxReport::fromModel(
            $request->user()->equifaxReports()->create(
                array_merge($request->validated(),
                    ['group_id' => $request->user()->equifaxEnabledGroup()])
            )
        );
    }
}
