<?php

namespace Tests\Feature\Services;

use Illuminate\Support\Facades\Date;
use Tests\Concerns\FactoryHelpers;
use Tests\Concerns\MocksGuzzle;
use Tests\TenantedTestCase;

/**
 * @group Services
 */
class QuotePdfServiceTest extends TenantedTestCase
{
    use MocksGuzzle;

    /** @test */
    public function it_will_always_set_the_abn_gst_to_null_if_application_is_consumer()
    {
        $quoteSetting = FactoryHelpers::factory('quote-settings')
            ->state('consumer-asset')
            ->create([
                'abn_registered_term' => Date::now(),
                'gst_registered_term' => Date::now(),
            ]);

        $quoteSetting->quote()->save(FactoryHelpers::factory('quotes')->make());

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
    public function it_will_return_correct_values_for_abn_and_gst_if_application_is_commercial()
    {
        Date::setTestNow('2022-09-06');

        $quoteSetting = FactoryHelpers::factory('quote-settings')
            ->state('commercial-asset')
            ->create([
                'abn_registered_term' => '2019-01-01',
                'gst_registered_term' => '2019-01-01',
            ]);

        $quoteSetting->quote()->save(FactoryHelpers::factory('quotes')->make());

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
    public function it_will_set_the_correct_date_format_for_abn()
    {
        Date::setTestNow('2022-09-06');

        $quoteSetting = FactoryHelpers::factory('quote-settings')
            ->state('commercial-asset')
            ->create([
                'abn_registered_term' => Date::now(),
            ]);

        $quoteSetting->quote()->save(FactoryHelpers::factory('quotes')->make());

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
    public function it_will_set_the_correct_date_format_for_gst()
    {
        Date::setTestNow('2022-09-06');

        $quoteSetting = FactoryHelpers::factory('quote-settings')
        ->state('commercial-asset')
        ->create([
            'gst_registered_term' => Date::now(),
        ]);

        $quoteSetting->quote()->save(FactoryHelpers::factory('quotes')->make());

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
    public function it_will_always_return_abn_and_gst_keys_regardless_of_loan_type()
    {
        $quoteSetting = FactoryHelpers::factory('quote-settings')->create();

        $quoteSetting->quote()->save(FactoryHelpers::factory('quotes')->make());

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
