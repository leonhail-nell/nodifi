<?php

namespace Tests\Feature\Services;

use App\Models\Application\Quote;
use App\Models\Application\QuoteSetting;
use Illuminate\Support\Facades\Date;
use Tests\Concerns\MocksGuzzle;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

/**
 * @group Services
 */
class QuotePdfServiceTest extends TenantedTestCase
{
    use MocksGuzzle;
    use MocksSnowflakes;

    /** @test */
    public function it_will_always_set_the_abn_gst_to_null_if_application_is_consumer(): void
    {
        $quoteSetting = QuoteSetting::factory()->consumerAsset()
            ->create([
                'abn_registered_term' => Date::now(),
                'gst_registered_term' => Date::now(),
            ]);

        $quoteSetting->quote()->save(Quote::factory()->make());

        $response = $this
            ->postJson(route('run-service', 'make-file'), [
                'data' => [
                    'file' => 'quote-pdf',
                    'selected-lenders' => ['First Mac'],
                    'quote-setting-id' => $quoteSetting->id,
                    'test-mode' => 1,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(200);

        $this->assertNull($response->original['Key Information']['ABN Reg. Date']);
        $this->assertNull($response->original['Key Information']['GST Reg. Date']);
    }

    /** @test */
    public function it_will_return_correct_values_for_abn_and_gst_if_application_is_commercial(): void
    {
        $this->travelTo('2022-09-06');

        $quoteSetting = QuoteSetting::factory()->commercialAsset()
            ->create([
                'abn_registered_term' => '2019-01-01',
                'gst_registered_term' => '2019-01-01',
            ]);

        $quoteSetting->quote()->save(Quote::factory()->make());

        $response = $this
            ->postJson(route('run-service', 'make-file'), [
                'data' => [
                    'file' => 'quote-pdf',
                    'selected-lenders' => ['First Mac'],
                    'quote-setting-id' => $quoteSetting->id,
                    'test-mode' => 1,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(200);

        $this->assertSame('01 Jan 2019', $response->original['Key Information']['ABN Reg. Date']);
        $this->assertSame('01 Jan 2019', $response->original['Key Information']['GST Reg. Date']);
    }

    /** @test */
    public function it_will_set_the_correct_date_format_for_abn(): void
    {
        $this->travelTo('2022-09-06');

        $quoteSetting = QuoteSetting::factory()->commercialAsset()
            ->create([
                'abn_registered_term' => Date::now(),
            ]);

        $quoteSetting->quote()->save(Quote::factory()->make());

        $response = $this
            ->postJson(route('run-service', 'make-file'), [
                'data' => [
                    'file' => 'quote-pdf',
                    'selected-lenders' => ['First Mac'],
                    'quote-setting-id' => $quoteSetting->id,
                    'test-mode' => 1,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(200);

        $this->assertSame('06 Sep 2022', $response->original['Key Information']['ABN Reg. Date']);
    }

    /** @test */
    public function it_will_set_the_correct_date_format_for_gst(): void
    {
        $this->travelTo('2022-09-06');

        $quoteSetting = QuoteSetting::factory()->commercialAsset()
            ->create([
                'gst_registered_term' => Date::now(),
            ]);

        $quoteSetting->quote()->save(Quote::factory()->make());

        $response = $this
            ->postJson(route('run-service', 'make-file'), [
                'data' => [
                    'file' => 'quote-pdf',
                    'selected-lenders' => ['First Mac'],
                    'quote-setting-id' => $quoteSetting->id,
                    'test-mode' => 1,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(200);

        $this->assertSame('06 Sep 2022', $response->original['Key Information']['GST Reg. Date']);
    }

    /** @test */
    public function it_will_always_return_abn_and_gst_keys_regardless_of_loan_type(): void
    {
        $quoteSetting = QuoteSetting::factory()->create();

        $quoteSetting->quote()->save(Quote::factory()->make());

        $response = $this
            ->postJson(route('run-service', 'make-file'), [
                'data' => [
                    'file' => 'quote-pdf',
                    'selected-lenders' => ['First Mac'],
                    'quote-setting-id' => $quoteSetting->id,
                    'test-mode' => 1,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(200);

        $this->assertArrayHasKey('ABN Reg. Date', $response->original['Key Information']);
        $this->assertArrayHasKey('GST Reg. Date', $response->original['Key Information']);
    }
}
