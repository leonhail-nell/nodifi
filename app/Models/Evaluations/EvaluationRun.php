<?php

declare(strict_types=1);

namespace App\Models\Evaluations;

use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EvaluationRun extends Model
{
    use HasFactory;
    use HasSnowflakes;

    protected $table = 'insights_evaluations_runs';

    protected $guarded = [
        'id',
        'created_at',
        'deleted_at',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<Dataset, $this>
     */
    public function dataset()
    {
        return $this->belongsTo(Dataset::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<TraceRun, $this>
     */
    public function traceRuns()
    {
        return $this->hasMany(TraceRun::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<EvaluatorResult, $this>
     */
    public function evaluatorResults()
    {
        return $this->hasMany(EvaluatorResult::class);
    }
}
