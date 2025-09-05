<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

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
        'request' => 'array',
        'response' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\InsightsInteraction, \App\Models\Application\InsightsInteractionMessage>
     */
    public function interaction(): BelongsTo
    {
        return $this->belongsTo(InsightsInteraction::class, 'interaction_id');
    }

    public function feedback(): HasOne
    {
        return $this->hasOne(InsightsInteractionMessageFeedback::class, 'insights_interaction_message_id');
    }
}
