<?php

namespace Tests\Feature\Api\Resources\FAM;

use Illuminate\Database\Eloquent\Model;
use Tests\Concerns\PatchesJsonAttribute;
use Tests\TestCase;

class LenderSubmissionTest extends TestCase
{

    {

    }

    /** @test */
    {
        $patchModel = PatchModel::make([
                ],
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
