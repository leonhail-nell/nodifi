<?php

namespace Tests\Unit\FAM;

use App\Models\Application\Kind;
use KindsTableSeeder;
use Resources;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class RelationshipsTest extends TenantedTestCase
{
    protected array $seeders = [
        KindsTableSeeder::class,
    ];

    /**
     * @test
     * @dataProvider relationshipProvider
     */
    public function it_correctly_relates_assets_and_kinds(string $relationship, string $kindId)
    {
        /** @var \Illuminate\Database\Eloquent\Model $related */
        $related = FactoryHelpers::factory($relationship)->make();

        $kind = tap(Resources::getModel('kinds')->find($kindId), function (Kind $kind) use ($related) {
            $related->kind()->associate($kind);

            $related->save();
        });

        $this->assertTrue($related->kind->is($kind));
        $this->assertTrue($kind->whereHas($relationship, fn ($q) => $q->where('kind_id', $kind->id))->exists());
    }

    public function relationshipProvider(): iterable
    {
        yield 'Assets' => ['assets', '10-3'];
        yield 'Businesses' => ['businesses', '5-2'];
        yield 'Expenses' => ['expenses', '11-11'];
        yield 'Incomes' => ['incomes', '12-28'];
        yield 'Liabilities' => ['liabilities', '13-2'];
        yield 'Loans' => ['loans', '2-2'];
        yield 'People' => ['people', '4-2'];
        yield 'Purchases' => ['purchases', '9-2'];
        yield 'References' => ['references', '6-2'];
    }

    public function testParentChildrenKind()
    {
        /** @var \App\Models\Application\Kind $kind */
        $kind = FactoryHelpers::factory('kinds')->create([
            'parent_kind_id' => ($kindParent = FactoryHelpers::factory('kinds')->create())->id,
        ]);

        $kindChildren = $kind->children()->saveMany(
            FactoryHelpers::factory('kinds')->times(5)->make()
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
