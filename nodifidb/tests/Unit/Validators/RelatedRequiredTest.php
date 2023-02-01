<?php

namespace Tests\Unit\Validators;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Asset;
use App\Models\Application\Business;
use App\Models\Application\ValidationRule;
use App\Nodifi\ValidationEngine\ValidatorInterface;
use App\Nodifi\ValidationEngine\Validators\RelatedRequiredValidator;
use Tests\TenantedTestCase;

class RelatedRequiredTest extends TenantedTestCase
{
    private ValidationRule $rule;

    private ValidatorInterface $validator;

    protected function setUp(): void
    {
        parent::setUp();

        $this->kinds = Resources::getModel('kinds');

        $this->validator = new RelatedRequiredValidator;

        $this->rule = tap(factory(ValidationRule::class)->create([
            'id' => 'test-29',
            'resource' => 'assets',
            'active' => '1',
            'strict' => '0',
            'level' => 'record',
            'value' => 'validator',
            'name' => 'related_required_by_kinds_unit_test_validator',
            'validator' => class_basename(RelatedRequiredValidator::class),
            'data' => [
                'related' => [
                    'relationship' => 'businesses',
                    'min' => 2,
                    'max' => 4,
                ],
            ],
        ]))->save();
    }

    /** @test */
    public function it_has_valid_required_records_within_the_bound_range()
    {
        $asset = tap(factory(Asset::class)->create(), function (Asset $asset) {
            $asset->businesses()->saveMany(
                factory(Business::class)->times(3)->make()
            );
        });

        $this->assertTrue($this->validator->validate($asset, $this->rule));
    }

    /** @test */
    public function it_has_less_required_records_than_the_minimum_required()
    {
        $asset = tap(factory(Asset::class)->create(), function (Asset $asset) {
            $asset->businesses()->save(
                factory(Business::class)->make()
            );
        });

        $this->assertFalse($this->validator->validate($asset, $this->rule));
    }

    /** @test */
    public function it_has_more_required_records_than_the_maximum_allowed()
    {
        $asset = tap(factory(Asset::class)->create(), function (Asset $asset) {
            $asset->businesses()->saveMany(
                factory(Business::class)->times(5)->make()
            );
        });

        $this->assertFalse($this->validator->validate($asset, $this->rule));
    }
}
