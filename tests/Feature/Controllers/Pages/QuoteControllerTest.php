<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Pages;

use App\Enums\NotificationType;
use App\Models\Application\QuoteSetting;
use App\User;
use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

/**
 * @group Quotes
 */
class QuoteControllerTest extends TenantedTestCase
{
    public function setUp(): void
    {
        parent::setUp();

        $this->resolveActor('admin')->userSetting()->update([
            'can_select_quote' => 1,
        ]);

        $this->resolveActor('user')->userSetting()->update([
            'can_select_quote' => 1,
        ]);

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
    }

    /** @test */
    public function it_returns_quotes_data()
    {
        $this
            ->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.quotes.index'))
            ->assertOk()
            ->assertInertiaHasPagination('quotes')
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Quotes/ListQuotesPage')
                ->has('quotes.data', 10)
            );
    }

    /** @test */
    public function it_filters_quotes_by_name()
    {
        QuoteSetting::factory()->create([
            'name' => 'foobarbaz',
        ]);

        $this
            ->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.quotes.index', [
                'filter' => 'oob',
            ]))
            ->assertOk()
            ->assertInertiaHasPagination('quotes')
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Quotes/ListQuotesPage')
                ->has('quotes.data', 1)
            );
    }

    /** @test */
    public function it_filters_quotes_by_user()
    {
        QuoteSetting::factory()->create([
            'user_id' => $this->resolveActor('tenant_app_manager')->id,
        ]);

        $this
            ->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.quotes.index', [
                'user' => $this->resolveActor('tenant_app_manager')->id,
            ]))
            ->assertOk()
            ->assertInertiaHasPagination('quotes')
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Quotes/ListQuotesPage')
                ->has('quotes.data', 1)
            );
    }

    /** @test */
    public function it_filters_quotes_by_name_and_user()
    {
        QuoteSetting::factory()->create([
            'user_id' => $this->resolveActor('tenant_app_manager')->id,
            'name' => 'foobarbaz',
        ]);

        $this
            ->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.quotes.index', [
                'user' => $this->resolveActor('tenant_app_manager')->id,
                'filter' => 'rb',
            ]))
            ->assertOk()
            ->assertInertiaHasPagination('quotes')
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Quotes/ListQuotesPage')
                ->has('quotes.data', 1)
            );
    }

    /** @test */
    public function it_paginates_quotes()
    {
        QuoteSetting::factory()->count(50)->create();

        $this
            ->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.quotes.index', [
                'page' => 10,
                'per_page' => 4,
            ]))
            ->assertOk()
            ->assertInertiaHasPagination('quotes')
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Quotes/ListQuotesPage')
                ->has('quotes.data', 4)
            );
    }

    /** @test */
    public function it_returns_validation_errors_for_bad_requests()
    {
        $this
            ->actingAs($this->resolveActor('admin'))
            ->followingRedirects()
            ->get(route('inertia.quotes.index', [
                'order' => 100,
            ]))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Quotes/ListQuotesPage')
                ->has('quotes.data', 10)
            )
            ->assertInertiaHasPagination('quotes')
            ->assertInertiaHasErrors('order');
    }

    /** @test */
    public function it_doesnt_display_quotes_for_unauthorised_users()
    {
        QuoteSetting::factory()->create([
            'user_id' => $this->resolveActor('user')->id,
        ]);

        $this
            ->actingAs($this->resolveActor('user'))
            ->followingRedirects()
            ->get(route('inertia.quotes.index', [
                'user' => $this->resolveActor('admin')->id,
            ]))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Quotes/ListQuotesPage')
                ->has('quotes.data', 1)
            )
            ->assertInertiaHasPagination('quotes')
            ->assertInertiaHasErrors('user');
    }

    /** @test */
    public function it_deletes_a_quote()
    {
        $quote = QuoteSetting::factory()->create([
            'user_id' => $this->resolveActor('user')->id,
        ]);

        $this
            ->actingAs($this->resolveActor('admin'))
            ->from(route('inertia.quotes.index'))
            ->followingRedirects()
            ->delete(route('inertia.quotes.destroy', $quote->id))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Quotes/ListQuotesPage')
                ->has('quotes.data', 10)
            )
            ->assertInertiaHasNotification(NotificationType::Success);

        $this->assertNull(QuoteSetting::find($quote->id));
    }

    /** @test */
    public function it_doesnt_delete_a_quote_that_doesnt_exist()
    {
        $quote = QuoteSetting::factory()->create([
            'user_id' => $this->resolveActor('user')->id,
        ]);

        $this
            ->actingAs($this->resolveActor('admin'))
            ->from(route('inertia.quotes.index'))
            ->followingRedirects()
            ->delete(route('inertia.quotes.destroy', 732465))
            ->assertNotFound();

        $this->assertNotNull(QuoteSetting::find($quote->id));
    }

    /** @test */
    public function it_doesnt_delete_a_quote_while_unathorized()
    {
        $quote = QuoteSetting::factory()->create([
            'user_id' => $this->resolveActor('admin')->id,
        ]);

        $this
            ->actingAs($this->resolveActor('user'))
            ->from(route('inertia.quotes.index'))
            ->followingRedirects()
            ->delete(route('inertia.quotes.destroy', $quote->id))
            ->assertStatus(403);

        $this->assertNotNull(QuoteSetting::find($quote->id));
    }

    /** @test */
    public function it_returns_403_for_index_page_when_feature_not_enabled()
    {
        $this
            ->actingAs($this->resolveActor('user_manager'))
            ->get(route('inertia.quotes.index'))
            ->assertForbidden();
    }

    /** @test */
    public function it_returns_403_for_create_page_when_feature_not_enabled()
    {
        $this
            ->actingAs($this->resolveActor('user_manager'))
            ->get(route('inertia.quotes.create'))
            ->assertForbidden();
    }

    /** @test */
    public function it_returns_403_when_deleting_a_quote_when_feature_not_enabled()
    {
        $quote = QuoteSetting::factory()->create([
            'user_id' => $this->resolveActor('user_manager')->id,
        ]);

        $this
            ->actingAs($this->resolveActor('user_manager'))
            ->delete(route('inertia.quotes.destroy', $quote->id))
            ->assertForbidden();

        $this->assertNotNull(QuoteSetting::find($quote->id));
    }
}
