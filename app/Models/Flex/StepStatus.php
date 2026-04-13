<?php

namespace App\Models\Flex;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('flx1_step_statuses')]
class StepStatus extends Model
{
    use HasFactory;

    protected const FOREIGN_KEY_NAME = 'step_status_id';

    /** @var list<string> */
    protected $fillable = [
        'value',
    ];

    // default values
    protected $attributes = [
        'included' => 1,
        'enabled' => 1,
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
     * @return BelongsTo<FlowStatus, $this>
     */
    public function flowStatus(): BelongsTo
    {
        return $this->belongsTo(FlowStatus::class);
    }

    /**
     * @return BelongsTo<Step, $this>
     */
    public function step(): BelongsTo
    {
        return $this->belongsTo(Step::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'flow_status_id' => 'integer',
            'step_id' => 'integer',
            'value' => 'string',
            'included' => 'integer',
            'enabled' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
