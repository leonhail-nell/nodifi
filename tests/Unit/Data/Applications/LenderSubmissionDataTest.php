<?php

declare(strict_types=1);

use App\Data\Applications\LenderSubmissionData;
use App\Models\Application\LenderSubmission;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Data');

it('creates from lender submissions', function () {
    $this->assertInstanceOf(
        LenderSubmissionData::class,
        LenderSubmissionData::from(LenderSubmission::factory()->create())
    );
});
