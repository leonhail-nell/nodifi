<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\NotEmployed;
use Illuminate\Testing\Assert;
use Tests\TestCase;

uses(TestCase::class)
    ->group('Lixi', 'Lixi-Mapping');

it('correctly maps not employed', function () {
    $employment = new NotEmployed([
        '@EndDate' => '',
        '@HomeDuties' => 'No',
        '@IncomeStatusOnOrBeforeSettlement' => 'Ongoing',
        '@OnBenefits' => 'No',
        '@Retired' => 'Yes',
        '@SequenceNumber' => 1,
        '@StartDate' => '2000-01-01',
        '@Status' => 'Primary',
        '@Student' => 'No',
        '@UniqueID' => '1',
        'Income' => [
            '@GovernmentBenefitsAmount' => 650.00,
            '@GovernmentBenefitsFrequency' => 'Fortnightly',
        ],
    ]);

    Assert::assertArraySubset([
        'kind_id' => '12-2',
        'end_date' => null,
        'start_date' => '2000-01-01',
        'income_situation' => 'Current',
        'net_monthly_amount' => 1408.00,
        'income_period' => 'Monthly',
    ], $employment->toNodifi());
});
