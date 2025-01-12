<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Controllers;

use App\ApplicationForms\CreditPapers\Actions\CompleteCreditPaper;
use App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperData;
use App\Models\Application\Application;
use App\Models\Application\CreditPaper;

class CompleteCreditPaperController
{
    public function __invoke(
        Application $application,
        CreditPaper $creditPaper,
        CompleteCreditPaper $completeCreditPaper,
    ) {
        return CreditPaperData::from($completeCreditPaper($creditPaper));
    }
}
