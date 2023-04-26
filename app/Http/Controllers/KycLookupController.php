<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ListKycLookupsRequest;
use App\Http\Requests\ShowKycLookupRequest;
use App\Http\Requests\StoreKycLookupRequest;
use App\Http\Resources\KycLookup as KycLookupResource;
use App\Jobs\CreateSimpleKycApplication;
use App\Models\Application\KycLookup;
use Illuminate\Http\Resources\Json\ResourceCollection;

class KycLookupController extends Controller
{
    public function index(ListKycLookupsRequest $request): ResourceCollection
    {
        return KycLookupResource::collection(
            KycLookup::query()
                ->forUser($request->user(), $request->integer('filter.owner'))
                ->forEntity($request->input('filter.entity'))
                ->forAbn($request->input('filter.abn'))
                ->forAcn($request->input('filter.acn'))
                ->forStatus($request->input('filter.status'))
                ->orderByDesc('created_at')
                ->cursorPaginate(min(($request->input('filter.per_page') ?: 30), 100))
        );
    }

    public function show(ShowKycLookupRequest $request, KycLookup $lookup): KycLookupResource
    {
        return KycLookupResource::make($lookup);
    }

    public function store(StoreKycLookupRequest $request): KycLookupResource
    {
        return KycLookupResource::make(tap($request->user()->kycLookups()->create(
            $request->forModel()
        ), function (KycLookup $kycLookup) {
            CreateSimpleKycApplication::dispatch($kycLookup);
        }));
    }
}
