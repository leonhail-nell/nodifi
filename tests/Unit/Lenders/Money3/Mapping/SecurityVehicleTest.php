<?php

namespace Tests\Unit\Lenders\Money3\Mapping;

use App\Lenders\Integrations\Money3\DataTransferObjects\SecurityVehicle;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Money3\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-Money3
 * @group Lenders-Money3-Mapping
 */
final class SecurityVehicleTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_security_vehicle()
    {
        $this->assertMatchesJsonSnapshot(
            SecurityVehicle::fromModel($this->application->purchases->first())->toArray()
        );
    }

    /** @test */
    public function it_correctly_sets_the_color_to_unknown_if_not_provided()
    {
        $this->application->purchases->first()->update([
            'colour' => null,
        ]);
        $security = SecurityVehicle::fromModel($this->application->purchases->first())->toArray();
        $this->assertSame('Unknown', $security['color']);
    }
}
