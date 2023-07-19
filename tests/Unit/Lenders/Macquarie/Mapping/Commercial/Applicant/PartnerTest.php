<?php

declare(strict_types=1);

namespace Tests\Unit\Lenders\Macquarie\Mapping\Commercial\Applicant;

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Applicant\Partner;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Macquarie\Commercial\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Macquarie
 * @group Lenders-Macquarie-Mapping
 */
final class PartnerTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_the_partner_applicant(): void
    {
        $this->assertMatchesJsonSnapshot(Partner::fromBusiness($this->application->primaryBusiness())->toArray());
    }

    /** @test */
    public function it_must_have_individual_partner(): void
    {
        $partner = Partner::fromBusiness($this->application->primaryBusiness())->toArray();
        $this->assertArrayHasKey('individual_partner', $partner);
        $this->assertNotEmpty($partner['individual_partner']);
    }

    /** @test */
    public function it_must_have_address(): void
    {
        $partner = Partner::fromBusiness($this->application->primaryBusiness())->toArray();
        $this->assertArrayHasKey('address', $partner);
        $this->assertNotEmpty($partner['address']);
    }
}
