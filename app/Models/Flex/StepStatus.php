<?php

namespace App\Models\Flex;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StepStatus extends Model
{
    use HasFactory;

    protected const FOREIGN_KEY_NAME = 'step_status_id';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'flx1_step_statuses';

    /** @var list<string> */
    protected $fillable = [
        'value',
    ];

    // default values
    protected $attributes = [
        'included' => 1,
        'enabled' => 1,
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'integer',
        'flow_status_id' => 'integer',
        'step_id' => 'integer',
        'value' => 'string',
        'included' => 'integer',
        'enabled' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public static function foreignKeyName()
    {
        return StepStatus::FOREIGN_KEY_NAME;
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
            'flowStatus' => 'flow-status',
            'step' => null,
        ];
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Flex\FlowStatus, $this>
     */
    public function flowStatus(): BelongsTo
    {
        return $this->belongsTo(FlowStatus::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Flex\Step, $this>
     */
    public function step(): BelongsTo
    {
        return $this->belongsTo(Step::class);
    }
}
