<?php

declare(strict_types=1);

namespace Tests\Feature\Actions\Quotes;

use App\Actions\Quotes\DeleteQuote;
use App\Models\Application\QuoteSetting;
use Tests\TenantedTestCase;

/**
 * @group Quotes
 */
class DeleteQuoteTest extends TenantedTestCase
{
    private DeleteQuote $action;

    public function setUp(): void
    {
        parent::setUp();

        $this->action = $this->app->get(DeleteQuote::class);
    }

    /** @test */
    public function it_deletes_a_quote()
    {
        $quote = QuoteSetting::factory()->create([
            'id' => 123,
        ]);

        $this->actingAs($this->resolveActor('admin'));
        $this->action->__invoke($quote);

        $this->assertCount(0, QuoteSetting::all());
    }
}
