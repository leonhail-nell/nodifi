<?php

namespace Tests\Unit\Validators;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Asset;
use App\Models\Application\Kind;
use App\Models\Application\ValidationRule;
use App\Nodifi\ValidationEngine\ValidatorInterface;
use App\Nodifi\ValidationEngine\Validators\RelatedRequiredByKindsValidator;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class RelatedRequiredByKindsTest extends TenantedTestCase
{
    private ValidationRule $rule;

    /** @param string[] */
    private array $validatableKinds = ['10-14', '10-16'];

    private Kind $kinds;

    private ValidatorInterface $validator;

    protected function setUp(): void
    {
        parent::setUp();

        $this->kinds = Resources::getModel('kinds');

        $this->validator = new RelatedRequiredByKindsValidator;

        $this->rule = tap(FactoryHelpers::factory('validation-rules')->create([
            'id' => 'test-29',
            'resource' => 'assets',
            'active' => '1',
            'strict' => '0',
            'level' => 'record',
            'value' => 'validator',
            'name' => 'related_required_by_kinds_unit_test_validator',
            'validator' => class_basename(RelatedRequiredByKindsValidator::class),
            'data' => [
                'validatable' => ['kinds' =>  $this->validatableKinds],
                'related' => [
                    'relationship' => 'businesses',
                    'min' => 2,
                    'max' => 4,
                ],
            ],
        ]))->save();
    }

    /** @test */
    public function it_has_valid_related_records_within_the_bound_range()
    {
        /** @var \App\Models\Application\Asset $asset */
        $asset = tap(FactoryHelpers::factory('assets')->create(), function (Asset $asset) {
            $asset->kind()->associate($this->kinds::resource('assets', 14))->save();
        });

        $asset->businesses()->saveMany(
            FactoryHelpers::factory('businesses')->times(3)->make()
        );

        $this->assertTrue($this->validator->validate($asset, $this->rule));
    }

    /** @test */
    public function it_has_valid_related_records_from_other_kind_group_as_kind_is_not_validated()
    {
        /** @var \App\Models\Application\Asset $asset */
        $asset = tap(FactoryHelpers::factory('assets')->create(), function (Asset $asset) {
            $asset->kind()->associate($this->kinds::resource('expenses', 18))->save();
        });

        $this->assertTrue($this->validator->validate($asset, $this->rule));
    }

    /** @test */
    public function it_has_valid_related_records_below_the_minimum_required()
    {
        /** @var \App\Models\Application\Asset $asset */
        $asset = tap(FactoryHelpers::factory('assets')->create(), function (Asset $asset) {
            $asset->kind()->associate($this->kinds::resource('assets', 14))->save();
        });

        $asset->businesses()->save(
            FactoryHelpers::factory('businesses')->make()
        );

        $this->assertFalse($this->validator->validate($asset, $this->rule));
    }

    /** @test */
    public function it_has_valid_related_kinds_above_the_maximum_allowed()
    {
        /** @var \App\Models\Application\Asset $asset */
        $asset = tap(FactoryHelpers::factory('assets')->create(), function (Asset $asset) {
            $asset->kind()->associate($this->kinds::resource('assets', 14))->save();
        });

        $asset->businesses()->saveMany(
            FactoryHelpers::factory('businesses')->times(5)->make()
        );

        $this->assertFalse($this->validator->validate($asset, $this->rule));
    }
}
