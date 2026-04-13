<?php

declare(strict_types=1);

namespace App\Models\Evaluations;

use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    /**
     * @return BelongsTo<Example, $this>
     */
    public function example()
    {
        return $this->belongsTo(Example::class);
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
            'example_id' => 'string',
        ];
    }
}
