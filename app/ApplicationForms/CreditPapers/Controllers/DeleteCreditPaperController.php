<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Controllers;

use App\Models\Application\Application;
use App\Models\Application\CreditPaper;

class DeleteCreditPaperController
{
    public function __invoke(
        Application $application,
        CreditPaper $creditPaper,
    ) {
        $creditPaper->delete();

        return response()->noContent();
    }
}
