<?php

namespace App\Models\Flex;

class Step extends FlexModel
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = "{prefix}steps";

    public function blocks() {
        return $this->hasMany("$this->modelPath\Block");
    }

    public function flow() {
        return $this->belongsTo("$this->modelPath\Flow");
    }

    public function layout() {
        return $this->belongsTo("$this->modelPath\Layout");
    }

    public function statuses()
    {
        return $this->hasMany("$this->modelPath\StepStatus");
    }
}
