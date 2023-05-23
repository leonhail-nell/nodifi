<?php

namespace Tests\Unit\Lenders\Pepper\Mapping;

use App\Lenders\Integrations\Pepper\DataTransferObjects\PaymentDetails;
use App\Models\Application\Application;
use Database\Seeders\Tests\SubmittableConsumerApplicationsTestSeeder;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Pepper\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Pepper
 * @group Lenders-Pepper-Mapping
 */
final class PaymentDetailsTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SubmittableConsumerApplicationsTestSeeder::class);

        $this->application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_PEPPER);
    }

    /** @test */
    public function it_handles_bsb(): void
    {
        $details = (new PaymentDetails([
            'bsb' => '123456',
        ]));

        $this->assertSame('123-456', $details->toArray()['bsb']);
    }

    /** @test */
    public function it_handles_empty_bsb(): void
    {
        $details = (new PaymentDetails([
            'bsb' => null,
        ]));

        $this->assertSame('', $details->toArray()['bsb']);
    }

    /** @test */
    public function it_handles_incomplete_bsb(): void
    {
        $details = (new PaymentDetails([
            'bsb' => '123',
        ]));

        $this->assertSame('', $details->toArray()['bsb']);
    }
}
