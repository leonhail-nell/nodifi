<?php

namespace Tests\Unit\BrokerBible;

use App\Models\Central\Lender;
use App\Nodifi\BrokerBible\Enums\Category;
use App\Nodifi\BrokerBible\Enums\Industry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

#[Group('BrokerBible')]
class LenderTest extends TestCase
{
    use RefreshDatabase;

    protected $connectionsToTransact = [
        'central',
    ];

    public static function loanCategoryProvider(): iterable
    {
        yield 'prime' => ['prime', 'isPrime'];

        yield 'midprime' => ['midprime', 'isMidPrime'];

        yield 'subprime' => ['subprime', 'isSubPrime'];
    }

    public static function filterForProvider(): array
    {
        return [
            'Show - Knowledge' => ['show_in_knowledge', 'knowledge', true, true],
            'Show - Knowledge (null filter)' => ['show_in_knowledge', null, true, true],
            'Hide - Knowledge' => ['show_in_knowledge', 'knowledge', false, false],
            'Hide - Knowledge (null filter)' => ['show_in_knowledge', null, false, false],

            'Show - Lender Hub' => ['show_in_lender_hub', 'lender_hub', true, true],
            'Show - Lender Hub (null filter)' => ['show_in_lender_hub', null, true, true],
            'Hide - Lender Hub' => ['show_in_lender_hub', 'lender_hub', false, false],
            'Hide - Lender Hub (null filter)' => ['show_in_lender_hub', null, false, false],
        ];
    }

    #[DataProvider('loanCategoryProvider')]
    #[Test]
    public function it_identifies_lender_category(string $category, string $assertion): void
    {
        $lender = Lender::factory()->{$category}()->create();

        $this->assertJson($lender->getRawOriginal('categories'));

        $this->assertTrue($lender->categories[$category]);
        $this->assertTrue($lender->{$assertion}());
    }

    #[Test]
    public function it_identifies_a_lender_with_multiple_categories(): void
    {
        $lender = Lender::factory()->create([
            'categories' => [
                'prime' => true,
                'midprime' => true,
                'subprime' => true,
            ],
        ]);

        $this->assertTrue($lender->isPrime());
        $this->assertTrue($lender->isMidPrime());
        $this->assertTrue($lender->isSubPrime());
    }

    #[Test]
    public function it_handles_unsupported_categories(): void
    {
        $lender = Lender::factory()->create([
            'categories' => [
                'prime' => false,
                'midprime' => false,
                'subprime' => false,
            ],
        ]);

        $this->assertFalse($lender->isPrime());
        $this->assertFalse($lender->isMidPrime());
        $this->assertFalse($lender->isSubPrime());
    }

    #[Test]
    public function it_handles_no_lender_categories(): void
    {
        $lender = Lender::factory()->create(['categories' => null]);

        $this->assertFalse($lender->isPrime());
        $this->assertFalse($lender->isMidPrime());
        $this->assertFalse($lender->isSubPrime());
    }

    #[Test]
    public function it_handles_lender_for_centrelink(): void
    {
        $lender = Lender::factory()->centrelinkOnly()->create();

        $this->assertTrue($lender->centrelink_only);

        $lender->update(['centrelink_only' => 0]);

        $this->assertFalse($lender->centrelink_only);
    }

    #[Test]
    public function it_identifies_an_active_lender(): void
    {
        $lender = Lender::factory()->active()->create();

        $this->assertTrue($lender->isActive());
        $this->assertFalse($lender->isInactive());

        $this->assertTrue(Lender::active()->where('id', $lender->id)->exists());
    }

    #[Test]
    public function it_identifies_an_inactive_lender_with_no_dates(): void
    {
        $lender = Lender::factory()->create([
            'active_from' => null,
            'active_to' => null,
        ]);

        $this->assertFalse($lender->isActive());
        $this->assertTrue($lender->isInactive());

        $this->assertTrue(Lender::active()->where('id', $lender->id)->doesntExist());
    }

    #[Test]
    public function it_identifies_an_inactive_lender_with_no_start_date(): void
    {
        $lender = Lender::factory()->create([
            'active_from' => null,
            'active_to' => Date::now()->addMinute(),
        ]);

        $this->assertFalse($lender->isActive());
        $this->assertTrue(Lender::active()->where('id', $lender->id)->doesntExist());
    }

    #[Test]
    public function it_identifies_a_future_active_lender(): void
    {
        Carbon::setTestNow('2022-08-09 13:52:00');

        $lender = Lender::factory()->create([
            'active_from' => '2022-08-09 13:52:05',
        ]);

        $this->assertFalse($lender->isActive());
        $this->assertTrue(Lender::active()->where('id', $lender->id)->doesntExist());

        Carbon::setTestNow(Date::now()->addSeconds(5));

        $this->assertFalse($lender->isActive());
        $this->assertTrue(Lender::active()->where('id', $lender->id)->doesntExist());

        Carbon::setTestNow(Date::now()->addSeconds(1));

        $this->assertTrue($lender->isActive());
        $this->assertTrue(Lender::active()->where('id', $lender->id)->exists());
    }

