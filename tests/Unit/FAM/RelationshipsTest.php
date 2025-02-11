<?php

namespace Tests\Unit\FAM;

use App\Models\Application\Asset;
use App\Models\Application\Business;
use App\Models\Application\Expense;
use App\Models\Application\Income;
use App\Models\Application\Kind;
use App\Models\Application\Liability;
use App\Models\Application\Loan;
use App\Models\Application\Person;
use App\Models\Application\Purchase;
use App\Models\Application\Reference;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\TenantedTestCase;

#[Group('FAM')]
class RelationshipsTest extends TenantedTestCase
{
    public static function relationshipProvider(): iterable
    {
        yield 'Assets' => ['assets', '10-3', Asset::class];

        yield 'Businesses' => ['businesses', '5-2', Business::class];

        yield 'Expenses' => ['expenses', '11-11', Expense::class];

        yield 'Incomes' => ['incomes', '12-28', Income::class];

        yield 'Liabilities' => ['liabilities', '13-2', Liability::class];

        yield 'Loans' => ['loans', '2-2', Loan::class];

        yield 'People' => ['people', '4-2', Person::class];

        yield 'Purchases' => ['purchases', '9-2', Purchase::class];

        yield 'References' => ['references', '6-2', Reference::class];
    }

    #[DataProvider('relationshipProvider')]
    #[Test]
    public function it_correctly_relates_resources_and_kinds(string $relationship, string $kindId, string $model): void
    {
        /** @var \Illuminate\Database\Eloquent\Model $related */
        $related = $model::factory()->create([
            'kind_id' => $kind = Kind::make()->forceFill(['id' => $kindId]),
        ]);

        $this->assertTrue($related->kind->is($kind));
        $this->assertTrue($kind->whereHas($relationship, fn ($q) => $q->where('kind_id', $kind->id))->exists());
    }

    #[Test]
    public function it_correctly_resolves_parent_and_child_relationships(): void
    {
        /** @var \App\Models\Application\Kind $kind */
        $kind = Kind::factory()->create([
            'parent_kind_id' => ($kindParent = Kind::factory()->create())->id,
        ]);

        $kindChildren = $kind->children()->saveMany(
            Kind::factory()->count(5)->make()
        );

        $kind->load('parent', 'children');

        $this->assertNotNull($kind->parent);
        $this->assertNotEmpty($kind->children);

        $this->assertTrue($kind->parent->is($kindParent));

        $this->assertSame(
            $kind->children->pluck('id')->sort()->values()->all(),
            $kindChildren->pluck('id')->sort()->values()->all()
        );
    }
}
