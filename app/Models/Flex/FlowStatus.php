<?php

namespace App\Models\Flex;

use App\Models\Application\Application;
use App\Models\Application\EventLog;
use App\Traits\PatchesJsonAttribute;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class FlowStatus extends Model
{
    use HasFactory;
    use PatchesJsonAttribute;

    protected const FOREIGN_KEY_NAME = 'flow_status_id';

    public static $excludeFromSchemaAttributes = [
        'entity_type',
    ];

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'flx1_flow_statuses';

    /** @var list<string> */
    protected $fillable = [
        'entity_id',
        'entity_type',
        'current_step',
        'completed',
        'data',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'integer',
        'application_id' => 'integer',
        'flow_id' => 'integer',
        'entity_id' => 'integer',
        'entity_type' => 'string',
        'current_step' => 'integer',
        'highest_step' => 'integer',
        'completed' => 'integer',
        'data' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public static function foreignKeyName()
    {
        return FlowStatus::FOREIGN_KEY_NAME;
    }

    public static function createdEvent()
    {
        return 'flows.started';
    }

    public static function completedEvent()
    {
        return 'flows.completed';
    }

    /*
     * ****************************************
     ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'application' => null,
            'flow' => null,
            'stepStatuses' => 'step-statuses',
            'entity' => null,
        ];
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Application, $this>
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Flex\Flow, $this>
     */
    public function flow(): BelongsTo
    {
        return $this->belongsTo(Flow::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\EventLog, $this>
     */
    public function eventLogs(): HasMany
    {
        return $this->hasMany(EventLog::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Flex\StepStatus, $this>
     */
    public function stepStatuses(): HasMany
    {
        return $this->hasMany(StepStatus::class);
    }

    public function entity(): MorphTo
    {
        return $this->morphTo('entity');
    }

    public function setDataAttribute($value)
    {
        $this->attributes['data'] = $this->patchField('data', $value);
    }

    public function scopeCompleted($query): void
    {
        $query->where('completed', 1);
    }

    public function scopeNotB2C(Builder $query): void
    {
        $query->whereHas('flow', fn ($query) => $query->where('slug', 'not like', 'b2c-%'));
    }
}
