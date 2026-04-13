<?php

declare(strict_types=1);

namespace App\Models\Evaluations;

use App\Insights\Enums\EvaluationRunStatus;
use App\Insights\Enums\Evaluator;
use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Casts\AsEnumCollection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
     * @return BelongsTo<Dataset, $this>
     */
    public function dataset()
    {
        return $this->belongsTo(Dataset::class);
    }

    /**
     * @return HasMany<TraceRun, $this>
     */
    public function traceRuns()
    {
        return $this->hasMany(TraceRun::class);
    }

    /**
     * @return HasMany<EvaluatorResult, $this>
     */
    public function evaluatorResults()
    {
        return $this->hasMany(EvaluatorResult::class);
    }

    protected function casts(): array
    {
        return [
            'id' => 'string',
            'dataset_id' => 'string',
            'example_id' => 'string',
            'status' => EvaluationRunStatus::class,
            'evaluators' => AsEnumCollection::class.':'.Evaluator::class,
            'config' => 'array',
            'started_at' => 'datetime:Y-m-d H:i:s.u',
            'inference_started_at' => 'datetime:Y-m-d H:i:s.u',
            'inference_finished_at' => 'datetime:Y-m-d H:i:s.u',
            'evaluation_started_at' => 'datetime:Y-m-d H:i:s.u',
            'evaluation_finished_at' => 'datetime:Y-m-d H:i:s.u',
            'finished_at' => 'datetime:Y-m-d H:i:s.u',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
