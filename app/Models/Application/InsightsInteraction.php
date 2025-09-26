<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Insights\Enums\Insight;
use App\Insights\Enums\KnowledgeBase;
use App\Insights\Enums\LlmModel;
use App\Models\Model;
use App\User;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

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
        'title' => 'string',
        'knowledge_base' => KnowledgeBase::class,
        'system_role' => 'string',
        'task_prompt' => 'string',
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
}
