<?php

declare(strict_types=1);

namespace App\Models\Evaluations;

use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Turn extends Model
{
    use HasFactory;
    use HasSnowflakes;

    protected $table = 'insights_evaluations_turns';

    protected $guarded = [
        'id',
        'created_at',
        'deleted_at',
    ];

    protected $casts = [
        'id' => 'string',
        'example_id' => 'string',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<Example, $this>
     */
    public function example()
    {
        return $this->belongsTo(Example::class);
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
