<?php

declare(strict_types=1);

namespace App\BankStatements\Http\Controllers;

use App\BankStatements\Actions\StoreBankStatementsFiles;
use App\BankStatements\Http\Requests\BankStatementsCallbackRequest;
use App\BankStatements\Notifications\BankStatementsReceived;
use App\Models\Application\BankStatementCallback;
use App\Models\Application\BankStatementRequest;
use Illuminate\Support\Facades\Log;

class BankStatementsCallbackController
{
    public function __invoke(
        BankStatementsCallbackRequest $request,
        StoreBankStatementsFiles $storeBankStatementsFiles,
    ) {
        Log::info('Recieving Bank Statements callback.', [
            'headers' => $request->header(),
            'payload' => $request->all(),
        ]);

        $bankStatement = BankStatementRequest::find($request->bankStatementRequestId());

        if (is_null($bankStatement)) {
            Log::warning('Unable to find `BankStatementRequest` record.');
        }

        $json = collect($request->allFiles())->first(fn ($file) => $file->getMimeType() === 'application/json');

        if (is_null($json)) {
            Log::warning('Unable to find JSON data in request');
        }

        $callback = BankStatementCallback::forceCreate([
            'bank_statement_request_id' => $bankStatement?->id,
            'referral_code' => $request->referralCode(),
            'raw_data' => $json?->getContent(),
        ]);

        $storeBankStatementsFiles->__invoke(
            callback: $callback,
            files: collect($request->allFiles())
        );

        if (filled($bankStatement) && filled($callback->asDto()) && $callback->asDto()->isNotCentrelink()) {
            $bankStatement->application?->owner?->notify(new BankStatementsReceived($bankStatement));
        }

        return response()->noContent();
    }
}
