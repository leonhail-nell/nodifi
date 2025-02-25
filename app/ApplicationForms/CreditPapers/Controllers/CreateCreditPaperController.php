<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Controllers;

use App\ApplicationForms\CreditPapers\Actions\CreateCreditPaper;
use App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperData;
use App\Models\Application\Application;
use Illuminate\Http\Request;

class CreateCreditPaperController
{
    public function __invoke(
        Request $request,
        Application $application,
        CreateCreditPaper $createCreditPaper,
    ) {
        return CreditPaperData::fromCreditPaper($createCreditPaper(
            application: $application,
            user: $request->user()
        ));
    }
}
