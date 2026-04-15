<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ShowSimpleKycPdfReportRequest;
use App\Models\Application\KycLookup;
use App\Nodifi\Enum\Kyc\SimpleKyc\ReportType;
use App\Nodifi\SimpleKyc\Verify\Contracts\Client;
use App\Nodifi\SimpleKyc\Verify\Resources\GetReportResponse;
use App\Nodifi\SimpleKyc\Verify\Resources\Report;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class SimpleKycPdfReport
{
    use AuthorizesRequests;

    public function __construct(
        private Client $client,
    ) {}

    public function __invoke(ShowSimpleKycPdfReportRequest $request, KycLookup $lookup)
    {
        return response()->make(base64_decode($this->report($lookup)->file), headers: [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename={$this->filename($lookup)}",
        ]);
    }

    private function report(KycLookup $lookup): GetReportResponse
    {
        /** @var Report|null */
        $report = collect(
            $this->client->getAllReports($lookup->external_reference)->data
        )->first->isMainReport();

        abort_if(is_null($report), 404, new NotFoundHttpException());

        return $this->client->getReport($lookup->external_reference, $report->hash, ReportType::Base64);
    }

    private function filename(KycLookup $lookup): string
    {
        return vsprintf('KYC-%s-%s.pdf', [
            $lookup->guid,
            Str::of($lookup->entity)->lower()->kebab()->toString(),
        ]);
    }
}
