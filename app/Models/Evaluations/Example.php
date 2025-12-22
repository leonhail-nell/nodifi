<?php

declare(strict_types=1);

namespace App\Models\Evaluations;

use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Example extends Model
{
    use HasFactory;
    use HasSnowflakes;

    protected $table = 'insights_evaluations_examples';

    protected $guarded = [
        'id',
        'created_at',
        'deleted_at',
    ];

    protected $casts = [
        'id' => 'string',
        'config' => 'array',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<Dataset, $this>
     */
    public function datasets()
    {
        return $this->belongsToMany(Dataset::class, 'insights_evaluations_datasets_examples');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<Turn, $this>
     */
    public function turns()
    {
        return $this->hasMany(Turn::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<EvaluatorResult, $this>
     */
    public function evaluatorResults()
    {
        return $this->hasMany(EvaluatorResult::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<TraceRun, $this>
     */
    public function traceRuns()
    {
        return $this->hasMany(TraceRun::class);
    }
}
