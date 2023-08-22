<?php

declare(strict_types=1);

namespace Tests\Unit\Lenders\Pepper\Mapping;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Serviceability\Liability;
use App\Models\Application\Application;
use App\Models\Application\Liability as NodifiLiability;
use App\Models\Application\Loan;
use Tests\Unit\Lenders\Pepper\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Pepper
 * @group Lenders-Pepper-Mapping
 */
final class LiabilityTest extends ApplicationSubmission
{
    /** @test */
    public function it_correctly_sets_external_identifier(): void
    {
        $libilityModel = NodifiLiability::factory()
            ->for(Application::factory()->has(Loan::factory()->consumerIndividual()))
            ->create();

        tap(Liability::fromLiability($libilityModel), function (Liability $libility) use ($libilityModel) {
            $this->assertNotEmpty($libility->liabilityId);
            $this->assertSame($libilityModel->external_identifier, $libility->liabilityId);
        });
    }
}
