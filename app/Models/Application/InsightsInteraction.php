<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Insights\Enums\Insight;
use App\Insights\Enums\KnowledgeBase;
use App\Insights\Enums\LlmModel;
use App\Models\Model;
use App\Nodifi\BrokerBible\Enums\ApplicationType;
use App\User;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Casts\AsEnumCollection;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Application\InsightsInteractionMessage> $messages
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Application\InsightsInteractionMessage> $conversation_messages
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Application\InsightsInteractionMessage> $system_messages
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Application\InsightsInteractionMessageFeedback> $feedback
 */
class InsightsInteraction extends Model
{
    /** @use HasFactory<\Database\Factories\Application\InsightsInteractionFactory> */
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
        'user_id' => 'string',
        'insight' => Insight::class,
        'llm_model' => LlmModel::class,
        'pinned' => 'boolean',
        'application_types' => AsEnumCollection::class.':'.ApplicationType::class,
        'title' => 'string',
        'knowledge_base' => KnowledgeBase::class,
        'system_role' => 'string',
        'task_prompt' => 'string',
        'temperature' => 'float',
        'number_of_retrieval_results' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\InsightsInteractionMessage, $this>
     */
    public function messages(): HasMany
    {
        return $this->hasMany(InsightsInteractionMessage::class, 'interaction_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasManyThrough<\App\Models\Application\InsightsInteractionMessageFeedback, \App\Models\Application\InsightsInteractionMessage, $this>
     */
    public function feedback(): HasManyThrough
    {
        return $this->hasManyThrough(
            InsightsInteractionMessageFeedback::class,
            InsightsInteractionMessage::class,
            'interaction_id',
            'insights_interaction_message_id',
        );
    }

    protected function conversationMessages(): Attribute
    {
        return Attribute::get(fn () => $this->messages()->userAndAssistant()->get());
    }

    protected function systemMessages(): Attribute
    {
        return Attribute::get(fn () => $this->messages()->system()->get());
    }
}
