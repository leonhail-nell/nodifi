<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Actions;

use App\Models\Application\CreditPaper;

class DuplicateCreditPaper
{
    public function __invoke(
        CreditPaper $creditPaper,
    ): CreditPaper {
        tap($newCreditPaper = $creditPaper->replicate([
            'generated_at',
            'deleted_at',
            'report_uri',
        ]), function (CreditPaper $newCreditPaper) use ($creditPaper) {
            $newCreditPaper->name = str($creditPaper->name ?: 'Credit Paper')->append(' (Copy)')->toString();
            $newCreditPaper->save();
        });

        return $newCreditPaper;
    }
}
