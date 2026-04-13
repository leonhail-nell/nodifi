<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Insights\Enums\FeedbackRating;
use App\Models\Model;
use App\User;
use Database\Factories\Application\InsightsInteractionMessageFeedbackFactory;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read InsightsInteractionMessage $interactionMessage
 */
class InsightsInteractionMessageFeedback extends Model
{
    /** @use HasFactory<InsightsInteractionMessageFeedbackFactory> */
    use HasFactory;

    use HasSnowflakes;

    protected $guarded = [
        'id',
        'created_at',
        'updated_at',
    ];

    /**
     * @return BelongsTo<InsightsInteractionMessage, $this>
     */
    public function interactionMessage(): BelongsTo
    {
        return $this->belongsTo(InsightsInteractionMessage::class, 'insights_interaction_message_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    protected function casts(): array
    {
        return [
            'id' => 'string',
            'user_id' => 'string',
            'insights_interaction_message_id' => 'string',
            'rating' => FeedbackRating::class,
        ];
    }
}
