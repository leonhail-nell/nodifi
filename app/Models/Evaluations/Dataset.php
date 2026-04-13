<?php

declare(strict_types=1);

namespace App\Models\Evaluations;

use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    /**
     * @return BelongsToMany<Example, $this>
     */
    public function examples()
    {
        return $this->belongsToMany(Example::class, 'insights_evaluations_datasets_examples');
    }

    /**
     * @return HasMany<EvaluationRun, $this>
     */
    public function evaluationRuns()
    {
        return $this->hasMany(EvaluationRun::class);
    }

    protected function casts(): array
    {
        return [
            'id' => 'string',
            'version' => 'integer',
        ];
    }
}
