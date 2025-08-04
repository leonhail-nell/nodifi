<?php

declare(strict_types=1);

namespace App\BankStatements\Http\Controllers;

use App\BankStatements\Data\Responses\ClientExperienceData;
use App\Models\Application\BankStatementRequest;
use Illuminate\Support\Arr;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Vinkla\Hashids\Facades\Hashids;

class GetClientExperienceDetailsController
{
    public function __invoke(string $hashId)
    {
        $bankStatementRequest = BankStatementRequest::query()
            ->where(['id' => Arr::first(Hashids::decode($hashId))])
            ->firstOrFail();

        throw_if(
            $bankStatementRequest->is_void,
            new NotFoundHttpException(),
        );

        return ClientExperienceData::fromBankStatementRequest(
            request: $bankStatementRequest,
        );
    }
}
