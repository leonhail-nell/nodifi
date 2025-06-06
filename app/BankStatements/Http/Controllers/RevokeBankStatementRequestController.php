<?php

declare(strict_types=1);

namespace App\BankStatements\Http\Controllers;

use App\Models\Application\Application;
use App\Models\Application\BankStatementRequest;

final readonly class RevokeBankStatementRequestController
{
    public function __invoke(
        Application $application,
        BankStatementRequest $bankStatementRequest,
    ) {
        $bankStatementRequest->revoke();

        return response()->noContent();
    }
}
