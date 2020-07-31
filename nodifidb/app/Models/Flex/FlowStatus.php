<?php

namespace App\Models\Flex;

class FlowStatus extends FlexModel
{
    protected $fillable = [
        'current_step',
    ];

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = "{prefix}flow_statuses";

    public function getRelated() {
        return [
            'application'  => null,
            'flow'         => null,
            'stepStatuses' => 'step-statuses',
        ];
    }

    public function application()
    {
        return $this->belongsTo("App\Models\Application\Application");
    }

    public function flow()
    {
        return $this->belongsTo("$this->modelPath\Flow");
    }

    public function stepStatuses()
    {
        return $this->hasMany("$this->modelPath\StepStatus");
    }
}
