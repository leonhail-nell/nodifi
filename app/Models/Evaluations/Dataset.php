<?php

declare(strict_types=1);

namespace App\Models\Evaluations;

use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Dataset extends Model
{
    use HasFactory;
    use HasSnowflakes;

    protected $table = 'insights_evaluations_datasets';

    protected $guarded = [
        'id',
        'created_at',
        'deleted_at',
    ];

    protected $casts = [
        'id' => 'string',
        'version' => 'integer',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<Example, $this>
     */
    public function examples()
    {
        return $this->belongsToMany(Example::class, 'insights_evaluations_datasets_examples');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<EvaluationRun, $this>
     */
    public function evaluationRuns()
    {
        return $this->hasMany(EvaluationRun::class);
    }
}
