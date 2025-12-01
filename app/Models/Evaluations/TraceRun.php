<?php

declare(strict_types=1);

namespace App\Models\Evaluations;

use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TraceRun extends Model
{
    use HasFactory;
    use HasSnowflakes;

    protected $table = 'insights_trace_runs';

    protected $guarded = [
        'id',
        'created_at',
        'deleted_at',
    ];

    protected $casts = [];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<EvaluationRun, $this>
     */
    public function evaluationRun()
    {
        return $this->belongsTo(EvaluationRun::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<Example, $this>
     */
    public function example()
    {
        return $this->belongsTo(Example::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<Turn, $this>
     */
    public function turn()
    {
        return $this->belongsTo(Turn::class);
    }
}
