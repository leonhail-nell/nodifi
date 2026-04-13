<?php

declare(strict_types=1);

namespace App\Models\Evaluations;

use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    /**
     * @return BelongsToMany<Dataset, $this>
     */
    public function datasets()
    {
        return $this->belongsToMany(Dataset::class, 'insights_evaluations_datasets_examples');
    }

    /**
     * @return HasMany<Turn, $this>
     */
    public function turns()
    {
        return $this->hasMany(Turn::class);
    }

    /**
     * @return HasMany<EvaluatorResult, $this>
     */
    public function evaluatorResults()
    {
        return $this->hasMany(EvaluatorResult::class);
    }

    /**
     * @return HasMany<TraceRun, $this>
     */
    public function traceRuns()
    {
        return $this->hasMany(TraceRun::class);
    }

    protected function casts(): array
    {
        return [
            'id' => 'string',
            'config' => 'array',
        ];
    }
}
