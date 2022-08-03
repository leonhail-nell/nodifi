<?php

namespace Tests\Feature\Api\Resources\FAM;

use Illuminate\Database\Eloquent\Model;
use Laravel\Passport\Passport;
use Tests\Concerns\PatchesJsonAttribute;
use Tests\TenantedTestCase;
use ValidationRulesTestSeeder;

class LenderSubmissionTest extends TenantedTestCase
{
    /** @var class-string[] */
    protected array $seeders = [
        ValidationRulesTestSeeder::class,
    ];

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_requires_an_external_data_in_array_format_when_creating()
    {
        $patchModel = PatchModel::make([
                'external_data' => [
                    'apple' => 'red',
                    'banana' => 'yellow',
                    'pear' => 'green',
                ],
            ]);
    }
}

class PatchModel extends Model
{
    use PatchesJsonAttribute;

    protected $fillable = [
        'external_data',
    ];

    protected $casts = [
        'external_data'  => 'array',
    ];

    public function setExternalDataAttribute($value)
    {
        $this->attributes['external_data'] = $this->patchField($this->external_data, $value);
    }
}
