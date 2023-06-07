<?php

declare(strict_types=1);

namespace Tests\Feature\Actions\Quotes;

use App\Actions\Quotes\DeleteQuote;
use App\Models\Application\QuoteSetting;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TenantedTestCase;
use Throwable;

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

    /** @test */
    public function it_doesnt_delete_if_not_accessible()
    {
        $quote = QuoteSetting::factory()->create([
            'id' => 123,
            'user_id' => $this->resolveActor('admin'),
        ]);

        $this->actingAs($this->resolveActor('user'));

        $exception = null;
        try {
            $this->action->__invoke($quote);
        } catch (Throwable $ex) {
            $exception = $ex;
        }

        $this->assertInstanceOf(HttpException::class, $exception);
        $this->assertEquals(403, $exception->getStatusCode());
        $this->assertCount(1, QuoteSetting::all());
    }
}
