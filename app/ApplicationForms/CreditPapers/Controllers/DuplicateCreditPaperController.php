<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Controllers;

use App\ApplicationForms\CreditPapers\Actions\DuplicateCreditPaper;
use App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperData;
use App\Models\Application\Application;
use App\Models\Application\CreditPaper;

class DuplicateCreditPaperController
{
    public function __invoke(
        Application $application,
        CreditPaper $creditPaper,
        DuplicateCreditPaper $duplicateCreditPaper,
    ) {
        return CreditPaperData::fromCreditPaper($duplicateCreditPaper(
            creditPaper: $creditPaper,
        ));
    }
}
