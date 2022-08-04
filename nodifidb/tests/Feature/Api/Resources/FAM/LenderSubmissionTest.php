<?php

namespace Tests\Feature\Api\Resources\FAM;

use Illuminate\Database\Eloquent\Model;
use Tests\Concerns\PatchesJsonAttribute;
use Tests\TestCase;

class LenderSubmissionTest extends TestCase
{
    /** @test */
    public function it_patches_a_single_property_in_a_patched_field()
    {
        $patchModel = PatchModel::make([
            'patched_field' => [
                'test' => '123',
                'hello' => 'world',
            ],
        ]);

        $patchModel->fill([
            'patched_field' => [
                'test' => '456',
            ],
        ]);

        $this->assertSame([
            'test' => '456',
            'hello' => 'world',
        ], $patchModel->patched_field);
    }

    /** @test */
    public function it_patches_a_single_property_in_a_nested_patched_field()
    {
        $patchModel = PatchModel::make([
            'patched_field' => [
                'apple' => [
                    'taste' => 'sour',
                    'colour' => 'red',
                ],
                'banana' => 'yellow',
            ],
        ]);

        $patchModel->fill([
            'patched_field' => [
                'apple' => [
                    'colour' => 'pink',
                ],
            ],
        ]);

        $this->assertSame([
            'apple' => [
                'taste' => 'sour',
                'colour' => 'pink',
            ],
            'banana' => 'yellow',
        ], $patchModel->patched_field);
    }

    /** @test */
    public function it_can_empty_a_patched_field()
    {
        $patchModel = PatchModel::make([
            'patched_field' => [
                'apple' => [
                    'taste' => 'sour',
                    'colour' => 'red',
                ],
                'banana' => 'yellow',
            ],
        ]);

        $patchModel->fill([
            'patched_field' => null,
        ]);

        $this->assertNull($patchModel->patched_field);
    }

    /** @test */
    public function it_can_set_a_single_property_null()
    {
        $patchModel = PatchModel::make([
            'patched_field' => [
                'apple' => [
                    'taste' => 'sour',
                    'colour' => 'red',
                ],
                'banana' => 'yellow',
            ],
        ]);

        $patchModel->fill([
            'patched_field' => [
                'apple' => [
                    'taste' => null,
                ],
            ],
        ]);

        $this->assertNull(data_get($patchModel->patched_field, 'apple.taste'));
    }
}

class PatchModel extends Model
{
    use PatchesJsonAttribute;

    protected $fillable = [
        'patched_field',
    ];

    protected $casts = [
        'patched_field' => 'array',
    ];

    public function setPatchedFieldAttribute($value)
    {
        $this->attributes['patched_field'] = $this->patchField('patched_field', $value);
    }
}