    #[Test]
    public function it_identifies_a_past_active_lender(): void
    {
        Carbon::setTestNow('2022-08-09 14:06:01');

        $lender = Lender::factory()->create([
            'active_from' => '2022-08-09 14:06:00',
            'active_to' => '2022-08-09 14:06:05',
        ]);

        $this->assertTrue($lender->isActive());
        $this->assertTrue(Lender::active()->where('id', $lender->id)->exists());

        Carbon::setTestNow(Date::now()->addSeconds(4));

        $this->assertTrue($lender->isActive());
        $this->assertTrue(Lender::active()->where('id', $lender->id)->exists());

        Carbon::setTestNow(Date::now()->addSeconds(1));

        $this->assertFalse($lender->isActive());
        $this->assertTrue(Lender::active()->where('id', $lender->id)->doesntExist());
    }

    #[Test]
    public function it_always_sorts_facets_alphabetically(): void
    {
        $lender = Lender::factory()->create();

        $lender->facets()->createMany([
            ['type' => 'payment-frequency'],
            ['type' => 'age-of-vehicle'],
        ]);

        tap($lender->facets, function (Collection $facets) {
            $this->assertSame('age-of-vehicle', $facets->first()->type);
            $this->assertSame('payment-frequency', $facets->last()->type);
        });
    }

    #[Test]
    public function it_identifies_lender_applicant_types(): void
    {
        $lender = Lender::factory()->create([
            'applicant_types' => ['Consumer'],
        ]);

        $this->assertJson($lender->getRawOriginal('applicant_types'));
        $this->assertContains('Consumer', $lender->applicant_types);
        $this->assertIsArray($lender->applicant_types);
    }

    #[Test]
    public function it_identifies_lender_loan_types(): void
    {
        $lender = Lender::factory()->create([
            'loan_types' => ['Secured'],
        ]);

        $this->assertJson($lender->getRawOriginal('loan_types'));
        $this->assertContains('Secured', $lender->loan_types);
        $this->assertIsArray($lender->loan_types);
    }

    #[Test]
    public function it_scopes_for_appendices(): void
    {
        /** @var \App\Models\Central\Lender $lender */
        $lender = Lender::factory()->create();

        tap(Lender::forAppendices()->get(), function (Collection $queried) use ($lender) {
            $this->assertTrue($queried->first()->relationLoaded('facets'));

            $this->assertNotEmpty($queried);
            $this->assertTrue($queried->contains('id', $lender->id));
        });
    }

    #[Test]
    public function it_scopes_for_other_income(): void
    {
        /** @var \App\Models\Central\Lender $lender */
        $lender = Lender::factory()->create();
        $lender->facets()->createMany([
            ['loan_type' => 'Other Income', 'type' => 'age-pension'],
            ['loan_type' => 'Secured', 'type' => 'asset-types'],
        ]);

        tap(Lender::forAppendices('other-income')->get(), function (Collection $queried) use ($lender) {
            $this->assertTrue($queried->first()->relationLoaded('facets'));

            $this->assertTrue($queried->contains('id', $lender->id));

            $this->assertSame(1, $queried->first()->facets->count());
            $this->assertSame('age-pension', $queried->first()->facets->first()->type);
        });
    }

    #[Test]
    public function it_scopes_for_classification(): void
    {
        /** @var \App\Models\Central\Lender $lender */
        $lender = Lender::factory()->create();
        $lender->facets()->createMany([
            ['classification' => Category::Health],
            ['classification' => null],
        ]);

        tap(Lender::forClassification(Category::Health->name)->get(), function (Collection $queried) use ($lender) {
            $this->assertTrue($queried->first()->relationLoaded('facets'));

            $this->assertTrue($queried->contains('id', $lender->id));

            $this->assertSame(1, $queried->first()->facets->count());
            $this->assertSame(Category::Health, $queried->first()->facets->first()->classification);
        });
    }

    #[Test]
    public function it_scopes_for_industry(): void
    {
        /** @var \App\Models\Central\Lender $lender */
        $lender = Lender::factory()->create();
        $lender->facets()->createMany([
            ['industry' => Industry::AlliedHealth],
            ['industry' => null],
        ]);

        tap(Lender::forIndustry(Industry::AlliedHealth->value)->get(), function (Collection $queried) use ($lender) {
            $this->assertTrue($queried->first()->relationLoaded('facets'));

            $this->assertTrue($queried->contains('id', $lender->id));

            $this->assertSame(1, $queried->first()->facets->count());
            $this->assertSame(Industry::AlliedHealth, $queried->first()->facets->first()->industry);
        });
    }

    #[DataProvider('filterForProvider')]
    #[Test]
    public function it_filters_for_knowledge(string $key, ?string $filter, bool $show, bool $expected): void
    {
        /** @var \App\Models\Central\Lender */
        $lender = Lender::factory()->create([
            $key => $show,
        ]);

        $this->assertSame($expected, Lender::filterFor($filter)->where('id', $lender->id)->exists());
    }
}
