<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ShowSimpleKycTreeReportRequest;
use App\Models\Application\KycLookup;
use App\Nodifi\SimpleKyc\Verify\Contracts\Client;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class SimpleKycTreeReport
{
    use AuthorizesRequests;

    public function __construct(
        private Client $client,
    ) {
    }

    public function __invoke(ShowSimpleKycTreeReportRequest $request, KycLookup $lookup)
    {
        return response()->redirectTo($this->report($lookup));
    }

    private function report(KycLookup $lookup): string
    {
        $url = $this->client->getApplicationData($lookup->external_reference)?->data?->weblinks?->tree;

        abort_if(filter_var($url, FILTER_VALIDATE_URL) === false, 404, new NotFoundHttpException);

        return $url;
    }
}
