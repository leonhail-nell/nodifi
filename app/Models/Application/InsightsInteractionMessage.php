<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Insights\Data\BedrockRetrieveResult;
use App\Insights\Enums\Role;
use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\LaravelData\DataCollection;

/**
 * @property-read \App\Models\Application\InsightsInteraction $interaction
 */
class InsightsInteractionMessage extends Model
{
    /** @use HasFactory<\Database\Factories\Application\InsightsInteractionMessageFactory> */
    use HasFactory;

    use HasSnowflakes;
    use SoftDeletes;

    protected $guarded = [
        'id',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $casts = [
        'id' => 'string',
        'interaction_id' => 'string',
        'role' => \App\Insights\Enums\Role::class,
        'retrieval_results' => DataCollection::class.':'.BedrockRetrieveResult::class,
        'input_token_count' => 'integer',
        'output_token_count' => 'integer',
        'request' => 'array',
        'response' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\InsightsInteraction, $this>
     */
    public function interaction(): BelongsTo
    {
        return $this->belongsTo(InsightsInteraction::class, 'interaction_id');
    }

    public function feedback(): HasOne
    {
        return $this->hasOne(InsightsInteractionMessageFeedback::class, 'insights_interaction_message_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Evaluations\TraceRun, $this>
     */
    public function traceRuns(): HasMany
    {
        return $this->hasMany(\App\Models\Evaluations\TraceRun::class, 'interaction_message_id');
    }

    public function scopeUserAndAssistant(Builder $query): void
    {
        $query->whereIn('role', [Role::User, Role::Assistant]);
    }

    public function scopeSystem(Builder $query): void
    {
        $query->where('role', Role::System);
    }
}
