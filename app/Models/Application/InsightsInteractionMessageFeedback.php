<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Insights\Enums\FeedbackRating;
use App\Models\Model;
use App\User;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read \App\Models\Application\InsightsInteractionMessage $interactionMessage
 */
class InsightsInteractionMessageFeedback extends Model
{
    /** @use HasFactory<\Database\Factories\Application\InsightsInteractionMessageFeedbackFactory> */
    use HasFactory;

    use HasSnowflakes;

    protected $guarded = [
        'id',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'id' => 'string',
        'user_id' => 'string',
        'insights_interaction_message_id' => 'string',
        'rating' => FeedbackRating::class,
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\InsightsInteractionMessage, \App\Models\Application\InsightsInteractionMessageFeedback>
     */
    public function interactionMessage(): BelongsTo
    {
        return $this->belongsTo(InsightsInteractionMessage::class, 'insights_interaction_message_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\User, \App\Models\Application\InsightsInteractionMessageFeedback>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
