<?php

declare(strict_types=1);

namespace Tests\Feature\Actions\Quotes;

use App\Actions\Quotes\ListQuotes;
use App\Data\Quotes\QuoteSettingData;
use App\Enums\QuoteType;
use App\Http\Requests\Pages\Quotes\ListQuotesRequest;
use App\Models\Application\QuoteSetting;
use App\User;
use Date;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Spatie\LaravelData\PaginatedDataCollection;
use Tests\TenantedTestCase;

#[Group('Quotes')]
class ListQuotesTest extends TenantedTestCase
{
    private ListQuotes $action;

    private ListQuotesRequest $request;

    protected function setUp(): void
    {
        parent::setUp();

        Date::setTestNow('2028-01-01');

        $this->action = $this->app->get(ListQuotes::class);

        $this->request = $this->app->get(ListQuotesRequest::class)
            ->setUserResolver(fn () => $this->resolveActor('admin'));
    }

    #[Test]
    public function it_lists_quotes(): void
    {
        QuoteSetting::factory()->create([
            'user_id' => User::factory()->inactive(),
        ]);
        QuoteSetting::factory()->count(5)->create();
        QuoteSetting::factory()->count(5)->create([
            'template' => 1,
        ]);
        QuoteSetting::factory()->count(5)->create([
            'template' => 0,
        ]);
        QuoteSetting::factory()->create([
            'quote_type' => QuoteType::Application,
        ]);

        $quotes = $this->action->__invoke($this->request);

        $this->assertInstanceOf(PaginatedDataCollection::class, $quotes);
        $this->assertCount(10, $quotes);
        $this->assertInstanceOf(QuoteSettingData::class, $quotes->items()->items()[0]);
    }

    #[Test]
    public function it_lists_quote_templates(): void
    {
        QuoteSetting::factory()->create([
            'user_id' => User::factory()->inactive(),
        ]);
        QuoteSetting::factory()->count(5)->create();
        QuoteSetting::factory()->count(5)->create([
            'template' => 1,
        ]);
        QuoteSetting::factory()->count(5)->create([
            'template' => 0,
        ]);

        $quotes = $this->action->__invoke($this->request, 1);

        $this->assertInstanceOf(PaginatedDataCollection::class, $quotes);
        $this->assertCount(5, $quotes);
        $this->assertInstanceOf(QuoteSettingData::class, $quotes->items()->items()[0]);
    }

    #[Test]
    public function it_only_lists_quotes_and_not_templates(): void
    {
        QuoteSetting::factory()->create([
            'user_id' => User::factory()->inactive(),
        ]);
        QuoteSetting::factory()->count(5)->create();
        QuoteSetting::factory()->count(5)->create([
            'template' => 1,
        ]);
        QuoteSetting::factory()->count(5)->create([
            'template' => 0,
        ]);

        $quotes = $this->action->__invoke($this->request, 0);

        $this->assertInstanceOf(PaginatedDataCollection::class, $quotes);
        $this->assertCount(10, $quotes);
        $this->assertInstanceOf(QuoteSettingData::class, $quotes->items()->items()[0]);
    }

    #[Test]
    public function it_filters_quotes(): void
    {
        QuoteSetting::factory()->count(5)->create();
        QuoteSetting::factory()->create([
            'name' => 'foobarbaz',
        ]);

        $quotes = $this->action->__invoke(tap($this->request)->initialize([
            'filter' => 'BAR',
        ]));

        $this->assertInstanceOf(PaginatedDataCollection::class, $quotes);
        $this->assertCount(1, $quotes);
        $this->assertInstanceOf(QuoteSettingData::class, $quotes->items()->items()[0]);
    }

    #[Test]
    public function it_filters_by_user(): void
    {
        QuoteSetting::factory()->count(5)->create([
            'user_id' => $this->resolveActor('admin')->id,
        ]);
        QuoteSetting::factory()->create([
            'user_id' => $this->resolveActor('tenant_app_manager')->id,
        ]);

        $quotes = $this->action->__invoke(tap($this->request)->initialize([
            'user' => $this->resolveActor('tenant_app_manager')->id,
        ]));

        $this->assertInstanceOf(PaginatedDataCollection::class, $quotes);
        $this->assertCount(1, $quotes);
        $this->assertInstanceOf(QuoteSettingData::class, $quotes->items()->items()[0]);
    }

    #[Test]
    public function it_sorts_quotes(): void
    {
        QuoteSetting::factory()->create([
            'created_at' => Date::create(2012, 1, 1),
        ]);
        QuoteSetting::factory()->create([
            'created_at' => Date::create(2012, 1, 2),
        ]);

        $quotes = $this->action->__invoke(tap($this->request)->initialize([
            'sort' => 'created_at',
            'order' => -1,
        ]));

        $this->assertInstanceOf(PaginatedDataCollection::class, $quotes);
        $this->assertCount(2, $quotes);
        $this->assertInstanceOf(QuoteSettingData::class, $quotes->items()->items()[0]);
        $this->assertEquals(Date::create(2012, 1, 2), $quotes->items()->items()[0]->createdAt);

        $quotes = $this->action->__invoke(tap($this->request)->initialize([
            'sort' => 'created_at',
            'order' => 1,
        ]));

        $this->assertInstanceOf(PaginatedDataCollection::class, $quotes);
        $this->assertCount(2, $quotes);
        $this->assertInstanceOf(QuoteSettingData::class, $quotes->items()->items()[0]);
        $this->assertEquals(Date::create(2012, 1, 1), $quotes->items()->items()[0]->createdAt);
    }
}
