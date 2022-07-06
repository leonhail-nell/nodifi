<?php

namespace Tests\Unit\Validators;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Asset;
use App\Models\Application\Kind;
use App\Models\Application\ValidationRule;
use App\Nodifi\ValidationEngine\ValidatorInterface;
use App\Nodifi\ValidationEngine\Validators\RelatedKindsRequiredByKindsValidator;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class RelatedKindsRequiredByKindsTest extends TenantedTestCase
{
    private ValidatorInterface $validator;

    private ValidationRule $rule;

    private Kind $kinds;

    /** @param string[] */
    private array $validatable = ['10-3', '10-4', '10-5', '10-8', '10-9', '10-10', '10-11'];

    /** @param string[] */
    private array $relatedKinds = ['12-3', '12-4', '12-5', '12-6', '12-7', '12-8'];

    /** @param string[] */
    private array $wrongRelatedKinds = ['1-2', '2-2', '3-2', '4-2', '5-2', '6-2'];

    protected function setUp(): void
    {
        parent::setUp();

        $this->validator = new RelatedKindsRequiredByKindsValidator;

        $this->kinds = Resources::getModel('kinds');

        $this->rule = tap(Resources::getModel('validation-rules')->forceFill([
            'id' => 'test-29',
            'resource' => 'assets',
            'active' => '1',
            'strict' => '0',
            'level' => 'record',
            'value' => 'validator',
            'name' => 'related_kinds_required_by_kinds_unit_test',
            'validator' => class_basename($this->validator),
            'data' => [
                'validatable' => ['kinds' => $this->validatable],
                'related' => [
                    'relationship' => 'incomes',
                    'min' => 2,
                    'max' => 4,
                    'kinds' => $this->relatedKinds,
                ],
            ],
        ]))->save();
    }

    /** @test */
    public function it_has_valid_related_records_within_the_bound_range()
    {
        /** @var \App\Models\Application\Asset $asset */
        $asset = tap(FactoryHelpers::factory('assets')->create(), function (Asset $asset) {
            $asset->kind()->associate($this->kinds::resource('assets', 3))->save();
        });

        collect($this->relatedKinds)->reverse()->take(4)->each(function ($kind_id) use ($asset) {
            $asset->incomes()->save(
                FactoryHelpers::factory('incomes')->make(['kind_id' => $kind_id])
            );
        });

        $this->assertTrue($this->validator->validate($asset, $this->rule));
    }

    /** @test */
    public function it_has_valid_related_records_below_the_minimum_required()
    {
        /** @var \App\Models\Application\Asset $asset */
        $asset = tap(FactoryHelpers::factory('assets')->create(), function (Asset $asset) {
            $asset->kind()->associate($this->kinds::resource('assets', 4))->save();
        });

        // Combine two valid, with two invalid kinds, in order to satisfy the minimum related records condition.
        collect($this->relatedKinds)
            ->reverse()
            ->take(2)
            ->combine(collect($this->wrongRelatedKinds)->reverse()->take(2))
            ->each(function ($kind_id) use ($asset) {
                $asset->incomes()->save(
                    FactoryHelpers::factory('incomes')->make(['kind_id' => $kind_id])
                );
            });

        $this->assertFalse($this->validator->validate($asset, $this->rule));
    }

    /** @test */
    public function it_has_valid_related_kinds_above_the_maximum_allowed()
    {
        /** @var \App\Models\Application\Asset $asset */
        $asset = tap(FactoryHelpers::factory('assets')->create(), function (Asset $asset) {
            $asset->kind()->associate($this->kinds::resource('assets', 5))->save();
        });

        // Use 5 related records to satisfy the maximum related records condition.
        collect($this->relatedKinds)->reverse()->take(5)->each(function ($kind_id) use ($asset) {
            $asset->incomes()->save(
                FactoryHelpers::factory('incomes')->make(['kind_id' => $kind_id])
            );
        });

        $this->assertFalse($this->validator->validate($asset, $this->rule));
    }
}
