<?php

namespace Tests\Unit\Lenders\Pepper\Mapping;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\PaymentDetails;
use App\Models\Application\Application;
use Database\Seeders\Tests\SubmittableApplicationsTestSeeder;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Pepper\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-Pepper
 * @group Lenders-Pepper-Mapping
 */
final class PaymentDetailsTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SubmittableApplicationsTestSeeder::class);

        $this->application = Application::firstWhere('guid', SubmittableApplicationsTestSeeder::APPLICATION_SECURED_PEPPER);
    }

    /** @test */
    public function it_handles_bsb()
    {
        $details = (new PaymentDetails([
            'bsb' => '123456',
        ]));

        $this->assertSame('123-456', $details->toArray()['bsb']);
    }

    /** @test */
    public function it_handles_empty_bsb()
    {
        $details = (new PaymentDetails([
            'bsb' => null,
        ]));

        $this->assertSame('', $details->toArray()['bsb']);
    }

    /** @test */
    public function it_handles_incomplete_bsb()
    {
        $details = (new PaymentDetails([
            'bsb' => '123',
        ]));

        $this->assertSame('', $details->toArray()['bsb']);
    }
}
