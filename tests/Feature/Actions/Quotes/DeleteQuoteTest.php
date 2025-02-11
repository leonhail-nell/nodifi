<?php

declare(strict_types=1);

namespace Tests\Feature\Actions\Quotes;

use App\Actions\Quotes\DeleteQuote;
use App\Models\Application\QuoteSetting;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\TenantedTestCase;

#[Group('Quotes')]
class DeleteQuoteTest extends TenantedTestCase
{
    private DeleteQuote $action;

    protected function setUp(): void
    {
        parent::setUp();

        $this->action = $this->app->get(DeleteQuote::class);
    }

    #[Test]
    public function it_deletes_a_quote(): void
    {
        $quote = QuoteSetting::factory()->create([
            'id' => 123,
        ]);

        $this->actingAs($this->resolveActor('admin'));
        $this->action->__invoke($quote);

        $this->assertCount(0, QuoteSetting::all());
    }
}
