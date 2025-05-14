<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Actions;

use App\Models\Application\Person;
use App\Nodifi\Lixi\Resources\Package\Content\CreditReport;

class AssociateCreditReports extends LixiAction
{
    public function execute(): void
    {
        collect($this->getPackage()->package->content->creditReport)
            ->reject(fn (CreditReport $report) => blank(rescue(fn () => $report->reference(), report: false)))
            ->filter(fn (CreditReport $report) => $this->hasFamResource($report->reference()))
            ->each(function (CreditReport $report) {
                Person::where('id', $this->getFamResource($report->reference()))->update($report->toNodifi());
            });
    }
}
