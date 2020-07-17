<?php

namespace App\Models\Flex;

class StepStatus extends FlexModel
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = "{prefix}step_statuses";

    public function getRelated() {
        return [
            'flowStatus'  => 'flow-status',
            'step'        => null,
            'flow'        => null,
            'application' => null,
        ];
    }

    public function flowStatus()
    {
        return $this->belongsTo("$this->modelPath\FlowStatus");
    }

    public function step()
    {
        return $this->belongsTo("$this->modelPath\Step");
    }

    public function flow()
    {
        // Laravel currently has no way for the child relationship to use a middle table
        // to get a record from parent table. i.e. hasManyThrough
        // This is an alternative approach
        return $this->flowStatus()->first()->flow();
    }

    public function application()
    {
        // Laravel currently has no way for the child relationship to use a middle table
        // to get a record from parent table. i.e. hasManyThrough
        // This is an alternative approach
        return $this->flowStatus()->first()->application();
    }
}
