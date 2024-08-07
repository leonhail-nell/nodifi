<?php

declare(strict_types=1);

use App\Nodifi\Enum\Values\IncomeSituation;
use App\Nodifi\Enum\Values\ReportingPeriod;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncome;
use Illuminate\Support\Carbon;
use Tests\TestCase;

uses(TestCase::class)
    ->group('Lixi', 'Lixi-Resource');

it('identifies business income', function (
    ?string $start,
    ?string $end,
    bool $isCurrent,
    bool $isPrevious,
    ?string $reportingPeriod,
    string $incomeSituation,
) {
    Carbon::setTestNow('2022-05-24');

    $income = new BusinessIncome([
        'start_date' => $start,
        'end_date' => $end,
    ]);

    expect($income->isCurrent())->toBe($isCurrent);
    expect($income->isPrevious())->toBe($isPrevious);
    expect($income->situation()->equals(IncomeSituation::from($incomeSituation)))->toBeTrue();

    if (is_null($reportingPeriod)) {
        expect($income->reportingPeriod())->toBeNull();
    } else {
        expect($income->reportingPeriod()->equals(ReportingPeriod::from($reportingPeriod)))->toBeTrue();
    }
})->with([
    'No end date' => ['2022-05-01', null, true, false, 'Current FY YTD', 'Current'],
    'End of financial year' => ['2022-05-01', '2022-06-30', true, false, 'Current FY YTD', 'Current'],
    'Past end date' => ['2022-05-01', '2022-05-23', false, true, 'Previous FY', 'Previous'],
    'Overlapping end date' => ['2022-05-01', '2022-05-24', true, false, 'Current FY YTD', 'Current'],
]);
