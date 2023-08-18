<?php

declare(strict_types=1);

namespace Tests\Unit\Data\Applications;

use App\Data\Applications\LenderSubmissionData;
use App\Models\Application\LenderSubmission;
use Tests\TenantedTestCase;

/**
 * @group Data
 */
class LenderSubmissionDataTest extends TenantedTestCase
{
    /**
     * @test
     */
    public function it_creates_from_lender_submissions()
    {
        $this->assertInstanceOf(
            LenderSubmissionData::class,
            LenderSubmissionData::from(LenderSubmission::factory()->create())
        );
    }
}
